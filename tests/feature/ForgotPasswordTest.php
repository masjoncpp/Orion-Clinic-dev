<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class ForgotPasswordTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = false;

    public function testForgotPasswordReturnsIdenticalResponseWithoutTokenLeak(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $auditModel = new \App\Models\AuditLogModel();

        $registeredEmail   = 'reset-reg-' . uniqid() . '@example.com';
        $unregisteredEmail = 'reset-unknown-' . uniqid() . '@example.com';

        $userId = (int) $userModel->insert([
            'name'     => 'Pasien Reset Seragam',
            'email'    => $registeredEmail,
            'phone'    => '081355557701',
            'password' => 'sandiLama123',
            'role'     => 'patient',
        ]);

        try {
            // Form lupa kata sandi tidak lagi bergantung pada nomor telepon
            $page = $this->get('/auth/forgot-password');
            $page->assertStatus(200);
            $page->assertSee('Pulihkan Kata Sandi');
            $this->assertStringNotContainsString('name="phone"', $page->getBody());

            // 1. Permintaan untuk email tidak terdaftar
            $resUnknown = $this->post('/auth/forgot-password', [
                'email' => $unregisteredEmail,
            ]);
            $resUnknown->assertRedirectTo('/auth/forgot-password');
            $unknownRedirect = (string) $resUnknown->getRedirectUrl();
            $unknownSuccess  = (string) session()->getFlashdata('success');
            $this->assertNotSame('', $unknownSuccess);
            $this->assertStringNotContainsString('token', strtolower($unknownRedirect));

            // 2. Permintaan untuk email terdaftar (walau nomor telepon ikut dikirim, tetap diabaikan)
            $resRegistered = $this->post('/auth/forgot-password', [
                'email' => $registeredEmail,
                'phone' => '081355557701',
            ]);
            $resRegistered->assertRedirectTo('/auth/forgot-password');
            $regRedirect = (string) $resRegistered->getRedirectUrl();
            $regSuccess  = (string) session()->getFlashdata('success');

            // Respons identik untuk email terdaftar vs tidak terdaftar, tanpa token di redirect/body/flash
            $this->assertSame($resUnknown->response()->getStatusCode(), $resRegistered->response()->getStatusCode());
            $this->assertSame($unknownRedirect, $regRedirect);
            $this->assertSame($unknownSuccess, $regSuccess);
            $this->assertStringNotContainsString('token', strtolower($regRedirect));
            $this->assertStringNotContainsString('reset-password', $regRedirect);
            $this->assertStringNotContainsString('token', strtolower($regSuccess));
            $this->assertStringNotContainsString('token=', strtolower((string) $resRegistered->response()->getBody()));

            // Baris token tersimpan ter-hash di database (SHA-256 = 64 hex)
            $storedRow = $resetModel->where('user_id', $userId)->orderBy('id', 'DESC')->first();
            $this->assertNotNull($storedRow);
            $this->assertMatchesRegularExpression('/^[a-f0-9]{16}$/', (string) $storedRow['selector']);
            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', (string) $storedRow['token_hash']);
            $this->assertNull($storedRow['used_at']);
            $this->assertNull($storedRow['revoked_at']);

            // Audit log tidak pernah mengandung token atau tautan reset
            $audit = $auditModel->where('user_id', $userId)->orderBy('id', 'DESC')->first();
            $this->assertNotNull($audit);
            $this->assertStringNotContainsString('token=', (string) $audit['details']);
            $this->assertStringNotContainsString((string) $storedRow['selector'], (string) $audit['details']);
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $auditModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testExpiredOldTamperedAndUsedTokensAreRejectedAndNewPasswordWorks(): void
    {
        $userModel  = new \App\Models\UserModel();
        $resetModel = new \App\Models\PasswordResetModel();
        $auditModel = new \App\Models\AuditLogModel();

        $email  = 'reset-cases-' . uniqid() . '@example.com';
        $userId = (int) $userModel->insert([
            'name'     => 'Pasien Reset Kasus',
            'email'    => $email,
            'phone'    => '081355557702',
            'password' => 'sandiLama123',
            'role'     => 'patient',
        ]);

        try {
            // 1. Token kedaluwarsa ditolak pada GET dan POST
            $expiredToken = $resetModel->issueToken($userId, -60);
            $resExpGet    = $this->get('/auth/reset-password?token=' . rawurlencode($expiredToken));
            $resExpGet->assertRedirectTo('/auth/forgot-password');
            $resExpGet->assertSessionHas('error');

            $resExpPost = $this->post('/auth/reset-password', [
                'token'            => $expiredToken,
                'password'         => 'sandiGagal123',
                'password_confirm' => 'sandiGagal123',
            ]);
            $resExpPost->assertRedirectTo('/auth/forgot-password');
            $resExpPost->assertSessionHas('error');

            // 2. Token lama ditolak setelah permintaan reset baru menerbitkan token baru
            $oldToken    = $resetModel->issueToken($userId, 900);
            $oldSelector = substr($oldToken, 0, 16);

            // Panggil endpoint HTTP nyata untuk menerbitkan token baru dan mencabut token lama
            $reissueRes = $this->post('/auth/forgot-password', ['email' => $email]);
            $reissueRes->assertRedirectTo('/auth/forgot-password');

            $oldRow = $resetModel->where('selector', $oldSelector)->first();
            $this->assertNotNull($oldRow);
            $this->assertNotNull($oldRow['revoked_at']);

            $resOldGet = $this->get('/auth/reset-password?token=' . rawurlencode($oldToken));
            $resOldGet->assertRedirectTo('/auth/forgot-password');
            $resOldGet->assertSessionHas('error');

            $resOldPost = $this->post('/auth/reset-password', [
                'token'            => $oldToken,
                'password'         => 'sandiGagal123',
                'password_confirm' => 'sandiGagal123',
            ]);
            $resOldPost->assertRedirectTo('/auth/forgot-password');
            $resOldPost->assertSessionHas('error');

            // 3. Terbitkan token aktif untuk uji modifikasi, reset sukses, dan pemakaian ulang
            $activeToken = $resetModel->issueToken($userId, 900);

            // Token diubah pada bagian validator (karakter terakhir) ditolak
            $lastChar        = substr($activeToken, -1);
            $tamperedVal     = substr($activeToken, 0, -1) . ($lastChar === 'a' ? 'b' : 'a');
            $resTamperValGet = $this->get('/auth/reset-password?token=' . rawurlencode($tamperedVal));
            $resTamperValGet->assertRedirectTo('/auth/forgot-password');
            $resTamperValGet->assertSessionHas('error');

            $resTamperValPost = $this->post('/auth/reset-password', [
                'token'            => $tamperedVal,
                'password'         => 'sandiGagal123',
                'password_confirm' => 'sandiGagal123',
            ]);
            $resTamperValPost->assertRedirectTo('/auth/forgot-password');
            $resTamperValPost->assertSessionHas('error');

            // Token diubah pada bagian selector (karakter pertama) ditolak pada GET dan POST
            $firstChar       = substr($activeToken, 0, 1);
            $tamperedSel     = ($firstChar === 'a' ? 'b' : 'a') . substr($activeToken, 1);
            $resTamperSelGet = $this->get('/auth/reset-password?token=' . rawurlencode($tamperedSel));
            $resTamperSelGet->assertRedirectTo('/auth/forgot-password');
            $resTamperSelGet->assertSessionHas('error');

            $resTamperSelPost = $this->post('/auth/reset-password', [
                'token'            => $tamperedSel,
                'password'         => 'sandiGagal123',
                'password_confirm' => 'sandiGagal123',
            ]);
            $resTamperSelPost->assertRedirectTo('/auth/forgot-password');
            $resTamperSelPost->assertSessionHas('error');

            // 4. Token aktif valid diterima pada GET dan berhasil mengganti kata sandi pada POST
            $resetPage = $this->get('/auth/reset-password?token=' . rawurlencode($activeToken));
            $resetPage->assertStatus(200);
            $resetPage->assertSee('Buat Kata Sandi Baru');

            $submitReset = $this->post('/auth/reset-password', [
                'token'            => $activeToken,
                'password'         => 'sandiBaru987',
                'password_confirm' => 'sandiBaru987',
            ]);
            $submitReset->assertRedirectTo('/auth/login');
            $submitReset->assertSessionHas('success');

            $updatedUser = $userModel->find($userId);
            $this->assertTrue(password_verify('sandiBaru987', (string) $updatedUser['password']));
            $this->assertFalse(password_verify('sandiLama123', (string) $updatedUser['password']));

            // 5. Token yang sudah dipakai ditolak pada GET dan POST
            $activeRow = $resetModel->where('selector', substr($activeToken, 0, 16))->first();
            $this->assertNotNull($activeRow['used_at']);

            $resUsedGet = $this->get('/auth/reset-password?token=' . rawurlencode($activeToken));
            $resUsedGet->assertRedirectTo('/auth/forgot-password');
            $resUsedGet->assertSessionHas('error');

            $resUsedPost = $this->post('/auth/reset-password', [
                'token'            => $activeToken,
                'password'         => 'sandiLain987',
                'password_confirm' => 'sandiLain987',
            ]);
            $resUsedPost->assertRedirectTo('/auth/forgot-password');
            $resUsedPost->assertSessionHas('error');

            // 6. Login dengan kata sandi lama ditolak, login dengan kata sandi baru berhasil
            $loginOld = $this->post('/auth/login', [
                'email'    => $email,
                'password' => 'sandiLama123',
            ]);
            $loginOld->assertRedirectTo('/auth/login');
            $loginOld->assertSessionHas('error');

            $loginNew = $this->post('/auth/login', [
                'email'    => $email,
                'password' => 'sandiBaru987',
            ]);
            $loginNew->assertRedirectTo('/patient');
        } finally {
            $resetModel->where('user_id', $userId)->delete();
            $auditModel->where('user_id', $userId)->delete();
            $userModel->delete($userId);
        }
    }

    public function testWebRegisterStillRejectsMismatchedPasswordConfirm(): void
    {
        $res = $this->post('/auth/register', [
            'name'             => 'Uji Konfirmasi Gagal',
            'email'            => 'mismatch-' . uniqid() . '@example.com',
            'phone'            => '081355558888',
            'password'         => 'rahasia123',
            'password_confirm' => 'berbeda123',
        ]);

        $res->assertRedirectTo('/auth/register');
        $res->assertSessionHas('errors');
    }
}
