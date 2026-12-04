<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<?php
$isPrescription = ($payment['type'] ?? 'consultation') === 'prescription';
$adminFee = $isPrescription ? 0 : ORION_ADMIN_FEE;
// Blocker #4: Membaca total langsung dari nilai tersimpan di database (payments.amount)
$total = (float) $payment['amount'];
$baseConsultFee = $isPrescription ? $total : max(0, $total - $adminFee);
$statusMeta = payment_status_meta($payment['status'] ?? 'pending');
?>
<div class="h-full bg-[#F5F1EC] overflow-y-auto fade-in flex flex-col">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] sticky top-0 z-10 flex items-center justify-between no-print">
        <div class="flex items-center">
            <a href="<?= base_url('patient/payments') ?>" aria-label="Kembali ke Riwayat Pembayaran"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#111111]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Bukti Pembayaran (Invoice)</h1>
        </div>
        <button type="button" onclick="downloadPDF()" class="min-h-[40px] text-xs sm:text-sm font-bold text-[#003E7E] flex items-center bg-[#EDF4FC] border border-[#BFDBFE] px-3.5 py-2 rounded-[12px] hover:bg-[#dbeafe] transition-colors">
            <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Unduh PDF
        </button>
    </header>

    <div class="p-4 sm:p-6 max-w-lg mx-auto pb-20 w-full print-container">
        <div id="invoice-doc" class="bg-[#FFFFFF] rounded-[24px] p-6 shadow-sm border border-[#E7E2DA]">

            <!-- Clinic Header -->
            <div class="flex justify-between items-center border-b border-[#E7E2DA] pb-4 mb-5">
                <div>
                    <h2 class="text-xl font-extrabold text-[#003E7E] tracking-tight">ORION CLINIC</h2>
                    <p class="text-xs text-[#5C5B57] mt-1">Jl. Imam Bonjol No.123 Semarang Barat,<br>Kota Semarang</p>
                    <p class="text-xs text-[#5C5B57]">Telp: (021) 555-0123</p>
                </div>
                <div class="w-14 h-14">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-full h-full object-contain">
                </div>
            </div>

            <!-- Invoice Meta -->
            <div class="flex justify-between items-start gap-4 mb-6">
                <div>
                    <h3 class="text-[11px] font-bold text-[#5C5B57] uppercase tracking-wider mb-1">Ditagihkan Kepada</h3>
                    <p class="text-sm font-bold text-[#111111]"><?= esc($patient['patient_name']) ?></p>
                    <p class="text-xs text-[#5C5B57] mt-0.5">Pasien Orion Clinic</p>
                </div>
                <div class="text-right">
                    <h3 class="text-[11px] font-bold text-[#5C5B57] uppercase tracking-wider mb-1">Nomor Invoice</h3>
                    <p class="font-mono-data text-sm font-bold text-[#111111]">INV-<?= str_pad((string) $payment['id'], 5, '0', STR_PAD_LEFT) ?></p>
                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_datetime_wib($payment['payment_date'] ?? $payment['created_at']) ?></p>
                </div>
            </div>

            <!-- Details -->
            <div class="mb-6">
                <h3 class="text-[11px] font-bold text-[#5C5B57] uppercase tracking-wider mb-3 border-b border-[#E7E2DA] pb-2">Rincian Transaksi</h3>

                <?php if ($isPrescription): ?>
                    <div class="py-2 text-sm border-b border-[#F5F1EC] mb-2">
                        <p class="font-bold text-[#111111]">Tebus Obat Resep</p>
                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($payment['doctor_name']) ?> (<?= esc($payment['specialization']) ?>)</p>
                    </div>
                    <?php if (!empty($prescriptionItems)): ?>
                        <div class="pl-3.5 mb-2 space-y-1.5 border-l-2 border-[#E7E2DA]">
                            <p class="text-xs font-bold text-[#4A4A48] mb-1">Daftar Obat:</p>
                            <?php foreach ($prescriptionItems as $item): ?>
                                <div class="flex justify-between text-xs gap-2">
                                    <span class="text-[#111111]"><?= esc($item['medicine_name']) ?> (<?= (int) $item['quantity'] ?> unit)</span>
                                    <span class="font-mono-data text-[#4A4A48]"><?= format_rupiah((int) $item['quantity'] * ORION_MEDICINE_UNIT_PRICE) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="flex justify-between items-center py-2 text-sm">
                        <div>
                            <p class="font-bold text-[#111111]">Konsultasi Dokter</p>
                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($payment['doctor_name']) ?> (<?= esc($payment['specialization']) ?>)</p>
                        </div>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($baseConsultFee) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 text-sm">
                        <span class="text-[#4A4A48]">Biaya Admin Klinik</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($adminFee) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Total -->
            <div class="border-t border-[#E7E2DA] pt-4 mb-6">
                <div class="flex justify-between items-center">
                    <span class="font-extrabold text-[#111111]">Total Pembayaran</span>
                    <span class="font-mono-data font-extrabold text-xl text-[#003E7E]"><?= format_rupiah($total) ?></span>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-4 text-center">
                <p class="text-xs text-[#5C5B57] mb-2">Status Pembayaran</p>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider <?= $statusMeta['class'] ?>">
                    <span class="w-2 h-2 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                    <?= esc($statusMeta['label']) ?>
                </span>
                <p class="text-xs text-[#5C5B57] mt-2.5">Metode: <strong class="text-[#111111]"><?= payment_method_label($payment['payment_method'] ?? '') ?></strong></p>
                <?php if (($payment['status'] ?? '') === 'waiting_verification'): ?>
                    <p class="text-xs text-amber-800 mt-2 font-medium">Konfirmasi pembayaran Anda sedang diperiksa oleh admin klinik. Status akan berubah menjadi <strong>Lunas</strong> setelah diverifikasi.</p>
                <?php endif; ?>
            </div>

            <div class="mt-7 text-center text-[11px] text-[#5C5B57]">
                <p>Terima kasih telah mempercayakan layanan kesehatan Anda di Orion Clinic.</p>
                <p>Dokumen ini merupakan bukti pembayaran yang sah.</p>
            </div>
        </div>
    </div>
</div>

<script>
function downloadPDF() {
    if (typeof html2pdf === 'undefined') {
        window.print();
        return;
    }
    const element = document.getElementById('invoice-doc');
    const opt = {
        margin: 0.5,
        filename: 'Invoice_OrionClinic_INV-<?= str_pad((string) $payment['id'], 5, '0', STR_PAD_LEFT) ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    html2pdf().set(opt).from(element).save();
}
</script>
<?= $this->endSection() ?>
