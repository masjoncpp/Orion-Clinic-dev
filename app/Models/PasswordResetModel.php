<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table            = 'password_resets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'selector',
        'token_hash',
        'expires_at',
        'used_at',
        'revoked_at',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Terbitkan token reset baru berentropi 256-bit (selector 16 hex + validator 48 hex).
     * Seluruh token aktif sebelumnya untuk pengguna yang sama langsung dicabut.
     */
    public function issueToken(int $userId, int $ttlSeconds = 900): string
    {
        $now = date('Y-m-d H:i:s');

        $this->where('user_id', $userId)
            ->where('used_at', null)
            ->where('revoked_at', null)
            ->set(['revoked_at' => $now])
            ->update();

        $selector  = bin2hex(random_bytes(8));
        $validator = bin2hex(random_bytes(24));

        $this->insert([
            'user_id'    => $userId,
            'selector'   => $selector,
            'token_hash' => hash('sha256', $validator),
            'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'used_at'    => null,
            'revoked_at' => null,
            'created_at' => $now,
        ]);

        return $selector . $validator;
    }

    /**
     * Verifikasi token mentah secara constant-time serta pastikan belum dipakai,
     * belum dicabut, dan belum kedaluwarsa.
     */
    public function verifyRawToken(string $rawToken): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $rawToken)) {
            return null;
        }

        $selector  = substr($rawToken, 0, 16);
        $validator = substr($rawToken, 16);

        $row = $this->where('selector', $selector)->first();
        if (! $row) {
            return null;
        }

        $expectedHash = (string) ($row['token_hash'] ?? '');
        $actualHash   = hash('sha256', $validator);
        if ($expectedHash === '' || ! hash_equals($expectedHash, $actualHash)) {
            return null;
        }

        if (! empty($row['used_at']) || ! empty($row['revoked_at'])) {
            return null;
        }

        $expiresAt = strtotime((string) ($row['expires_at'] ?? ''));
        if ($expiresAt === false || $expiresAt < time()) {
            return null;
        }

        return $row;
    }

    /**
     * Tandai token telah dipakai dan cabut token aktif lain bila masih ada.
     */
    public function consumeToken(int $resetId, int $userId): void
    {
        $now = date('Y-m-d H:i:s');

        $this->update($resetId, ['used_at' => $now]);

        $this->where('user_id', $userId)
            ->where('id !=', $resetId)
            ->where('used_at', null)
            ->where('revoked_at', null)
            ->set(['revoked_at' => $now])
            ->update();
    }
}
