<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ModelSecurityAndSnapshotTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    protected function setUp(): void
    {
        parent::setUp();
        helper('icon');
    }

    private function createTestUser(string $prefix): int
    {
        $userModel = new \App\Models\UserModel();

        return (int) $userModel->insert([
            'name'     => 'Uji Model ' . $prefix,
            'email'    => $prefix . '-' . uniqid() . '@example.com',
            'phone'    => '0812999900' . random_int(10, 99),
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
    }

    public function testPasswordResetStoresHashedTokenAndRawTokenNotInDatabase(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $userId     = $this->createTestUser('reset-hash');

        try {
            $rawToken  = $resetModel->issueToken($userId, 900);
            $selector  = substr($rawToken, 0, 16);
            $validator = substr($rawToken, 16);

            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $rawToken);

            $row = $resetModel->where('selector', $selector)->first();
            $this->assertNotNull($row);
            $this->assertSame($userId, (int) $row['user_id']);
            $this->assertSame(hash('sha256', $validator), (string) $row['token_hash']);
            $this->assertNull($row['used_at']);
            $this->assertNull($row['revoked_at']);

            // Token mentah maupun validator mentah tidak boleh tersimpan di database
            foreach ($row as $value) {
                $strVal = (string) $value;
                $this->assertStringNotContainsString($rawToken, $strVal);
                $this->assertStringNotContainsString($validator, $strVal);
            }
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testPasswordResetVerifiesValidTokenAndRejectsTamperedToken(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $userId     = $this->createTestUser('reset-valid');

        try {
            $rawToken = $resetModel->issueToken($userId, 900);
            $verified = $resetModel->verifyRawToken($rawToken);

            $this->assertNotNull($verified);
            $this->assertSame($userId, (int) $verified['user_id']);

            $lastChar       = substr($rawToken, -1);
            $tamperedVal    = substr($rawToken, 0, -1) . ($lastChar === 'a' ? 'b' : 'a');
            $firstChar      = substr($rawToken, 0, 1);
            $tamperedSel    = ($firstChar === 'a' ? 'b' : 'a') . substr($rawToken, 1);

            $this->assertNull($resetModel->verifyRawToken($tamperedVal));
            $this->assertNull($resetModel->verifyRawToken($tamperedSel));
            $this->assertNull($resetModel->verifyRawToken(''));
            $this->assertNull($resetModel->verifyRawToken('bukan-hex-valid'));
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testPasswordResetRejectsExpiredToken(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $userId     = $this->createTestUser('reset-exp');

        try {
            $expiredToken = $resetModel->issueToken($userId, -60);
            $this->assertNull($resetModel->verifyRawToken($expiredToken));
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testPasswordResetRevokesOldTokenWhenNewTokenIssued(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $userId     = $this->createTestUser('reset-revoke');

        try {
            $oldToken    = $resetModel->issueToken($userId, 900);
            $oldSelector = substr($oldToken, 0, 16);

            $newToken = $resetModel->issueToken($userId, 900);

            $oldRow = $resetModel->where('selector', $oldSelector)->first();
            $this->assertNotNull($oldRow);
            $this->assertNotNull($oldRow['revoked_at']);

            $this->assertNull($resetModel->verifyRawToken($oldToken));
            $this->assertNotNull($resetModel->verifyRawToken($newToken));
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testPasswordResetRejectsConsumedToken(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $userId     = $this->createTestUser('reset-used');

        try {
            $token = $resetModel->issueToken($userId, 900);
            $row   = $resetModel->verifyRawToken($token);
            $this->assertNotNull($row);

            $resetModel->consumeToken((int) $row['id'], $userId);

            $after = $resetModel->find((int) $row['id']);
            $this->assertNotNull($after['used_at']);
            $this->assertNull($resetModel->verifyRawToken($token));
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testPrescriptionItemUnitPriceSnapshotPersistsAndHistoricalTotalIsInvariantToConstantChange(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $itemModel         = new \App\Models\PrescriptionItemModel();
        $paymentModel      = new \App\Models\PaymentModel();

        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Snapshot Uji',
            'email'    => 'snap-doc-' . uniqid() . '@example.com',
            'phone'    => '081288881101',
            'password' => 'rahasia123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);
        $patUserId = $this->createTestUser('snap-pat');
        $patientId = (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'male',
        ]);
        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doctorId,
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '09:00:00',
            'reason'           => 'Uji snapshot harga obat',
            'queue_number'     => 'Q-SNP1',
            'status'           => 'completed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'doctor_notes'   => 'Catatan snapshot',
            'diagnosis'      => 'ISPA Ringan',
            'status'         => 'ended',
        ]);
        $rxCurrentId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'issued',
            'notes'           => 'Resep harga saat ini',
        ]);
        $rxHistId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'completed',
            'notes'           => 'Resep historis harga lama',
        ]);

        $createdItemIds = [];
        $histPaymentId  = null;

        try {
            // 1. Harga tersimpan saat resep ditulis sesuai ORION_MEDICINE_UNIT_PRICE saat ini
            $currentItemId = (int) $itemModel->insert([
                'prescription_id' => $rxCurrentId,
                'medicine_name'   => 'Paracetamol 500mg',
                'dosage'          => '500mg',
                'frequency'       => '3x1',
                'duration'        => '3 hari',
                'quantity'        => 2,
                'unit_price'      => (float) ORION_MEDICINE_UNIT_PRICE,
            ]);
            $createdItemIds[] = $currentItemId;

            $savedCurrent = $itemModel->find($currentItemId);
            $this->assertNotNull($savedCurrent);
            $this->assertSame((float) ORION_MEDICINE_UNIT_PRICE, (float) $savedCurrent['unit_price']);
            $this->assertSame(30000.0, calculate_prescription_cost([$savedCurrent]));

            // 2. Resep historis dengan snapshot unit_price lama (12000) tidak berubah walau konstanta berubah
            $histItem1Id = (int) $itemModel->insert([
                'prescription_id' => $rxHistId,
                'medicine_name'   => 'Amoxicillin 500mg',
                'dosage'          => '500mg',
                'frequency'       => '3x1',
                'duration'        => '5 hari',
                'quantity'        => 2,
                'unit_price'      => 12000.00,
            ]);
            $histItem2Id = (int) $itemModel->insert([
                'prescription_id' => $rxHistId,
                'medicine_name'   => 'Vitamin C 500mg',
                'dosage'          => '500mg',
                'frequency'       => '1x1',
                'duration'        => '5 hari',
                'quantity'        => 1,
                'unit_price'      => 12000.00,
            ]);
            $createdItemIds[] = $histItem1Id;
            $createdItemIds[] = $histItem2Id;

            $histItems    = $itemModel->where('prescription_id', $rxHistId)->findAll();
            $histSubtotal = calculate_prescription_cost($histItems);
            $this->assertSame(36000.0, $histSubtotal);

            $histPaymentId = (int) $paymentModel->insert([
                'appointment_id' => $appointmentId,
                'type'           => 'prescription',
                'amount'         => $histSubtotal,
                'payment_method' => 'bca_va',
                'status'         => 'paid',
            ]);
            $savedPayment = $paymentModel->find($histPaymentId);
            $this->assertSame(36000.0, (float) $savedPayment['amount']);

            // Simulasikan perubahan konstanta ORION_MEDICINE_UNIT_PRICE -> 25000 di proses PHP terisolasi
            $encodedItems = base64_encode(json_encode($histItems, JSON_THROW_ON_ERROR));
            $helperPath   = APPPATH . 'Helpers/icon_helper.php';
            $script       = sprintf(
                'define("ORION_MEDICINE_UNIT_PRICE", 25000); require %s; $items = json_decode(base64_decode(%s), true); echo calculate_prescription_cost($items);',
                var_export($helperPath, true),
                var_export($encodedItems, true)
            );
            $output = [];
            $code   = 0;
            exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($script), $output, $code);

            $this->assertSame(0, $code);
            $this->assertSame('36000', trim(implode("\n", $output)));
        } finally {
            if ($histPaymentId !== null) {
                $paymentModel->delete($histPaymentId);
            }
            if (! empty($createdItemIds)) {
                $itemModel->delete($createdItemIds);
            }
            $prescriptionModel->delete([$rxCurrentId, $rxHistId]);
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$docUserId, $patUserId]);
        }
    }
}
