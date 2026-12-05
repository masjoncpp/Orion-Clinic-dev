<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$isPrescription = ($payment['type'] ?? 'consultation') === 'prescription';
$adminFee = $isPrescription ? 0 : ORION_ADMIN_FEE;
$total = (float) $payment['amount'];
$baseConsultFee = $isPrescription ? $total : max(0, $total - $adminFee);
$payStatus = strtolower((string) ($payment['status'] ?? 'pending'));
$statusMeta = payment_status_meta($payStatus);
$verificationNote = trim((string) ($payment['verification_note'] ?? ''));
$invoiceNo = 'INV-' . str_pad((string) $payment['id'], 5, '0', STR_PAD_LEFT);
?>
<div class="h-full bg-[#F5F1EC] overflow-y-auto flex flex-col">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] sticky top-0 z-10 flex items-center justify-between gap-2 no-print">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url('patient/payments') ?>" aria-label="Kembali ke Riwayat Pembayaran"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#111111]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111] truncate">Invoice Pembayaran</h1>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0">
            <button type="button" onclick="window.print()"
                class="min-h-[44px] text-xs sm:text-sm font-bold text-[#111111] inline-flex items-center bg-[#FFFFFF] border border-[#D3CEC6] px-3.5 py-2 rounded-[12px] hover:bg-[#EBE7E1] transition-colors">
                <svg class="w-4 h-4 sm:mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span class="hidden sm:inline">Cetak Laporan</span>
            </button>
            <button id="download-pdf-btn" type="button" onclick="downloadPDF()"
                class="min-h-[44px] text-xs sm:text-sm font-bold text-[#003E7E] inline-flex items-center bg-[#EDF4FC] border border-[#BFDBFE] px-3.5 py-2 rounded-[12px] hover:bg-[#dbeafe] transition-colors">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Unduh PDF
            </button>
        </div>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto pb-24 w-full print-container">
        <div id="invoice-doc" class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-7 orion-card">

            <!-- Clinic Masthead -->
            <div class="flex justify-between items-center gap-4 border-b border-[#E7E2DA] pb-4 mb-5">
                <div class="min-w-0">
                    <h2 class="text-xl font-extrabold text-[#003E7E] tracking-tight">ORION CLINIC</h2>
                    <p class="text-xs text-[#5C5B57] mt-1">Jl. Imam Bonjol No.123 Semarang Barat, Kota Semarang</p>
                    <p class="text-xs text-[#5C5B57]">Email: admin@orionclinic.id &bull; Senin–Jumat, 08:00–17:00 WIB</p>
                </div>
                <div class="w-14 flex-shrink-0">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="56" height="46" class="w-14 h-auto object-contain">
                </div>
            </div>

            <!-- Invoice Meta -->
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-6">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-[#5C5B57] mb-1">Ditagihkan Kepada</p>
                    <p class="text-sm font-bold text-[#111111]"><?= esc($patient['patient_name']) ?></p>
                    <p class="text-xs text-[#5C5B57] mt-0.5">Pasien Orion Clinic</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs font-semibold text-[#5C5B57] mb-1">Nomor Invoice</p>
                    <p class="font-mono-data text-sm font-bold text-[#111111]"><?= esc($invoiceNo) ?></p>
                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_datetime_wib($payment['payment_date'] ?? $payment['created_at']) ?></p>
                </div>
            </div>

            <!-- Details -->
            <div class="mb-6">
                <h3 class="text-sm font-bold text-[#111111] mb-3 border-b border-[#E7E2DA] pb-2">Rincian Transaksi</h3>

                <?php if ($isPrescription): ?>
                    <div class="py-2 text-sm border-b border-[#F5F1EC] mb-2">
                        <p class="font-bold text-[#111111]">Tebus Obat</p>
                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($payment['doctor_name']) ?> (<?= esc($payment['specialization']) ?>)</p>
                    </div>
                    <?php if (!empty($prescriptionItems)): ?>
                        <div class="pl-3.5 mb-2 space-y-1.5 border-l-2 border-[#E7E2DA]">
                            <p class="text-xs font-bold text-[#4A4A48] mb-1">Daftar Obat:</p>
                            <?php foreach ($prescriptionItems as $item):
                                $unitPrice = isset($item['unit_price']) && is_numeric($item['unit_price'])
                                    ? (float) $item['unit_price']
                                    : (float) ORION_MEDICINE_UNIT_PRICE;
                                $lineSubtotal = (int) $item['quantity'] * $unitPrice;
                            ?>
                                <div class="flex justify-between text-xs gap-2">
                                    <span class="text-[#111111]"><?= esc($item['medicine_name']) ?> (<?= (int) $item['quantity'] ?> unit)</span>
                                    <span class="font-mono-data text-[#4A4A48] flex-shrink-0"><?= format_rupiah($lineSubtotal) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="flex justify-between items-center py-2 text-sm gap-3">
                        <div>
                            <p class="font-bold text-[#111111]">Konsultasi</p>
                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($payment['doctor_name']) ?> (<?= esc($payment['specialization']) ?>)</p>
                        </div>
                        <span class="font-mono-data font-semibold text-[#111111] flex-shrink-0"><?= format_rupiah($baseConsultFee) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-2 text-sm gap-3">
                        <span class="text-[#4A4A48]">Biaya Admin Klinik</span>
                        <span class="font-mono-data font-semibold text-[#111111] flex-shrink-0"><?= format_rupiah($adminFee) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Total -->
            <div class="border-t border-[#E7E2DA] pt-4 mb-6">
                <div class="flex justify-between items-center gap-3">
                    <span class="font-extrabold text-[#111111]">Total Pembayaran</span>
                    <span class="font-mono-data font-extrabold text-xl text-[#003E7E]"><?= format_rupiah($total) ?></span>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-4 text-center">
                <p class="text-xs text-[#5C5B57] mb-2">Status Pembayaran</p>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold <?= $statusMeta['class'] ?>">
                    <span class="w-2 h-2 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                    <?= esc($statusMeta['label']) ?>
                </span>
                <p class="text-xs text-[#5C5B57] mt-2.5">Metode: <strong class="text-[#111111]"><?= payment_method_label($payment['payment_method'] ?? '') ?></strong></p>
                <?php if ($payStatus === 'waiting_verification'): ?>
                    <p class="text-xs text-[#003E7E] mt-2 font-medium leading-relaxed">Konfirmasi pembayaran Anda sedang diperiksa oleh admin klinik. Status akan berubah menjadi <strong>Lunas</strong> setelah diverifikasi.</p>
                <?php elseif ($payStatus === 'paid' && $verificationNote !== ''): ?>
                    <div class="mt-3 p-3.5 bg-emerald-50 border border-emerald-200 rounded-[12px] text-left">
                        <p class="text-xs font-bold text-emerald-800">Catatan verifikasi</p>
                        <p class="text-xs text-[#111111] mt-1 leading-relaxed break-words"><?= nl2br(esc($verificationNote)) ?></p>
                    </div>
                <?php elseif ($payStatus === 'failed'): ?>
                    <?php if ($verificationNote !== ''): ?>
                        <div class="mt-3 p-3.5 bg-red-50 border border-red-200 rounded-[12px] text-left">
                            <p class="text-xs font-bold text-[#B91C1C]">Alasan penolakan</p>
                            <p class="text-xs text-[#111111] mt-1 leading-relaxed break-words"><?= nl2br(esc($verificationNote)) ?></p>
                        </div>
                    <?php endif; ?>
                    <p class="text-xs text-[#B91C1C] mt-2.5 font-medium leading-relaxed">
                        <?= $isPrescription
                            ? 'Pembayaran resep tidak disetujui oleh admin klinik. Silakan ajukan penebusan ulang melalui menu Resep &amp; Obat.'
                            : 'Pembayaran konsultasi tidak disetujui oleh admin klinik. Silakan buat janji temu baru melalui menu Konsultasi.' ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="mt-7 text-center text-xs text-[#5C5B57] space-y-1">
                <p>Terima kasih telah menggunakan layanan Orion Clinic.</p>
                <p>Dokumen ini merupakan bukti transaksi resmi sistem Orion Clinic.</p>
            </div>
        </div>
    </div>
</div>

<script>
function runHtml2Pdf() {
    var element = document.getElementById('invoice-doc');
    var opt = {
        margin: 0.5,
        filename: 'Invoice_OrionClinic_<?= esc($invoiceNo) ?>.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };
    window.html2pdf().set(opt).from(element).save();
}

function downloadPDF() {
    if (typeof window.html2pdf !== 'undefined') {
        runHtml2Pdf();
        return;
    }
    var btn = document.getElementById('download-pdf-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Menyiapkan PDF...';
    }
    var script = document.createElement('script');
    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js';
    script.onload = function() {
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Unduh PDF';
        }
        runHtml2Pdf();
    };
    script.onerror = function() {
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Unduh PDF';
        }
        window.print();
    };
    document.body.appendChild(script);
}
</script>
<?= $this->endSection() ?>
