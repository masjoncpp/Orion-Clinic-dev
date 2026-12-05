<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVerificationNoteToPayments extends Migration
{
    public function up()
    {
        $paymentsTable = $this->db->prefixTable('payments');

        // Pastikan kolom status pada tabel ber-prefix maupun non-prefix memuat waiting_verification
        $this->db->query("ALTER TABLE `{$paymentsTable}` MODIFY `status` ENUM('pending','waiting_verification','paid','failed') NOT NULL DEFAULT 'pending'");

        $hasCol = $this->db->query("SHOW COLUMNS FROM `{$paymentsTable}` LIKE 'verification_note'")->getResultArray();
        if (empty($hasCol)) {
            $this->forge->addColumn('payments', [
                'verification_note' => [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'bukti_transfer',
                ],
            ]);
        }
    }

    public function down()
    {
        $paymentsTable = $this->db->prefixTable('payments');
        $hasCol = $this->db->query("SHOW COLUMNS FROM `{$paymentsTable}` LIKE 'verification_note'")->getResultArray();
        if (! empty($hasCol)) {
            $this->forge->dropColumn('payments', 'verification_note');
        }
    }
}
