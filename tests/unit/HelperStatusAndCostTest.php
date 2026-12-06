<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class HelperStatusAndCostTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('icon');
    }

    public function testPaymentStatusMetaMatchesDesignLabelsAndSemanticColors(): void
    {
        $cases = [
            'paid' => [
                'label' => 'Lunas',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'waiting_verification' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'failed' => [
                'label' => 'Gagal',
                'class' => 'bg-red-50 text-[#B91C1C] border border-red-200',
                'dot'   => 'bg-[#DC2626]',
            ],
            'pending' => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'PAID' => [
                'label' => 'Lunas',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            null => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
        ];

        foreach ($cases as $status => $expected) {
            $actual = payment_status_meta(is_string($status) ? $status : null);
            $this->assertSame($expected, $actual, "Status pembayaran '{$status}' tidak sesuai DESIGN.md 2.4 & 6.3.");
        }
    }

    public function testPrescriptionStatusMetaMatchesDesignForPatientAndPharmacy(): void
    {
        $patientCases = [
            'issued' => [
                'label' => 'Belum Ditebus',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'redeemed' => [
                'label' => 'Menunggu Apotek',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'preparing' => [
                'label' => 'Sedang Disiapkan',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'ready' => [
                'label' => 'Siap Diambil',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'arsip' => [
                'label' => 'Arsip',
                'class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]',
                'dot'   => 'bg-[#8C8A84]',
            ],
        ];

        foreach ($patientCases as $status => $expected) {
            $this->assertSame(
                $expected,
                prescription_status_meta($status, false),
                "Status resep pasien '{$status}' tidak sesuai DESIGN.md 2.4 & 6.3."
            );
        }

        // Di sisi farmasi, redeemed memakai label Perlu Disiapkan dengan warna info yang sama
        $pharmacyRedeemed = prescription_status_meta('redeemed', true);
        $this->assertSame('Perlu Disiapkan', $pharmacyRedeemed['label']);
        $this->assertSame('bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', $pharmacyRedeemed['class']);
        $this->assertSame('bg-[#003E7E]', $pharmacyRedeemed['dot']);

        // Status lain di sisi farmasi tetap konsisten dengan kamus tunggal
        $this->assertSame('Sedang Disiapkan', prescription_status_meta('preparing', true)['label']);
        $this->assertSame('Siap Diambil', prescription_status_meta('ready', true)['label']);
        $this->assertSame('Selesai', prescription_status_meta('completed', true)['label']);
    }

    public function testAppointmentStatusMetaMatchesDesignLabelsAndSemanticColors(): void
    {
        $cases = [
            'unpaid' => [
                'label' => 'Belum Dibayar',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'class' => 'bg-amber-50 text-amber-800 border border-amber-200',
                'dot'   => 'bg-amber-600',
            ],
            'confirmed' => [
                'label' => 'Dikonfirmasi',
                'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                'dot'   => 'bg-[#003E7E]',
            ],
            'completed' => [
                'label' => 'Selesai',
                'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                'dot'   => 'bg-emerald-600',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'class' => 'bg-red-50 text-[#B91C1C] border border-red-200',
                'dot'   => 'bg-[#DC2626]',
            ],
            'arsip' => [
                'label' => 'Arsip',
                'class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]',
                'dot'   => 'bg-[#8C8A84]',
            ],
        ];

        foreach ($cases as $status => $expected) {
            $this->assertSame(
                $expected,
                appointment_status_meta($status),
                "Status janji temu '{$status}' tidak sesuai DESIGN.md 2.4 & 6.3."
            );
        }

        $badge = statusBadge('confirmed');
        $this->assertStringContainsString('Dikonfirmasi', $badge);
        $this->assertStringContainsString('bg-[#EDF4FC]', $badge);
    }

    public function testCalculatePrescriptionCostUsesUnitPriceSnapshotAndFallbackConstant(): void
    {
        $this->assertSame(15000, ORION_MEDICINE_UNIT_PRICE);
        $this->assertSame(0.0, calculate_prescription_cost([]));

        // Tanpa unit_price memakai konstanta ORION_MEDICINE_UNIT_PRICE
        $legacyItems = [
            ['quantity' => 2],
            ['quantity' => 1, 'unit_price' => null],
        ];
        $this->assertSame(45000.0, calculate_prescription_cost($legacyItems));

        // Dengan snapshot unit_price memakai harga tersimpan, bukan konstanta saat ini
        $snapshotItems = [
            ['quantity' => 2, 'unit_price' => 12000],
            ['quantity' => 3, 'unit_price' => '18500.00'],
        ];
        $this->assertSame(79500.0, calculate_prescription_cost($snapshotItems));

        // Campuran item bersnapshot, item tanpa snapshot, dan kuantitas negatif di-clamp ke 0
        $mixedItems = [
            ['quantity' => 2, 'unit_price' => 20000],
            ['quantity' => 1],
            ['quantity' => -5, 'unit_price' => 99000],
        ];
        $this->assertSame(55000.0, calculate_prescription_cost($mixedItems));
    }

    public function testOrionAdminFeeAppliedToConsultationAndPrescriptionTotals(): void
    {
        $this->assertSame(2500, ORION_ADMIN_FEE);

        $consultationFee   = 50000.0;
        $consultationTotal = $consultationFee + ORION_ADMIN_FEE;
        $this->assertSame(52500.0, $consultationTotal);
        $this->assertSame('Rp52.500', format_rupiah($consultationTotal));

        $prescriptionItems = [
            ['quantity' => 2, 'unit_price' => 15000],
            ['quantity' => 1, 'unit_price' => 20000],
        ];
        $medicineSubtotal  = calculate_prescription_cost($prescriptionItems);
        $prescriptionTotal = $medicineSubtotal + ORION_ADMIN_FEE;
        $this->assertSame(50000.0, $medicineSubtotal);
        $this->assertSame(52500.0, $prescriptionTotal);
        $this->assertSame('Rp2.500', format_rupiah(ORION_ADMIN_FEE));
    }
}
