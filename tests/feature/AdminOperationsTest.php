<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminOperationsTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    private function ensureAdminSession(): array
    {
        $userModel = new \App\Models\UserModel();
        $admin = $userModel->where('email', 'ops-admin@example.com')->first();
        $adminId = $admin ? (int) $admin['id'] : (int) $userModel->insert([
            'name'     => 'Admin Ops Uji',
            'email'    => 'ops-admin@example.com',
            'phone'    => '081233334401',
            'password' => 'secret123',
            'role'     => 'admin',
        ]);

        return [
            'user_id'    => $adminId,
            'name'       => 'Admin Ops Uji',
            'role'       => 'admin',
            'isLoggedIn' => true,
        ];
    }

    public function testDashboardReflectsDailyOperationalKpis(): void
    {
        $adminSession     = $this->ensureAdminSession();
        $userModel        = new \App\Models\UserModel();
        $doctorModel      = new \App\Models\DoctorModel();
        $patientModel     = new \App\Models\PatientModel();
        $appointmentModel = new \App\Models\AppointmentModel();
        $paymentModel     = new \App\Models\PaymentModel();

        $beforeToday   = (new \App\Models\AppointmentModel())->where('appointment_date', date('Y-m-d'))->where('status !=', 'cancelled')->countAllResults();
        $beforePending = (new \App\Models\PaymentModel())->where('status', 'waiting_verification')->countAllResults();
        $beforeUnver   = (new \App\Models\DoctorModel())->where('is_verified', 0)->countAllResults();

        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Ops Unverified',
            'email'    => 'ops-doc-' . uniqid() . '@example.com',
            'phone'    => '081233334402',
            'password' => 'secret123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 0,
            'status'           => 'offline',
        ]);
        $patUserId = (int) $userModel->insert([
            'name'     => 'Pasien Ops Uji',
            'email'    => 'ops-pat-' . uniqid() . '@example.com',
            'phone'    => '081233334403',
            'password' => 'secret123',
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
            'time_slot'        => '11:00:00',
            'reason'           => 'Uji KPI harian',
            'queue_number'     => 'Q-OPS1',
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
            $res = $this->withSession($adminSession)->get('/admin');
            $res->assertStatus(200);
            $body = $res->getBody();

            $this->assertStringContainsString('Antrean Operasional Hari Ini', $body);
            $this->assertMatchesRegularExpression('/id="kpi-today-appointments"[^>]*>' . ($beforeToday + 1) . '</', $body);
            $this->assertMatchesRegularExpression('/id="kpi-pending-payments"[^>]*>' . ($beforePending + 1) . '</', $body);
            $this->assertMatchesRegularExpression('/id="kpi-unverified-doctors"[^>]*>' . ($beforeUnver + 1) . '</', $body);
        } finally {
            $paymentModel->delete($paymentId);
            $appointmentModel->delete($appointmentId);
            $patientModel->delete($patientId);
            $doctorModel->delete($doctorId);
            $userModel->delete([$docUserId, $patUserId]);
        }
    }

    public function testAddDoctorValidatesPasswordConfirmServerSide(): void
    {
        $adminSession = $this->ensureAdminSession();
        $userModel    = new \App\Models\UserModel();
        $doctorModel  = new \App\Models\DoctorModel();
        $auditModel   = new \App\Models\AuditLogModel();

        $badEmail  = 'bad-doc-' . uniqid() . '@example.com';
        $goodEmail = 'good-doc-' . uniqid() . '@example.com';

        $createdUserId   = null;
        $createdDoctorId = null;

        try {
            // 1. Empty password_confirm rejected
            $resEmpty = $this->withSession($adminSession)->post('/admin/doctors/add', [
                'name'             => 'dr. Tanpa Konfirmasi',
                'email'            => $badEmail,
                'phone'            => '081233334410',
                'password'         => 'rahasia123',
                'password_confirm' => '',
                'specialization'   => 'Dokter Umum',
                'experience_years' => 4,
                'consultation_fee' => 60000,
                'str_number'       => 'STR-001',
                'sip_number'       => 'SIP-001',
            ]);
            $resEmpty->assertRedirectTo('/admin/doctors');
            $resEmpty->assertSessionHas('error');
            $this->assertNull($userModel->where('email', $badEmail)->first());

            // 2. Mismatched password_confirm rejected
            $resMismatch = $this->withSession($adminSession)->post('/admin/doctors/add', [
                'name'             => 'dr. Salah Konfirmasi',
                'email'            => $badEmail,
                'phone'            => '081233334411',
                'password'         => 'rahasia123',
                'password_confirm' => 'berbeda999',
                'specialization'   => 'Dokter Umum',
                'experience_years' => 4,
                'consultation_fee' => 60000,
                'str_number'       => 'STR-002',
                'sip_number'       => 'SIP-002',
            ]);
            $resMismatch->assertRedirectTo('/admin/doctors');
            $resMismatch->assertSessionHas('error');
            $this->assertNull($userModel->where('email', $badEmail)->first());

            // 3. Matching password_confirm succeeds
            $resGood = $this->withSession($adminSession)->post('/admin/doctors/add', [
                'name'             => 'dr. Konfirmasi Valid',
                'email'            => $goodEmail,
                'phone'            => '081233334412',
                'password'         => 'rahasia123',
                'password_confirm' => 'rahasia123',
                'specialization'   => 'Dokter Umum',
                'experience_years' => 5,
                'consultation_fee' => 75000,
                'str_number'       => 'STR-003',
                'sip_number'       => 'SIP-003',
            ]);
            $resGood->assertRedirectTo('/admin/doctors');
            $resGood->assertSessionHas('success');

            $createdUser = $userModel->where('email', $goodEmail)->first();
            $this->assertNotNull($createdUser);
            $createdUserId = (int) $createdUser['id'];
            $createdDoc = $doctorModel->where('user_id', $createdUserId)->first();
            $this->assertNotNull($createdDoc);
            $createdDoctorId = (int) $createdDoc['id'];
        } finally {
            if ($createdDoctorId) {
                $doctorModel->delete($createdDoctorId);
            }
            if ($createdUserId) {
                $userModel->delete($createdUserId);
            }
            $auditModel->where('user_id', $adminSession['user_id'])->like('details', $goodEmail)->delete();
        }
    }
}
