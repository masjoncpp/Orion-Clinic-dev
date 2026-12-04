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

        $name            = trim((string) $this->request->getPost('name'));
        $email           = trim((string) $this->request->getPost('email'));
        $phoneRaw        = trim((string) $this->request->getPost('phone'));
        $phone           = preg_replace('/[^0-9]/', '', $phoneRaw);
        $password        = (string) $this->request->getPost('password');
        $passwordConfirm = (string) $this->request->getPost('password_confirm');

        // Finding #3 & #4: Validasi minimal 8 karakter & konfirmasi kata sandi
        $extraErrors = [];
        if (mb_strlen($password) < 8) {
            $extraErrors['password'] = 'Kata sandi minimal 8 karakter.';
        }
        if ($passwordConfirm === '') {
            $extraErrors['password_confirm'] = 'Konfirmasi kata sandi wajib diisi.';
        } elseif ($password !== $passwordConfirm) {
            $extraErrors['password_confirm'] = 'Konfirmasi kata sandi tidak cocok dengan kata sandi.';
        }

        if (!empty($extraErrors)) {
            return redirect()->back()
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

            return redirect()->back()
                ->withInput()
                ->with('error', 'Pendaftaran belum dapat diproses karena koneksi database belum tersedia.');
        }

        if (! $saved) {
            return redirect()->back()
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
            return redirect()->back()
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

            return redirect()->back()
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

        return redirect()->back()
            ->withInput()
            ->with('error', 'Email atau kata sandi yang Anda masukkan salah.');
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
