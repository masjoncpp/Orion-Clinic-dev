<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\PasswordResetModel;
use App\Models\UserModel;
use Throwable;

class Auth extends BaseController
{
    private const GENERIC_RESET_NOTICE = 'Jika alamat email terdaftar di sistem kami, tautan untuk mengatur ulang kata sandi telah dikirim dan berlaku selama 15 menit.';
    private const INVALID_RESET_TOKEN_ERROR = 'Tautan atur ulang kata sandi tidak valid, sudah digunakan, atau telah kedaluwarsa.';
    private function redirectByRole(?string $role)
    {
        $routes = ['doctor' => '/doctor', 'farmasi' => '/pharmacy', 'admin' => '/admin'];
        return redirect()->to($routes[$role] ?? '/patient');
    }

    private function recordAudit(?int $userId, string $action, string $details): void
    {
        try {
            (new AuditLogModel())->insert([
                'user_id'    => $userId,
                'action'     => $action,
                'details'    => $details,
                'ip_address' => $this->request->getIPAddress(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            log_message('warning', 'Gagal mencatat audit log auth: {msg}', ['msg' => $e->getMessage()]);
        }
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }
        return view('auth/login', ['hide_sidebar' => true, 'suppress_flash_toast' => true, 'title' => 'Masuk - Orion Clinic']);
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/register', ['hide_sidebar' => true, 'suppress_flash_toast' => true, 'title' => 'Daftar Akun - Orion Clinic']);
    }

    public function processRegister()
    {
        $model = new UserModel();

        $name       = trim((string) $this->request->getPost('name'));
        $email      = trim((string) $this->request->getPost('email'));
        $phoneRaw   = trim((string) $this->request->getPost('phone'));
        $phone      = preg_replace('/[^0-9]/', '', $phoneRaw);
        $password   = (string) $this->request->getPost('password');
        $rawConfirm = $this->request->getPost('password_confirm');

        // Validasi minimal 8 karakter & konfirmasi kata sandi (wajib saat field dikirim dari form web)
        $extraErrors = [];
        if (mb_strlen($password) < 8) {
            $extraErrors['password'] = 'Kata sandi minimal 8 karakter.';
        }
        if ($rawConfirm !== null) {
            $passwordConfirm = (string) $rawConfirm;
            if ($passwordConfirm === '') {
                $extraErrors['password_confirm'] = 'Konfirmasi kata sandi wajib diisi.';
            } elseif ($password !== $passwordConfirm) {
                $extraErrors['password_confirm'] = 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
            }
        }

        if (!empty($extraErrors)) {
            return redirect()->to('/auth/register')
                ->withInput()
                ->with('errors', $extraErrors);
        }

        $data = [
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => $password,
            'role'     => 'patient',
        ];

        try {
            $saved = $model->save($data);
        } catch (Throwable $exception) {
            log_message('error', 'Register failed because the user store is unavailable: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()->to('/auth/register')
                ->withInput()
                ->with('error', 'Pendaftaran belum dapat diproses karena koneksi database belum tersedia.');
        }

        if (! $saved) {
            return redirect()->to('/auth/register')
                ->withInput()
                ->with('errors', $model->errors());
        }

        // Create Patient Profile
        $userId = (int) $model->getInsertID();
        $patientModel = new \App\Models\PatientModel();
        $patientModel->save([
            'user_id' => $userId,
            'gender'  => 'male',
        ]);

        $this->recordAudit($userId, 'Registrasi Akun', "Pasien baru mendaftar: {$name} ({$email}).");

        return redirect()->to('/auth/login')->with('success', 'Pendaftaran akun berhasil. Silakan masuk dengan akun baru Anda.');
    }

    public function processLogin()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->to('/auth/login')
                ->withInput()
                ->with('error', 'Email dan kata sandi wajib diisi.');
        }

        $model = new UserModel();
        try {
            $user = $model->where('email', $email)->first();
        } catch (Throwable $exception) {
            log_message('error', 'Login failed because the user store is unavailable: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()->to('/auth/login')
                ->withInput()
                ->with('error', 'Proses masuk belum dapat diproses karena koneksi database belum tersedia.');
        }

        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate();

            session()->set([
                'user_id'    => $user['id'],
                'name'       => $user['name'],
                'email'      => $user['email'],
                'phone'      => $user['phone'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);

            // Finding #11: Catat aksi login di audit log
            $roleText = role_label($user['role'] ?? 'patient');
            $this->recordAudit((int) $user['id'], 'Login', "{$user['name']} ({$roleText}) masuk ke sistem.");

            if ($user['role'] === 'doctor') {
                $doctorModel = new \App\Models\DoctorModel();
                $doctor = $doctorModel->where('user_id', $user['id'])->first();
                if ($doctor) {
                    $doctorModel->update($doctor['id'], ['status' => 'online']);
                }
                return redirect()->to('/doctor');
            } elseif ($user['role'] === 'farmasi') {
                return redirect()->to('/pharmacy');
            } elseif ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            } else {
                return redirect()->to('/patient');
            }
        }

        return redirect()->to('/auth/login')
            ->withInput()
            ->with('error', 'Email atau kata sandi yang Anda masukkan salah.');
    }

    private function isEmailTransportAvailable(): bool
    {
        $cfg      = config('Email');
        $from     = trim((string) ($cfg->fromEmail ?: env('email.fromEmail', '')));
        $smtpHost = trim((string) ($cfg->SMTPHost ?: env('email.SMTPHost', '')));

        if ($cfg->protocol === 'smtp') {
            return $from !== '' && $smtpHost !== '';
        }

        return $from !== '' && $cfg->mailPath !== '' && is_executable($cfg->mailPath);
    }

    private function deliverResetLink(string $recipientEmail, string $resetUrl): string
    {
        if ($this->isEmailTransportAvailable()) {
            try {
                $cfg      = config('Email');
                $from     = trim((string) ($cfg->fromEmail ?: env('email.fromEmail', '')));
                $fromName = trim((string) ($cfg->fromName ?: env('email.fromName', 'Orion Clinic')));

                $emailService = \Config\Services::email();
                $emailService->clear(true);
                $emailService->setFrom($from, $fromName ?: 'Orion Clinic');
                $emailService->setTo($recipientEmail);
                $emailService->setSubject('Atur Ulang Kata Sandi - Orion Clinic');
                $emailService->setMessage(
                    "Halo,\n\n"
                    . "Kami menerima permintaan untuk mengatur ulang kata sandi akun Orion Clinic Anda.\n"
                    . "Gunakan tautan berikut dalam 15 menit:\n"
                    . "{$resetUrl}\n\n"
                    . "Jika Anda tidak meminta perubahan ini, abaikan pesan ini."
                );

                if ($emailService->send(false)) {
                    return 'email';
                }

                log_message('warning', 'Pengiriman email reset kata sandi gagal untuk {email}.', [
                    'email' => $recipientEmail,
                ]);
            } catch (Throwable $exception) {
                log_message('warning', 'Gagal mengirim email reset kata sandi: {message}', [
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        if (ENVIRONMENT === 'development') {
            log_message('info', '[DEV-ONLY PASSWORD RESET] Tautan atur ulang kata sandi untuk {email}: {url}', [
                'email' => $recipientEmail,
                'url'   => $resetUrl,
            ]);

            return 'dev_log';
        }

        log_message('warning', 'Transport email reset kata sandi belum terkonfigurasi; tautan tidak dikirim.');

        return 'suppressed';
    }

    public function forgotPassword()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        return view('auth/forgot_password', [
            'hide_sidebar'         => true,
            'suppress_flash_toast' => true,
            'title'                => 'Lupa Kata Sandi - Orion Clinic',
        ]);
    }

    public function processForgotPassword()
    {
        $email = trim((string) $this->request->getPost('email'));

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->to('/auth/forgot-password')
                ->withInput()
                ->with('errors', ['email' => 'Masukkan alamat email yang valid.']);
        }

        $model = new UserModel();
        try {
            $user = $model->where('email', $email)->first();
        } catch (Throwable $exception) {
            log_message('error', 'Forgot password lookup failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()->to('/auth/forgot-password')
                ->with('error', 'Permintaan pemulihan belum dapat diproses karena koneksi database belum tersedia.');
        }

        if ($user) {
            try {
                $resetModel = new PasswordResetModel();
                $rawToken   = $resetModel->issueToken((int) $user['id'], 900);
                $resetUrl   = site_url('auth/reset-password') . '?token=' . rawurlencode($rawToken);
                $channel    = $this->deliverResetLink((string) $user['email'], $resetUrl);

                $this->recordAudit(
                    (int) $user['id'],
                    'Permintaan Reset Kata Sandi',
                    "Permintaan reset kata sandi diproses untuk {$user['email']} (jalur: {$channel})."
                );
            } catch (Throwable $exception) {
                log_message('error', 'Failed to issue password reset token: {message}', [
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()->to('/auth/forgot-password')
            ->with('success', self::GENERIC_RESET_NOTICE);
    }

    public function resetPassword()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        $token      = trim((string) $this->request->getGet('token'));
        $resetModel = new PasswordResetModel();
        $resetRow   = $resetModel->verifyRawToken($token);
        $user       = $resetRow ? (new UserModel())->find((int) $resetRow['user_id']) : null;

        if (! $resetRow || ! $user) {
            return redirect()->to('/auth/forgot-password')
                ->with('error', self::INVALID_RESET_TOKEN_ERROR);
        }

        return view('auth/reset_password', [
            'hide_sidebar'         => true,
            'suppress_flash_toast' => true,
            'title'                => 'Atur Ulang Kata Sandi - Orion Clinic',
            'token'                => $token,
        ]);
    }

    public function processResetPassword()
    {
        $token           = trim((string) $this->request->getPost('token'));
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        $resetModel = new PasswordResetModel();
        $resetRow   = $resetModel->verifyRawToken($token);
        $user       = $resetRow ? (new UserModel())->find((int) $resetRow['user_id']) : null;

        if (! $resetRow || ! $user) {
            return redirect()->to('/auth/forgot-password')
                ->with('error', self::INVALID_RESET_TOKEN_ERROR);
        }

        $errors = [];
        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Kata sandi baru minimal 8 karakter.';
        }
        if ($passwordConfirm === '') {
            $errors['password_confirm'] = 'Konfirmasi kata sandi wajib diisi.';
        } elseif ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Konfirmasi kata sandi tidak cocok dengan kata sandi baru.';
        }

        if (! empty($errors)) {
            return view('auth/reset_password', [
                'hide_sidebar'         => true,
                'suppress_flash_toast' => true,
                'title'                => 'Atur Ulang Kata Sandi - Orion Clinic',
                'token'                => $token,
                'errors'               => $errors,
            ]);
        }

        $userModel = new UserModel();
        $db        = \Config\Database::connect();

        try {
            $db->transStart();
            $updated = $userModel->skipValidation(true)->update((int) $user['id'], [
                'password' => $password,
            ]);
            if ($updated) {
                $resetModel->consumeToken((int) $resetRow['id'], (int) $user['id']);
            }
            $db->transComplete();

            if (! $updated || ! $db->transStatus()) {
                return view('auth/reset_password', [
                    'hide_sidebar'         => true,
                    'suppress_flash_toast' => true,
                    'title'                => 'Atur Ulang Kata Sandi - Orion Clinic',
                    'token'                => $token,
                    'formError'            => 'Gagal memperbarui kata sandi. Silakan coba kembali.',
                ]);
            }
        } catch (Throwable $exception) {
            log_message('error', 'Reset password update failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return view('auth/reset_password', [
                'hide_sidebar'         => true,
                'suppress_flash_toast' => true,
                'title'                => 'Atur Ulang Kata Sandi - Orion Clinic',
                'token'                => $token,
                'formError'            => 'Kata sandi belum dapat disimpan karena koneksi database belum tersedia.',
            ]);
        }

        $this->recordAudit((int) $user['id'], 'Reset Kata Sandi', "Pengguna {$user['email']} berhasil mengatur ulang kata sandi.");

        return redirect()->to('/auth/login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }

    public function logout()
    {
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') === 'doctor') {
                $doctorModel = new \App\Models\DoctorModel();
                $doctor = $doctorModel->where('user_id', session()->get('user_id'))->first();
                if ($doctor) {
                    $doctorModel->update($doctor['id'], ['status' => 'offline']);
                }
            }
            session()->destroy();
        }

        return redirect()->to('/auth/login')->with('success', 'Anda berhasil keluar akun.');
    }
}
