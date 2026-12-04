<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWaitingVerificationToPayments extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE `payments` MODIFY `status` ENUM('pending','waiting_verification','paid','failed') NOT NULL DEFAULT 'pending'");
    }

    public function down()
    {
        $this->db->query("UPDATE `payments` SET `status` = 'pending' WHERE `status` = 'waiting_verification'");
        $this->db->query("ALTER TABLE `payments` MODIFY `status` ENUM('pending','paid','failed') NOT NULL DEFAULT 'pending'");
    }
}
