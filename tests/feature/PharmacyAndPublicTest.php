<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PharmacyAndPublicTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    public function testPharmacyQueueDisplaysRedeemedPrescriptionWithCentralizedPerluDisiapkanLabel(): void
    {
        helper('icon');

        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $itemModel         = new \App\Models\PrescriptionItemModel();
        $notifModel        = new \App\Models\NotificationModel();
        $auditModel        = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $pharmaUserId = (int) $userModel->insert([
            'name'     => 'Apoteker Antrean Uji',
            'email'    => 'pharma-user-' . uniqid() . '@example.com',
            'phone'    => '081233339901',
            'password' => 'rahasia123',
            'role'     => 'farmasi',
        ]);
        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Antrean Farmasi',
            'email'    => 'pharma-doc-' . uniqid() . '@example.com',
            'phone'    => '081233339902',
            'password' => 'rahasia123',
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
            'name'     => 'Pasien Antrean Farmasi',
            'email'    => 'pharma-pat-' . uniqid() . '@example.com',
            'phone'    => '081233339903',
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'female',
        ]);
        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doctorId,
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '10:00:00',
            'reason'           => 'Uji antrean farmasi',
            'queue_number'     => 'Q-PHM1',
            'status'           => 'completed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'diagnosis'      => 'Rhinitis Alergi',
            'doctor_notes'   => 'Minum obat sesuai aturan',
            'status'         => 'ended',
        ]);

        // Resep sudah ditebus (redeemed) -> wajib muncul di antrean farmasi sebagai Perlu Disiapkan
        $redeemedRxId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'redeemed',
            'notes'           => 'Resep ditebus uji',
        ]);
        $redeemedItemId = (int) $itemModel->insert([
            'prescription_id' => $redeemedRxId,
            'medicine_name'   => 'Loratadine 10mg',
            'dosage'          => '10mg',
            'frequency'       => '1x1',
            'duration'        => '5 hari',
            'quantity'        => 1,
            'unit_price'      => (float) ORION_MEDICINE_UNIT_PRICE,
        ]);

        // Resep belum ditebus (issued) -> tidak boleh masuk antrean farmasi
        $issuedRxId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'issued',
            'notes'           => 'Resep belum ditebus',
        ]);

        $pharmaSession = [
            'user_id'    => $pharmaUserId,
            'name'       => 'Apoteker Antrean Uji',
            'role'       => 'farmasi',
            'isLoggedIn' => true,
        ];

        try {
            $expectedMeta   = prescription_status_meta('redeemed', true);
            $redeemedRxCode = 'RX-' . str_pad((string) $redeemedRxId, 4, '0', STR_PAD_LEFT);
            $issuedRxCode   = 'RX-' . str_pad((string) $issuedRxId, 4, '0', STR_PAD_LEFT);

            $res = $this->withSession($pharmaSession)->get('/pharmacy');
            $res->assertStatus(200);
            $body = $res->getBody();

            $this->assertSame('Perlu Disiapkan', $expectedMeta['label']);
            $this->assertStringContainsString($expectedMeta['label'], $body);
            $this->assertStringContainsString($expectedMeta['class'], $body);
            $this->assertStringContainsString($redeemedRxCode, $body);
            $this->assertStringContainsString('Pasien Antrean Farmasi', $body);
            $this->assertStringContainsString('Loratadine 10mg', $body);
            $this->assertStringNotContainsString($issuedRxCode, $body);

            // Pembaruan status resep oleh farmasi berjalan sesuai alur dan tercatat
            $resPrep = $this->withSession($pharmaSession)->post('/pharmacy/update_status', [
                'prescription_id' => (string) $redeemedRxId,
                'status'          => 'preparing',
            ]);
            $resPrep->assertRedirect();
            $this->assertSame('preparing', $prescriptionModel->find($redeemedRxId)['status']);

            $resReady = $this->withSession($pharmaSession)->post('/pharmacy/update_status', [
                'prescription_id' => (string) $redeemedRxId,
                'status'          => 'ready',
            ]);
            $resReady->assertRedirect();
            $this->assertSame('ready', $prescriptionModel->find($redeemedRxId)['status']);

            $afterReady = $this->withSession($pharmaSession)->get('/pharmacy');
            $afterReady->assertStatus(200);
            $afterReady->assertSee(prescription_status_meta('ready', true)['label']);
        } finally {
            $itemModel->delete($redeemedItemId);
            $prescriptionModel->delete([$redeemedRxId, $issuedRxId]);
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$pharmaUserId, $docUserId, $patUserId]);
        }
    }

    public function testLandingDisplaysDatabaseDoctorsWithWeekdayHoursAndNo247Claim(): void
    {
        $userModel     = new \App\Models\UserModel();
        $doctorModel   = new \App\Models\DoctorModel();
        $scheduleModel = new \App\Models\DoctorScheduleModel();

        $docName   = 'dr. Landing Terverifikasi ' . uniqid();
        $docUserId = (int) $userModel->insert([
            'name'     => $docName,
            'email'    => 'landing-doc-' . uniqid() . '@example.com',
            'phone'    => '081233338801',
            'password' => 'rahasia123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Spesialis Penyakit Dalam',
            'experience_years' => 99,
            'str_number'       => 'STR-LAND-01',
            'consultation_fee' => 80000,
            'is_verified'      => 1,
            'status'           => 'online',
        ]);
        $schedSeninId = (int) $scheduleModel->insert([
            'doctor_id'   => $doctorId,
            'day_of_week' => 'Senin',
            'start_time'  => '08:00:00',
            'end_time'    => '17:00:00',
            'is_active'   => 1,
        ]);
        $schedJumatId = (int) $scheduleModel->insert([
            'doctor_id'   => $doctorId,
            'day_of_week' => 'Jumat',
            'start_time'  => '08:00:00',
            'end_time'    => '17:00:00',
            'is_active'   => 1,
        ]);

        try {
            $res = $this->get('/');
            $res->assertStatus(200);
            $body        = $res->getBody();
            $decodedBody = html_entity_decode($body, ENT_QUOTES | ENT_HTML5, 'UTF-8');

            $this->assertStringContainsString($docName, $decodedBody);
            $this->assertStringContainsString('Spesialis Penyakit Dalam', $decodedBody);
            $this->assertStringContainsString('Senin–Jumat', $decodedBody);
            $this->assertStringContainsString('08:00–17:00 WIB', $decodedBody);
            $this->assertStringNotContainsString('24/7', $body);
            $this->assertStringNotContainsString('24/7', $decodedBody);
        } finally {
            $scheduleModel->delete([$schedSeninId, $schedJumatId]);
            $doctorModel->delete($doctorId);
            $userModel->delete($docUserId);
        }
    }

    public function testMainPublicPagesRespondWithHttp200(): void
    {
        $publicRoutes = [
            '/',
            '/mitra',
            '/mitra-dokter',
            '/login',
            '/auth/login',
            '/register',
            '/auth/register',
            '/forgot-password',
            '/auth/forgot-password',
        ];

        foreach ($publicRoutes as $route) {
            $res = $this->get($route);
            $res->assertStatus(200);
        }
    }
}
