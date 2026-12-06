<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PatientHomeActionCardsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    public function testHomeShowsPendingPaymentAndUnredeemedPrescriptionActionCards(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $paymentModel      = new \App\Models\PaymentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $itemModel         = new \App\Models\PrescriptionItemModel();

        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Aksi Beranda',
            'email'    => 'home-doc-' . uniqid() . '@example.com',
            'phone'    => '081244445501',
            'password' => 'secret123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'online',
        ]);
        $patUserId = (int) $userModel->insert([
            'name'     => 'Pasien Aksi Beranda',
            'email'    => 'home-pat-' . uniqid() . '@example.com',
            'phone'    => '081244445502',
            'password' => 'secret123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'female',
        ]);

        // 1. Pending consultation payment
        $app1Id = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doctorId,
            'appointment_date' => date('Y-m-d', strtotime('+1 day')),
            'time_slot'        => '09:00:00',
            'reason'           => 'Uji kartu bayar',
            'queue_number'     => 'Q-HM1',
            'status'           => 'unpaid',
        ]);
        $payPendingId = (int) $paymentModel->insert([
            'appointment_id' => $app1Id,
            'type'           => 'consultation',
            'amount'         => 52500,
            'payment_method' => 'bca_va',
            'status'         => 'pending',
        ]);

        // 2. Unredeemed issued prescription (2 items x 1 qty x 15000 = 30000)
        $app2Id = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doctorId,
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '10:00:00',
            'reason'           => 'Uji kartu resep',
            'queue_number'     => 'Q-HM2',
            'status'           => 'completed',
        ]);
        $con2Id = (int) $consultationModel->insert([
            'appointment_id' => $app2Id,
            'doctor_notes'   => 'Catatan uji',
            'diagnosis'      => 'Flu Ringan Uji',
            'follow_up'      => 'Istirahat',
            'status'         => 'ended',
        ]);
        $rxId = (int) $prescriptionModel->insert([
            'consultation_id' => $con2Id,
            'status'          => 'issued',
            'notes'           => 'Minum teratur',
        ]);
        $item1Id = (int) $itemModel->insert([
            'prescription_id' => $rxId,
            'medicine_name'   => 'Paracetamol 500mg',
            'dosage'          => '500mg',
            'frequency'       => '3x1',
            'duration'        => '3 hari',
            'quantity'        => 1,
            'unit_price'      => 15000,
        ]);
        $item2Id = (int) $itemModel->insert([
            'prescription_id' => $rxId,
            'medicine_name'   => 'Vitamin C 500mg',
            'dosage'          => '500mg',
            'frequency'       => '1x1',
            'duration'        => '5 hari',
            'quantity'        => 1,
            'unit_price'      => 15000,
        ]);

        try {
            $session = [
                'user_id'    => $patUserId,
                'name'       => 'Pasien Aksi Beranda',
                'role'       => 'patient',
                'isLoggedIn' => true,
            ];

            $res = $this->withSession($session)->get('/patient');
            $res->assertStatus(200);
            $body = $res->getBody();

            $rxCode = 'RX-' . str_pad((string) $rxId, 4, '0', STR_PAD_LEFT);
            $this->assertStringContainsString('Menunggu Tindakan Anda', $body);
            $this->assertStringContainsString('Rp52.500', $body);
            $this->assertStringContainsString('Bayar Sekarang', $body);
            $this->assertStringContainsString('patient/payment?id=' . $payPendingId, $body);
            $this->assertStringContainsString($rxCode, $body);
            $this->assertStringContainsString('Rp30.000', $body);
            $this->assertStringContainsString('Tebus Obat', $body);
            $this->assertStringContainsString('patient/prescription', $body);
        } finally {
            $itemModel->delete([$item1Id, $item2Id]);
            $prescriptionModel->delete($rxId);
            $consultationModel->delete($con2Id);
            $paymentModel->delete($payPendingId);
            $appointmentModel->delete([$app1Id, $app2Id]);
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$docUserId, $patUserId]);
        }
    }
}
