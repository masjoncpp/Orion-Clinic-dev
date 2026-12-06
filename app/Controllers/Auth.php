<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\UserModel;
use Throwable;

class Auth extends BaseController
{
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

    private function buildResetSecret(string $passwordHash): string
    {
        $appKey = (string) (env('encryption.key') ?: 'orion-clinic-local-reset-secret');
        return $appKey . '|' . APPPATH . '|' . $passwordHash;
    }

    private function generateResetToken(array $user): string
    {
        $payload = json_encode([
            'uid' => (int) $user['id'],
            'exp' => time() + 900,
        ], JSON_UNESCAPED_SLASHES);

        $encoded = rtrim(strtr(base64_encode((string) $payload), '+/', '-_'), '=');
        $sig = hash_hmac('sha256', $encoded, $this->buildResetSecret((string) ($user['password'] ?? '')));

        return $encoded . '.' . $sig;
    }

    private function verifyResetToken(string $token): ?array
    {
        if ($token === '' || substr_count($token, '.') !== 1) {
            return null;
        }

        [$encoded, $sig] = explode('.', $token, 2);
        if ($encoded === '' || $sig === '') {
            return null;
        }

        $padded = strtr($encoded, '-_', '+/');
        $mod = strlen($padded) % 4;
        if ($mod > 0) {
            $padded .= str_repeat('=', 4 - $mod);
        }

        $raw = base64_decode($padded, true);
        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            return null;
        }

        $uid = (int) ($data['uid'] ?? 0);
        $exp = (int) ($data['exp'] ?? 0);
        if ($uid <= 0 || $exp < time()) {
            return null;
        }

        $user = (new UserModel())->find($uid);
        if (!$user) {
            return null;
        }

        $expected = hash_hmac('sha256', $encoded, $this->buildResetSecret((string) ($user['password'] ?? '')));
        if (!hash_equals($expected, $sig)) {
            return null;
        }

        return $user;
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
        $email    = trim((string) $this->request->getPost('email'));
        $phoneRaw = trim((string) $this->request->getPost('phone'));
        $phone    = preg_replace('/[^0-9]/', '', $phoneRaw);

        $errors = [];
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Masukkan alamat email terdaftar yang valid.';
        }
        if ($phone === '' || strlen($phone) < 10 || strlen($phone) > 15) {
            $errors['phone'] = 'Nomor telepon harus berisi 10 sampai 15 digit angka.';
        }

        if (!empty($errors)) {
            return redirect()->to('/auth/forgot-password')
                ->withInput()
                ->with('errors', $errors);
        }

        $model = new UserModel();
        try {
            $user = $model->where('email', $email)->first();
        } catch (Throwable $exception) {
            log_message('error', 'Forgot password lookup failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()->to('/auth/forgot-password')
                ->withInput()
                ->with('error', 'Permintaan pemulihan belum dapat diproses karena koneksi database belum tersedia.');
        }

        $storedPhone = preg_replace('/[^0-9]/', '', (string) ($user['phone'] ?? ''));
        if (!$user || $storedPhone === '' || !hash_equals($storedPhone, $phone)) {
            return redirect()->to('/auth/forgot-password')
                ->withInput()
                ->with('error', 'Email atau nomor telepon tidak cocok dengan akun terdaftar.');
        }

        $token = $this->generateResetToken($user);
        $this->recordAudit((int) $user['id'], 'Permintaan Reset Kata Sandi', "Verifikasi email dan nomor telepon berhasil untuk {$user['email']}.");

        return redirect()->to('/auth/reset-password?token=' . rawurlencode($token))
            ->with('success', 'Identitas terverifikasi. Silakan buat kata sandi baru dalam 15 menit.');
    }

    public function resetPassword()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }

        $token = trim((string) $this->request->getGet('token'));
        $user  = $this->verifyResetToken($token);

        if (!$user) {
            return redirect()->to('/auth/forgot-password')
                ->with('error', 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan ulangi verifikasi akun.');
        }

        return view('auth/reset_password', [
            'hide_sidebar'         => true,
            'suppress_flash_toast' => true,
            'title'                => 'Atur Ulang Kata Sandi - Orion Clinic',
            'token'                => $token,
            'accountEmail'         => $user['email'],
        ]);
    }

    public function processResetPassword()
    {
        $token           = trim((string) $this->request->getPost('token'));
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        $user = $this->verifyResetToken($token);
        if (!$user) {
            return redirect()->to('/auth/forgot-password')
                ->with('error', 'Tautan atur ulang kata sandi tidak valid atau sudah kedaluwarsa. Silakan ulangi verifikasi akun.');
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

        if (!empty($errors)) {
            return redirect()->to('/auth/reset-password?token=' . rawurlencode($token))
                ->with('errors', $errors);
        }

        $model = new UserModel();
        try {
            $updated = $model->skipValidation(true)->update((int) $user['id'], [
                'password' => $password,
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Reset password update failed: {message}', [
                'message' => $exception->getMessage(),
            ]);

            return redirect()->to('/auth/reset-password?token=' . rawurlencode($token))
                ->with('error', 'Kata sandi belum dapat disimpan karena koneksi database belum tersedia.');
        }

        if (!$updated) {
            return redirect()->to('/auth/reset-password?token=' . rawurlencode($token))
                ->with('error', 'Gagal memperbarui kata sandi. Silakan coba kembali.');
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
