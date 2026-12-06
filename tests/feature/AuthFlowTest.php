<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AuthFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = false;

    public function testValidRegistrationCreatesPatientAndRedirectsToLogin(): void
    {
        $userModel    = new \App\Models\UserModel();
        $patientModel = new \App\Models\PatientModel();
        $auditModel   = new \App\Models\AuditLogModel();
        $email        = 'auth-reg-valid-' . uniqid() . '@example.com';

        $createdUserId = null;

        try {
            $res = $this->post('/auth/register', [
                'name'             => 'Pasien Registrasi Valid',
                'email'            => $email,
                'phone'            => '081277770001',
                'password'         => 'sandiValid123',
                'password_confirm' => 'sandiValid123',
            ]);

            $res->assertRedirectTo('/auth/login');
            $res->assertSessionHas('success');

            $user = $userModel->where('email', $email)->first();
            $this->assertNotNull($user);
            $createdUserId = (int) $user['id'];
            $this->assertSame('patient', $user['role']);
            $this->assertTrue(password_verify('sandiValid123', (string) $user['password']));

            $patient = $patientModel->where('user_id', $createdUserId)->first();
            $this->assertNotNull($patient);
        } finally {
            if ($createdUserId !== null) {
                $auditModel->where('user_id', $createdUserId)->delete();
                $patientModel->where('user_id', $createdUserId)->delete();
                $userModel->delete($createdUserId);
            }
        }
    }

    public function testRegistrationRejectsShortPasswordMismatchedConfirmAndDuplicateEmail(): void
    {
        $userModel  = new \App\Models\UserModel();
        $dupEmail   = 'auth-reg-dup-' . uniqid() . '@example.com';
        $shortEmail = 'auth-reg-short-' . uniqid() . '@example.com';
        $misEmail   = 'auth-reg-mis-' . uniqid() . '@example.com';

        $existingId = (int) $userModel->insert([
            'name'     => 'Akun Sudah Ada',
            'email'    => $dupEmail,
            'phone'    => '081277770002',
            'password' => 'sandiExisting123',
            'role'     => 'patient',
        ]);

        try {
            // 1. Kata sandi kurang dari 8 karakter ditolak
            $resShort = $this->post('/auth/register', [
                'name'             => 'Pasien Sandi Pendek',
                'email'            => $shortEmail,
                'phone'            => '081277770003',
                'password'         => 'pendek7',
                'password_confirm' => 'pendek7',
            ]);
            $resShort->assertRedirectTo('/auth/register');
            $resShort->assertSessionHas('errors');
            $shortErrors = session()->getFlashdata('errors');
            $this->assertArrayHasKey('password', $shortErrors);
            $this->assertNull($userModel->where('email', $shortEmail)->first());

            // 2. Konfirmasi kata sandi tidak sama ditolak
            $resMismatch = $this->post('/auth/register', [
                'name'             => 'Pasien Konfirmasi Beda',
                'email'            => $misEmail,
                'phone'            => '081277770004',
                'password'         => 'sandiValid123',
                'password_confirm' => 'sandiBerbeda123',
            ]);
            $resMismatch->assertRedirectTo('/auth/register');
            $resMismatch->assertSessionHas('errors');
            $misErrors = session()->getFlashdata('errors');
            $this->assertArrayHasKey('password_confirm', $misErrors);
            $this->assertNull($userModel->where('email', $misEmail)->first());

            // 3. Email duplikat ditolak
            $resDup = $this->post('/auth/register', [
                'name'             => 'Pasien Email Duplikat',
                'email'            => $dupEmail,
                'phone'            => '081277770005',
                'password'         => 'sandiValid123',
                'password_confirm' => 'sandiValid123',
            ]);
            $resDup->assertRedirectTo('/auth/register');
            $resDup->assertSessionHas('errors');
            $dupErrors = session()->getFlashdata('errors');
            $this->assertArrayHasKey('email', $dupErrors);
            $this->assertSame(1, $userModel->where('email', $dupEmail)->countAllResults());
        } finally {
            $userModel->delete($existingId);
        }
    }

    public function testLoginRoutesEachRoleToOwnDashboardAndRejectsWrongCredentials(): void
    {
        $userModel   = new \App\Models\UserModel();
        $doctorModel = new \App\Models\DoctorModel();
        $auditModel  = new \App\Models\AuditLogModel();

        $roles = [
            'patient' => '/patient',
            'doctor'  => '/doctor',
            'farmasi' => '/pharmacy',
            'admin'   => '/admin',
        ];

        $createdUserIds  = [];
        $createdDoctorId = null;

        try {
            $accounts = [];
            $i = 10;
            foreach ($roles as $role => $expectedPath) {
                $email = "auth-login-{$role}-" . uniqid() . '@example.com';
                $uid   = (int) $userModel->insert([
                    'name'     => 'Uji Login ' . ucfirst($role),
                    'email'    => $email,
                    'phone'    => '0812777700' . $i++,
                    'password' => 'sandiBenar123',
                    'role'     => $role,
                ]);
                $createdUserIds[] = $uid;
                $accounts[$role]  = ['id' => $uid, 'email' => $email, 'path' => $expectedPath];

                if ($role === 'doctor') {
                    $createdDoctorId = (int) $doctorModel->insert([
                        'user_id'          => $uid,
                        'specialization'   => 'Dokter Umum',
                        'consultation_fee' => 50000,
                        'is_verified'      => 1,
                        'status'           => 'offline',
                    ]);
                }
            }

            // Login dengan kata sandi salah ditolak
            $resWrong = $this->post('/auth/login', [
                'email'    => $accounts['patient']['email'],
                'password' => 'kataSandiSalah999',
            ]);
            $resWrong->assertRedirectTo('/auth/login');
            $resWrong->assertSessionHas('error');
            $this->assertEmpty(session()->get('isLoggedIn'));

            // Login benar untuk setiap peran masuk ke dashboard masing-masing
            foreach ($accounts as $role => $acc) {
                session()->remove(['user_id', 'name', 'email', 'phone', 'role', 'isLoggedIn']);

                $res = $this->post('/auth/login', [
                    'email'    => $acc['email'],
                    'password' => 'sandiBenar123',
                ]);
                $res->assertRedirectTo($acc['path']);
                $this->assertTrue((bool) session()->get('isLoggedIn'));
                $this->assertSame($role, session()->get('role'));
            }

            // Login dokter mengubah status dokter menjadi online
            $docAfterLogin = $doctorModel->find($createdDoctorId);
            $this->assertSame('online', $docAfterLogin['status']);
        } finally {
            session()->remove(['user_id', 'name', 'email', 'phone', 'role', 'isLoggedIn']);
            if ($createdDoctorId !== null) {
                $doctorModel->delete($createdDoctorId);
            }
            if (! empty($createdUserIds)) {
                $auditModel->whereIn('user_id', $createdUserIds)->delete();
                $userModel->delete($createdUserIds);
            }
        }
    }

    public function testLogoutEndsSessionAndSetsDoctorStatusOffline(): void
    {
        $userModel   = new \App\Models\UserModel();
        $doctorModel = new \App\Models\DoctorModel();
        $auditModel  = new \App\Models\AuditLogModel();

        $docEmail  = 'auth-logout-doc-' . uniqid() . '@example.com';
        $docUserId = (int) $userModel->insert([
            'name'     => 'dr. Logout Uji',
            'email'    => $docEmail,
            'phone'    => '081277770099',
            'password' => 'sandiDokter123',
            'role'     => 'doctor',
        ]);
        $doctorId = (int) $doctorModel->insert([
            'user_id'          => $docUserId,
            'specialization'   => 'Dokter Umum',
            'consultation_fee' => 50000,
            'is_verified'      => 1,
            'status'           => 'offline',
        ]);

        try {
            // Login dokter membuat status online
            $loginRes = $this->post('/auth/login', [
                'email'    => $docEmail,
                'password' => 'sandiDokter123',
            ]);
            $loginRes->assertRedirectTo('/doctor');
            $this->assertSame('online', $doctorModel->find($doctorId)['status']);

            // Logout memanggil session()->destroy() untuk mengakhiri sesi dan mengubah status dokter kembali offline
            // Catatan: CodeIgniter\Session\Session::destroy() sengaja no-op saat ENVIRONMENT === 'testing',
            // sehingga kita menyuntikkan spy MockSession yang mencatat pemanggilan destroy() dan mengosongkan $_SESSION.
            $sessionConfig = config('Session');
            $driverClass   = $sessionConfig->driver;
            $spySession    = new class (new $driverClass($sessionConfig, '127.0.0.1'), $sessionConfig) extends \CodeIgniter\Test\Mock\MockSession {
                public bool $wasDestroyed = false;

                public function destroy()
                {
                    $this->wasDestroyed = true;
                    $_SESSION           = [];
                }
            };
            \Config\Services::injectMock('session', $spySession);

            $logoutRes = $this->withSession([
                'user_id'    => $docUserId,
                'name'       => 'dr. Logout Uji',
                'email'      => $docEmail,
                'role'       => 'doctor',
                'isLoggedIn' => true,
            ])->get('/logout');

            $logoutRes->assertRedirectTo('/auth/login');
            $logoutRes->assertSessionHas('success');
            $this->assertTrue($spySession->wasDestroyed, 'Auth::logout() harus memanggil session()->destroy().');
            $this->assertEmpty($spySession->get('isLoggedIn'));
            $this->assertSame('offline', $doctorModel->find($doctorId)['status']);

            // Akses area dokter sesudah sesi berakhir kembali diarahkan ke login
            $afterLogout = $this->withSession([])->get('/doctor');
            $afterLogout->assertRedirectTo('/auth/login');
        } finally {
            \Config\Services::resetSingle('session');
            $auditModel->where('user_id', $docUserId)->delete();
            $doctorModel->delete($doctorId);
            $userModel->delete($docUserId);
        }
    }
}
