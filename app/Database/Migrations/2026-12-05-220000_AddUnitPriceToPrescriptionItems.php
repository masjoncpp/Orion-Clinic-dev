<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUnitPriceToPrescriptionItems extends Migration
{
    public function up()
    {
        helper('icon');

        $itemsTable = $this->db->prefixTable('prescription_items');
        $hasCol = $this->db->query("SHOW COLUMNS FROM `{$itemsTable}` LIKE 'unit_price'")->getResultArray();
        if (empty($hasCol)) {
            $this->forge->addColumn('prescription_items', [
                'unit_price' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'quantity',
                ],
            ]);
        }

        // Backfill transaksi lama:
        // - Resep yang sudah punya pembayaran aktif/lunas memakai payments.amount / total qty per resep
        // - Resep yang belum dibayar memakai ORION_MEDICINE_UNIT_PRICE saat ini
        $prescriptions = $this->db->table('prescriptions')
            ->select('prescriptions.id, consultations.appointment_id')
            ->join('consultations', 'consultations.id = prescriptions.consultation_id', 'left')
            ->get()
            ->getResultArray();

        $defaultPrice = (float) ORION_MEDICINE_UNIT_PRICE;

        foreach ($prescriptions as $rx) {
            $rxId = (int) $rx['id'];
            $appointmentId = isset($rx['appointment_id']) ? (int) $rx['appointment_id'] : 0;

            $items = $this->db->table('prescription_items')
                ->select('id, quantity')
                ->where('prescription_id', $rxId)
                ->get()
                ->getResultArray();

            if (empty($items)) {
                continue;
            }

            $totalQty = 0;
            foreach ($items as $it) {
                $totalQty += max(0, (int) ($it['quantity'] ?? 0));
            }

            $unitPrice = $defaultPrice;
            if ($appointmentId > 0 && $totalQty > 0) {
                $payment = $this->db->table('payments')
                    ->select('amount')
                    ->where('appointment_id', $appointmentId)
                    ->where('type', 'prescription')
                    ->whereIn('status', ['paid', 'waiting_verification'])
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();

                if ($payment && (float) ($payment['amount'] ?? 0) > 0) {
                    $unitPrice = round(((float) $payment['amount']) / $totalQty, 2);
                }
            }

            $this->db->table('prescription_items')
                ->where('prescription_id', $rxId)
                ->where('unit_price IS NULL', null, false)
                ->update(['unit_price' => $unitPrice]);
        }

        // Pastikan tidak ada baris prescription_items lama yang tertinggal NULL
        $this->db->table('prescription_items')
            ->where('unit_price IS NULL', null, false)
            ->update(['unit_price' => $defaultPrice]);
    }

    public function down()
    {
        $itemsTable = $this->db->prefixTable('prescription_items');
        $hasCol = $this->db->query("SHOW COLUMNS FROM `{$itemsTable}` LIKE 'unit_price'")->getResultArray();
        if (! empty($hasCol)) {
            $this->forge->dropColumn('prescription_items', 'unit_price');
        }
    }
}
