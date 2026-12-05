<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$statusMap = [
    'paid'                 => ['label' => 'Lunas', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
    'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
    'failed'               => ['label' => 'Gagal', 'class' => 'bg-red-50 text-[#B91C1C] border border-red-200', 'dot' => 'bg-[#DC2626]'],
    'pending'              => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
];
?>
<div class="flex flex-col h-full bg-[#F5F1EC]">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('patient/profile') ?>" aria-label="Kembali ke Profil"
            class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Riwayat Pembayaran</h1>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto flex-1 overflow-y-auto pb-24 w-full">
        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($payments)): ?>
            <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#111111] font-bold text-sm">Belum ada riwayat pembayaran.</p>
                <p class="text-[#5C5B57] text-xs mt-1">Tagihan konsultasi maupun tebus obat akan tercatat di sini setelah Anda membuat janji temu.</p>
                <a href="<?= base_url('patient/consultation') ?>" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white font-bold text-sm transition-colors">
                    Cari Dokter
                </a>
            </div>
        <?php else: ?>
            <!-- Filter Status -->
            <div class="flex gap-2 overflow-x-auto pb-3 mb-3 scrollbar-hide" role="group" aria-label="Filter status pembayaran">
                <button type="button" data-status="all" aria-pressed="true"
                    class="pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white transition-colors">
                    Semua
                </button>
                <button type="button" data-status="pending" aria-pressed="false"
                    class="pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                    Menunggu
                </button>
                <button type="button" data-status="waiting_verification" aria-pressed="false"
                    class="pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                    Menunggu Verifikasi
                </button>
                <button type="button" data-status="paid" aria-pressed="false"
                    class="pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                    Lunas
                </button>
                <button type="button" data-status="failed" aria-pressed="false"
                    class="pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                    Gagal
                </button>
            </div>

            <div class="space-y-4" id="payments-list">
                <?php foreach ($payments as $p):
                    $st = strtolower((string) ($p['status'] ?? 'pending'));
                    $meta = $statusMap[$st] ?? $statusMap['pending'];
                    $isPrescription = ($p['type'] ?? 'consultation') === 'prescription';
                    $totalAmount = (float) $p['amount'];
                    $targetUrl = ($st === 'pending')
                        ? base_url('patient/payment?id=' . (int) $p['id'])
                        : base_url('patient/invoice?id=' . (int) $p['id']);
                ?>
                    <a href="<?= $targetUrl ?>" data-pay-status="<?= esc($st) ?>" class="payment-card block bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card card-hover">
                        <div class="flex flex-wrap justify-between items-start gap-2.5 mb-3">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-10 h-10 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] flex items-center justify-center flex-shrink-0">
                                    <?php if ($isPrescription): ?>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                    <?php else: ?>
                                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="font-bold text-[#111111] text-[15px]"><?= esc(tx_type_label($p['type'] ?? 'consultation')) ?></h2>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5">
                                        INV-<?= str_pad((string) $p['id'], 5, '0', STR_PAD_LEFT) ?> &bull; <?= format_datetime_wib($p['created_at']) ?>
                                    </p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full flex-shrink-0 whitespace-nowrap <?= $meta['class'] ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $meta['dot'] ?>" aria-hidden="true"></span>
                                <?= esc($meta['label']) ?>
                            </span>
                        </div>

                        <div class="flex justify-between items-end border-t border-[#E7E2DA] pt-3 gap-3">
                            <div class="min-w-0">
                                <p class="text-xs text-[#4A4A48] mb-0.5 truncate"><?= esc($p['doctor_name']) ?></p>
                                <p class="font-mono-data font-extrabold text-[#111111] text-base"><?= format_rupiah($totalAmount) ?></p>
                            </div>
                            <?php if ($st === 'pending'): ?>
                                <span class="inline-flex items-center min-h-[36px] text-xs font-bold text-white bg-[#003E7E] px-4 py-1.5 rounded-[12px] flex-shrink-0">Bayar</span>
                            <?php else: ?>
                                <span class="inline-flex items-center min-h-[36px] text-xs font-bold text-[#003E7E] bg-[#EDF4FC] px-4 py-1.5 rounded-[12px] flex-shrink-0">Lihat Invoice</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <div id="payments-empty-filter" class="hidden bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#111111] font-bold text-sm">Tidak ada transaksi dengan status ini.</p>
                <button type="button" onclick="resetPayFilter()" class="mt-3 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] text-xs font-bold hover:bg-[#dbeafe]">
                    Tampilkan Semua
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
function applyPayFilter(status) {
    var visible = 0;
    document.querySelectorAll('.payment-card').forEach(function(card) {
        var match = status === 'all' || card.getAttribute('data-pay-status') === status;
        card.classList.toggle('hidden', !match);
        if (match) visible++;
    });
    var empty = document.getElementById('payments-empty-filter');
    if (empty) empty.classList.toggle('hidden', visible > 0);
}

function resetPayFilter() {
    var allBtn = document.querySelector('.pay-filter-pill[data-status="all"]');
    if (allBtn) allBtn.click();
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.pay-filter-pill').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var st = this.getAttribute('data-status');
            document.querySelectorAll('.pay-filter-pill').forEach(function(p) {
                var active = p === btn;
                p.setAttribute('aria-pressed', active ? 'true' : 'false');
                p.className = active
                    ? 'pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white transition-colors'
                    : 'pay-filter-pill flex-shrink-0 min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors';
            });
            applyPayFilter(st);
        });
    });
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
