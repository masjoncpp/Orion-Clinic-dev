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

    public function testForgotPasswordFlowAndSingleUseToken(): void
    {
        $userModel  = new \App\Models\UserModel();
        $auditModel = new \App\Models\AuditLogModel();
        $email      = 'reset-uji-' . uniqid() . '@example.com';

        $userId = (int) $userModel->insert([
            'name'     => 'Pasien Reset Uji',
            'email'    => $email,
            'phone'    => '081355557777',
            'password' => 'sandiLama123',
            'role'     => 'patient',
        ]);

        try {
            // 1. Page renders
            $page = $this->get('/auth/forgot-password');
            $page->assertStatus(200);
            $page->assertSee('Pulihkan Kata Sandi');

            // 2. Mismatched phone is rejected
            $badPhone = $this->post('/auth/forgot-password', [
                'email' => $email,
                'phone' => '081300000000',
            ]);
            $badPhone->assertRedirectTo('/auth/forgot-password');
            $badPhone->assertSessionHas('error');

            // 3. Matching email + phone issues a reset token redirect
            $okLookup = $this->post('/auth/forgot-password', [
                'email' => $email,
                'phone' => '081355557777',
            ]);
            $okLookup->assertRedirect();
            $redirectUrl = (string) $okLookup->getRedirectUrl();
            $this->assertStringContainsString('/auth/reset-password?token=', $redirectUrl);

            parse_str((string) parse_url($redirectUrl, PHP_URL_QUERY), $query);
            $token = (string) ($query['token'] ?? '');
            $this->assertNotSame('', $token);

            // 4. Reset page accepts valid token
            $resetPage = $this->get('/auth/reset-password?token=' . rawurlencode($token));
            $resetPage->assertStatus(200);
            $resetPage->assertSee($email);

            // 5. Submitting new password updates hash and redirects to login
            $submitReset = $this->post('/auth/reset-password', [
                'token'            => $token,
                'password'         => 'sandiBaru987',
                'password_confirm' => 'sandiBaru987',
            ]);
            $submitReset->assertRedirectTo('/auth/login');
            $submitReset->assertSessionHas('success');

            $updatedUser = $userModel->find($userId);
            $this->assertTrue(password_verify('sandiBaru987', (string) $updatedUser['password']));
            $this->assertFalse(password_verify('sandiLama123', (string) $updatedUser['password']));

            // 6. Reusing the same token fails because password hash changed (single-use)
            $reuse = $this->get('/auth/reset-password?token=' . rawurlencode($token));
            $reuse->assertRedirectTo('/auth/forgot-password');
            $reuse->assertSessionHas('error');

            // 7. Login succeeds with the new password
            $loginNew = $this->post('/auth/login', [
                'email'    => $email,
                'password' => 'sandiBaru987',
            ]);
            $loginNew->assertRedirectTo('/patient');
        } finally {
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
