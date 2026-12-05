<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PaymentVerificationTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    private function ensureFixtureUsers(): array
    {
        $userModel = new \App\Models\UserModel();
        $doctorModel = new \App\Models\DoctorModel();
        $patientModel = new \App\Models\PatientModel();

        $admin = $userModel->where('email', 'verify-admin@example.com')->first();
        $adminUserId = $admin ? (int) $admin['id'] : (int) $userModel->insert([
            'name'     => 'Admin Uji Verifikasi',
            'email'    => 'verify-admin@example.com',
            'phone'    => '081111111101',
            'password' => 'secret123',
            'role'     => 'admin',
        ]);

        $docUser = $userModel->where('email', 'verify-doc@example.com')->first();
        $docUserId = $docUser ? (int) $docUser['id'] : (int) $userModel->insert([
            'name'     => 'Dokter Uji Verifikasi',
            'email'    => 'verify-doc@example.com',
            'phone'    => '081111111102',
            'password' => 'secret123',
            'role'     => 'doctor',
        ]);
        $doctor = $doctorModel->where('user_id', $docUserId)->first();
        $doctorId = $doctor ? (int) $doctor['id'] : (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);

        $patUser = $userModel->where('email', 'verify-pat@example.com')->first();
        $patUserId = $patUser ? (int) $patUser['id'] : (int) $userModel->insert([
            'name'     => 'Pasien Uji Verifikasi',
            'email'    => 'verify-pat@example.com',
            'phone'    => '081111111103',
            'password' => 'secret123',
            'role'     => 'patient',
        ]);
        $patient = $patientModel->where('user_id', $patUserId)->first();
        $patientId = $patient ? (int) $patient['id'] : (int) $patientModel->insert([
            'user_id' => $patUserId,
            'gender'  => 'male',
        ]);

        return [
            'admin_user_id' => $adminUserId,
            'doctor_id'     => $doctorId,
            'patient_id'    => $patientId,
            'pat_user_id'   => $patUserId,
        ];
    }

    public function testRejectWithoutReasonIsBlockedAndKeepsStatusUnchanged(): void
    {
        $fx = $this->ensureFixtureUsers();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel = new \App\Models\PaymentModel();

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $fx['patient_id'],
            'doctor_id'        => $fx['doctor_id'],
            'appointment_date' => '2026-12-15',
            'time_slot'        => '09:00:00',
            'reason'           => 'Uji tolak tanpa alasan',
            'queue_number'     => 'Q-T01',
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
            $adminSession = [
                'user_id'    => $fx['admin_user_id'],
                'name'       => 'Admin Uji Verifikasi',
                'role'       => 'admin',
                'isLoggedIn' => true,
            ];

            $resEmpty = $this->withSession($adminSession)->post('/admin/transactions/verify', [
                'payment_id' => $paymentId,
                'status'     => 'failed',
                'reason'     => '   ',
            ]);
            $resEmpty->assertRedirect();
            $resEmpty->assertSessionHas('error');

            $resShort = $this->withSession($adminSession)->post('/admin/transactions/verify', [
                'payment_id' => $paymentId,
                'status'     => 'failed',
                'reason'     => 'ab',
            ]);
            $resShort->assertRedirect();
            $resShort->assertSessionHas('error');

            $paymentAfter = $paymentModel->find($paymentId);
            $appointmentAfter = $appointmentModel->find($appointmentId);

            $this->assertSame('waiting_verification', $paymentAfter['status']);
            $this->assertNull($paymentAfter['verification_note']);
            $this->assertSame('unpaid', $appointmentAfter['status']);
        } finally {
            $paymentModel->delete($paymentId);
            $appointmentModel->delete($appointmentId);
        }
    }

    public function testRejectConsultationWithReasonCancelsUnpaidAppointmentAndLogsNote(): void
    {
        $fx = $this->ensureFixtureUsers();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel = new \App\Models\PaymentModel();
        $notifModel = new \App\Models\NotificationModel();
        $auditModel = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $fx['patient_id'],
            'doctor_id'        => $fx['doctor_id'],
            'appointment_date' => '2026-12-16',
            'time_slot'        => '10:00:00',
            'reason'           => 'Uji tolak dengan alasan',
            'queue_number'     => 'Q-T02',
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
            $reason = 'Nominal bukti transfer tidak sesuai tagihan';
            $res = $this->withSession([
                'user_id'    => $fx['admin_user_id'],
                'name'       => 'Admin Uji Verifikasi',
                'role'       => 'admin',
                'isLoggedIn' => true,
            ])->post('/admin/transactions/verify', [
                'payment_id' => $paymentId,
                'status'     => 'failed',
                'reason'     => $reason,
            ]);

            $res->assertRedirect();
            $res->assertSessionHas('success');

            $paymentAfter = $paymentModel->find($paymentId);
            $appointmentAfter = $appointmentModel->find($appointmentId);
            $auditAfter = $auditModel->where('id >', $maxAudit)->orderBy('id', 'DESC')->first();
            $notifAfter = $notifModel->where('id >', $maxNotif)->where('user_id', $fx['pat_user_id'])->orderBy('id', 'DESC')->first();

            $this->assertSame('failed', $paymentAfter['status']);
            $this->assertSame($reason, $paymentAfter['verification_note']);
            $this->assertSame('cancelled', $appointmentAfter['status']);
            $this->assertNotNull($auditAfter);
            $this->assertStringContainsString($reason, (string) $auditAfter['details']);
            $this->assertNotNull($notifAfter);
            $this->assertStringContainsString($reason, (string) $notifAfter['message']);
            $this->assertStringContainsString('buat janji temu baru', strtolower((string) $notifAfter['message']));
        } finally {
            $paymentModel->delete($paymentId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
        }
    }

    public function testRejectDoesNotCancelAlreadyConfirmedAppointmentAndLogsAnomaly(): void
    {
        $fx = $this->ensureFixtureUsers();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel = new \App\Models\PaymentModel();
        $notifModel = new \App\Models\NotificationModel();
        $auditModel = new \App\Models\AuditLogModel();

        $maxNotif = (int) (($notifModel->selectMax('id')->first()['id']) ?? 0);
        $maxAudit = (int) (($auditModel->selectMax('id')->first()['id']) ?? 0);

        $appointmentId = (int) $appointmentModel->insert([
            'patient_id'       => $fx['patient_id'],
            'doctor_id'        => $fx['doctor_id'],
            'appointment_date' => '2026-12-17',
            'time_slot'        => '11:00:00',
            'reason'           => 'Uji anomali confirmed',
            'queue_number'     => 'Q-T03',
            'status'           => 'confirmed',
        ]);
        $paymentId = (int) $paymentModel->insert([
            'appointment_id' => $appointmentId,
            'type'           => 'consultation',
            'amount'         => 52500,
            'payment_method' => 'bca_va',
            'status'         => 'waiting_verification',
        ]);

        try {
            $reason = 'Bukti transfer dibatalkan pihak bank';
            $res = $this->withSession([
                'user_id'    => $fx['admin_user_id'],
                'name'       => 'Admin Uji Verifikasi',
                'role'       => 'admin',
                'isLoggedIn' => true,
            ])->post('/admin/transactions/verify', [
                'payment_id' => $paymentId,
                'status'     => 'failed',
                'reason'     => $reason,
            ]);

            $res->assertRedirect();

            $paymentAfter = $paymentModel->find($paymentId);
            $appointmentAfter = $appointmentModel->find($appointmentId);
            $auditAfter = $auditModel->where('id >', $maxAudit)->orderBy('id', 'DESC')->first();

            $this->assertSame('failed', $paymentAfter['status']);
            $this->assertSame('confirmed', $appointmentAfter['status']);
            $this->assertNotNull($auditAfter);
            $this->assertStringContainsString('Anomali', (string) $auditAfter['details']);
        } finally {
            $paymentModel->delete($paymentId);
            $appointmentModel->delete($appointmentId);
            $notifModel->where('id >', $maxNotif)->delete();
            $auditModel->where('id >', $maxAudit)->delete();
        }
    }
}
