<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    private function createAdmin(): array
    {
        $userModel = new \App\Models\UserModel();
        $email     = 'admflow-admin-' . uniqid() . '@example.com';
        $userId    = (int) $userModel->insert([
            'name'     => 'Admin Flow Uji',
            'email'    => $email,
            'phone'    => '0812444400' . random_int(10, 99),
            'password' => 'rahasia123',
            'role'     => 'admin',
        ]);

        return [
            'user_id' => $userId,
            'session' => [
                'user_id'    => $userId,
                'name'       => 'Admin Flow Uji',
                'email'      => $email,
                'role'       => 'admin',
                'isLoggedIn' => true,
            ],
        ];
    }

    public function testApproveConsultationPaymentWithNoteMarksPaidAndMovesAppointmentToPending(): void
    {
        $userModel        = new \App\Models\UserModel();
        $doctorModel      = new \App\Models\DoctorModel();
        $patientModel     = new \App\Models\PatientModel();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel     = new \App\Models\PaymentModel();
        $notifModel       = new \App\Models\NotificationModel();
        $auditModel       = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $admin     = $this->createAdmin();
        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Approve Uji',
            'email'    => 'admflow-doc-' . uniqid() . '@example.com',
            'phone'    => '081244440101',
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
            'name'     => 'Pasien Approve Uji',
            'email'    => 'admflow-pat-' . uniqid() . '@example.com',
            'phone'    => '081244440102',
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
            'appointment_date' => date('Y-m-d', strtotime('+1 day')),
            'time_slot'        => '09:30:00',
            'reason'           => 'Uji approve pembayaran konsultasi',
            'queue_number'     => 'Q-APV1',
            'status'           => 'unpaid',
        ]);
        $paymentId = (int) $paymentModel->insert([
            'appointment_id' => $appointmentId,
            'type'           => 'consultation',
            'amount'         => 52500,
            'payment_method' => 'bca_va',
            'status'         => 'waiting_verification',
        ]);

        try {
            $note = 'Mutasi rekening BCA terverifikasi sesuai tagihan';
            $res  = $this->withSession($admin['session'])->post('/admin/transactions/verify', [
                'payment_id' => (string) $paymentId,
                'status'     => 'paid',
                'reason'     => $note,
            ]);

            $res->assertRedirect();
            $res->assertSessionHas('success');

            $paymentAfter     = $paymentModel->find($paymentId);
            $appointmentAfter = $appointmentModel->find($appointmentId);
            $this->assertSame('paid', $paymentAfter['status']);
            $this->assertSame($note, $paymentAfter['verification_note']);
            $this->assertNotEmpty($paymentAfter['payment_date']);
            $this->assertSame('pending', $appointmentAfter['status']);

            $auditAfter = $auditModel->where('id >', $maxAudit)->orderBy('id', 'DESC')->first();
            $this->assertNotNull($auditAfter);
            $this->assertStringContainsString('Lunas', (string) $auditAfter['details']);
            $this->assertStringContainsString($note, (string) $auditAfter['details']);

            $patNotif = $notifModel->where('id >', $maxNotif)->where('user_id', $patUserId)->orderBy('id', 'DESC')->first();
            $this->assertNotNull($patNotif);
            $this->assertStringContainsString('Lunas', (string) $patNotif['message']);
            $this->assertStringContainsString($note, (string) $patNotif['message']);

            $txPage = $this->withSession($admin['session'])->get('/admin/transactions');
            $txPage->assertStatus(200);
            $txPage->assertSee('Lunas');
            $txPage->assertSee($note);
        } finally {
            $paymentModel->delete($paymentId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$admin['user_id'], $docUserId, $patUserId]);
        }
    }

    public function testApprovePrescriptionPaymentWithNoteMovesPrescriptionToRedeemed(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $prescriptionModel = new \App\Models\PrescriptionModel();
        $paymentModel      = new \App\Models\PaymentModel();
        $notifModel        = new \App\Models\NotificationModel();
        $auditModel        = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $admin     = $this->createAdmin();
        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Approve Resep',
            'email'    => 'admflow-rxdoc-' . uniqid() . '@example.com',
            'phone'    => '081244440201',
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
            'name'     => 'Pasien Approve Resep',
            'email'    => 'admflow-rxpat-' . uniqid() . '@example.com',
            'phone'    => '081244440202',
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'male',
        ]);
        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doctorId,
            'appointment_date' => date('Y-m-d'),
            'time_slot'        => '10:30:00',
            'reason'           => 'Uji approve pembayaran resep',
            'queue_number'     => 'Q-APRX',
            'status'           => 'completed',
        ]);
        $consultationId = (int) $consultationModel->insert([
            'appointment_id' => $appointmentId,
            'diagnosis'      => 'Flu Ringan',
            'doctor_notes'   => 'Minum obat rutin',
            'status'         => 'ended',
        ]);
        $rxId = (int) $prescriptionModel->insert([
            'consultation_id' => $consultationId,
            'status'          => 'issued',
            'notes'           => 'Resep uji approve',
        ]);
        $paymentId = (int) $paymentModel->insert([
            'appointment_id' => $appointmentId,
            'type'           => 'prescription',
            'amount'         => 30000,
            'payment_method' => 'gopay',
            'status'         => 'waiting_verification',
        ]);

        try {
            $note = 'Pembayaran GoPay resep cocok';
            $res  = $this->withSession($admin['session'])->post('/admin/transactions/verify', [
                'payment_id' => (string) $paymentId,
                'status'     => 'paid',
                'reason'     => $note,
            ]);

            $res->assertRedirect();
            $res->assertSessionHas('success');

            $this->assertSame('paid', $paymentModel->find($paymentId)['status']);
            $this->assertSame($note, $paymentModel->find($paymentId)['verification_note']);
            $this->assertSame('redeemed', $prescriptionModel->find($rxId)['status']);
        } finally {
            $paymentModel->delete($paymentId);
            $prescriptionModel->delete($rxId);
            $consultationModel->delete($consultationId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$admin['user_id'], $docUserId, $patUserId]);
        }
    }

    public function testAdminPatientDetailShowsCompleteMedicalRecordsIncludingVitalsWithoutDiagnosis(): void
    {
        $userModel         = new \App\Models\UserModel();
        $doctorModel       = new \App\Models\DoctorModel();
        $patientModel      = new \App\Models\PatientModel();
        $appointmentModel  = new \App\Models\AppointmentModel();
        $consultationModel = new \App\Models\ConsultationModel();
        $recordModel       = new \App\Models\MedicalRecordModel();

        $admin      = $this->createAdmin();
        $doc1UserId = (int) $userModel->insert([
            'name'     => 'dr. Lengkap Satu',
            'email'    => 'admflow-d1-' . uniqid() . '@example.com',
            'phone'    => '081244440301',
            'password' => 'rahasia123',
            'role'     => 'doctor',
        ]);
        $doc1Id = (int) $doctorModel->insert([
            'user_id'          => $doc1UserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);
        $doc2UserId = (int) $userModel->insert([
            'name'     => 'dr. Lengkap Dua',
            'email'    => 'admflow-d2-' . uniqid() . '@example.com',
            'phone'    => '081244440302',
            'password' => 'rahasia123',
            'role'     => 'doctor',
        ]);
        $doc2Id = (int) $doctorModel->insert([
            'user_id'          => $doc2UserId,
            'specialization'   => 'Spesialis Penyakit Dalam',
            'consultation_fee' => 120000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);
        $patUserId = (int) $userModel->insert([
            'name'     => 'Pasien Rekam Lengkap',
            'email'    => 'admflow-pl-' . uniqid() . '@example.com',
            'phone'    => '081244440303',
            'password' => 'rahasia123',
            'role'     => 'patient',
        ]);
        $patientId = (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'female',
        ]);

        // Kunjungan 1: diagnosis terisi + vital + ringkasan + tindak lanjut
        $app1 = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doc1Id,
            'appointment_date' => '2026-12-03',
            'time_slot'        => '09:00:00',
            'reason'           => 'Pemeriksaan rutin',
            'queue_number'     => 'Q-AL1',
            'status'           => 'completed',
        ]);
        $con1 = (int) $consultationModel->insert([
            'appointment_id' => $app1,
            'diagnosis'      => 'Gastritis Ringan',
            'doctor_notes'   => 'Atur pola makan',
            'follow_up'      => 'Kontrol 1 minggu',
            'status'         => 'ended',
        ]);
        $rec1 = (int) $recordModel->insert([
            'patient_id'      => $patientId,
            'consultation_id' => $con1,
            'blood_pressure'  => '116/74',
            'weight'          => 55.5,
            'height'          => 160.0,
            'summary'         => 'Gastritis membaik dengan terapi oral',
        ]);

        // Kunjungan 2: diagnosis kosong, hanya vital + ringkasan (tetap wajib tampil di blok Catatan Medis)
        $app2 = (int) $appointmentModel->insert([
            'patient_id'       => $patientId,
            'doctor_id'        => $doc2Id,
            'appointment_date' => '2026-12-04',
            'time_slot'        => '14:00:00',
            'reason'           => 'Cek tekanan darah berkala',
            'queue_number'     => 'Q-AL2',
            'status'           => 'completed',
        ]);
        $con2 = (int) $consultationModel->insert([
            'appointment_id' => $app2,
            'diagnosis'      => '',
            'doctor_notes'   => '',
            'follow_up'      => '',
            'status'         => 'ended',
        ]);
        $rec2 = (int) $recordModel->insert([
            'patient_id'      => $patientId,
            'consultation_id' => $con2,
            'blood_pressure'  => '134/86',
            'weight'          => 56.0,
            'height'          => 160.0,
            'summary'         => 'Observasi tekanan darah tanpa diagnosis khusus',
        ]);

        try {
            $res = $this->withSession($admin['session'])->get('/admin/patients/detail/' . $patientId);
            $res->assertStatus(200);
            $body = $res->getBody();

            $this->assertStringContainsString('Pasien Rekam Lengkap', $body);
            $this->assertStringContainsString('2 Kunjungan', $body);
            $this->assertStringContainsString('dr. Lengkap Satu', $body);
            $this->assertStringContainsString('Gastritis Ringan', $body);
            $this->assertStringContainsString('116/74', $body);
            $this->assertStringContainsString('55.5', $body);
            $this->assertStringContainsString('160', $body);
            $this->assertStringContainsString('Gastritis membaik dengan terapi oral', $body);
            $this->assertStringContainsString('dr. Lengkap Dua', $body);
            $this->assertStringContainsString('134/86', $body);
            $this->assertStringContainsString('Observasi tekanan darah tanpa diagnosis khusus', $body);
        } finally {
            $recordModel->delete([$rec1, $rec2]);
            $consultationModel->delete([$con1, $con2]);
            $appointmentModel->delete([$app1, $app2]);
            $patientModel->delete($patientId);
            $doctorModel->delete([$doc1Id, $doc2Id]);
            $userModel->delete([$admin['user_id'], $doc1UserId, $doc2UserId, $patUserId]);
        }
    }
}
