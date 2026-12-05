<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$rxBadgeMap = [
    'issued'    => ['label' => 'Belum Ditebus', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
    'redeemed'  => ['label' => 'Menunggu Apotek', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
    'preparing' => ['label' => 'Sedang Disiapkan', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
    'ready'     => ['label' => 'Siap Diambil', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
    'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
];
?>
<div id="prescription-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Resep &amp; Obat</h1>
                <p class="text-xs text-[#5C5B57] hidden sm:block">Tebus resep digital langsung ke antrean farmasi klinik</p>
            </div>
        </header>

        <div class="p-4 sm:p-6 max-w-2xl mx-auto">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($prescriptions)): ?>
                <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                    <div class="w-14 h-14 bg-[#F5F1EC] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <p class="text-[#111111] font-bold text-sm">Belum ada resep obat.</p>
                    <p class="text-[#5C5B57] text-xs mt-1">Resep digital akan muncul di sini setelah dokter menerbitkannya pada sesi konsultasi.</p>
                    <a href="<?= base_url('patient/consultation') ?>" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white font-bold text-sm transition-colors">
                        Cari Dokter
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-5">
                    <?php foreach ($prescriptions as $p):
                        $rawStatus = strtolower((string) ($p['status'] ?? 'issued'));
                        $isAwaitingVerify = $rawStatus === 'issued' && ($p['payment_status'] ?? '') === 'waiting_verification';
                        $meta = $isAwaitingVerify
                            ? ['label' => 'Menunggu Verifikasi', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]']
                            : ($rxBadgeMap[$rawStatus] ?? ['label' => ucfirst($rawStatus), 'class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]', 'dot' => 'bg-[#8C8A84]']);
                        $steps = ['issued' => 1, 'redeemed' => 2, 'preparing' => 3, 'ready' => 4, 'completed' => 4];
                        $currentStep = $steps[$rawStatus] ?? 1;
                    ?>
                        <article class="bg-[#FFFFFF] rounded-[24px] orion-card overflow-hidden">
                            <div class="p-5 border-b border-[#E7E2DA]">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full <?= $meta['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $meta['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc($meta['label']) ?>
                                    </span>
                                    <span class="font-mono-data text-xs text-[#5C5B57]">
                                        RX-<?= str_pad((string) $p['id'], 4, '0', STR_PAD_LEFT) ?> &bull; <?= format_tanggal_id($p['created_at']) ?>
                                    </span>
                                </div>
                                <h2 class="font-bold text-[#111111] text-base">Resep dari <?= esc($p['doctor_name']) ?></h2>
                                <p class="text-xs text-[#4A4A48] mt-1">Diagnosis: <span class="font-semibold text-[#111111]"><?= esc($p['diagnosis'] ?: 'Konsultasi Umum') ?></span></p>

                                <ol class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs" aria-label="Tahapan penebusan obat">
                                    <?php
                                        $stepLabels = [
                                            1 => 'Belum Ditebus',
                                            2 => 'Menunggu Apotek',
                                            3 => 'Sedang Disiapkan',
                                            4 => $rawStatus === 'completed' ? 'Selesai' : 'Siap Diambil',
                                        ];
                                        foreach ($stepLabels as $num => $lbl):
                                            $reached = $currentStep >= $num;
                                    ?>
                                        <li class="text-left sm:text-center">
                                            <div class="h-1.5 rounded-full mb-1 <?= $reached ? 'bg-[#003E7E]' : 'bg-[#EBE7E1]' ?>" aria-hidden="true"></div>
                                            <span class="<?= $reached ? 'font-bold text-[#003E7E]' : 'text-[#5C5B57]' ?>"><?= esc($lbl) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ol>
                            </div>

                            <!-- Medicine List -->
                            <div class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($p['items'] as $item):
                                    $unitPrice = isset($item['unit_price']) && is_numeric($item['unit_price'])
                                        ? (float) $item['unit_price']
                                        : (float) ORION_MEDICINE_UNIT_PRICE;
                                    $itemSubtotal = max(0, (int) $item['quantity']) * $unitPrice;
                                ?>
                                    <div class="p-4 flex items-center gap-3">
                                        <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[12px] flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-bold text-[#111111] text-sm"><?= esc($item['medicine_name']) ?> <span class="font-medium text-[#4A4A48]"><?= esc($item['dosage']) ?></span></h3>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($item['frequency']) ?> &bull; <?= esc($item['duration']) ?></p>
                                        </div>
                                        <div class="text-right flex-shrink-0">
                                            <span class="font-mono-data text-xs font-bold text-[#111111] bg-[#F5F1EC] px-2.5 py-1 rounded-[12px] border border-[#E7E2DA] inline-block">
                                                <?= (int) $item['quantity'] ?> unit
                                            </span>
                                            <p class="font-mono-data text-xs text-[#5C5B57] mt-1"><?= format_rupiah($itemSubtotal) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!empty($p['notes'])): ?>
                                <div class="px-5 py-3.5 bg-[#F9F8F6] border-t border-[#E7E2DA]">
                                    <p class="text-xs text-[#4A4A48] leading-relaxed"><strong class="text-[#111111]">Catatan Dokter:</strong> <?= esc($p['notes']) ?></p>
                                </div>
                            <?php endif; ?>

                            <!-- Footer Action -->
                            <div class="p-4 sm:p-5 bg-[#F9F8F6] border-t border-[#E7E2DA] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-[#5C5B57]">Total Biaya Obat (Tanpa Biaya Admin)</p>
                                    <p class="font-mono-data font-extrabold text-[#003E7E] text-base"><?= format_rupiah($p['total_cost']) ?></p>
                                </div>

                                <?php if ($isAwaitingVerify && !empty($p['payment_id'])): ?>
                                    <a href="<?= base_url('patient/invoice?id=' . (int) $p['payment_id']) ?>"
                                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] text-xs font-bold bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#dbeafe] transition-colors">
                                        Lihat Status Verifikasi
                                    </a>
                                <?php elseif ($rawStatus === 'issued'): ?>
                                    <form action="<?= base_url('patient/checkout_prescription') ?>" method="POST" class="sm:w-auto w-full rx-redeem-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 py-2.5 btn-primary rounded-[16px] font-bold text-sm">
                                            Tebus Obat
                                        </button>
                                    </form>
                                <?php elseif (!empty($p['payment_id'])): ?>
                                    <a href="<?= base_url('patient/invoice?id=' . (int) $p['payment_id']) ?>"
                                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[12px] text-xs font-bold bg-[#FFFFFF] text-[#003E7E] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                                        Lihat Invoice
                                    </a>
                                <?php else: ?>
                                    <p class="text-xs font-semibold text-[#5C5B57]">Status saat ini: <strong class="text-[#111111]"><?= esc($meta['label']) ?></strong></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.rx-redeem-form').forEach(function(form) {
        form.addEventListener('submit', function() {
            var btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memproses...';
            }
        });
    });
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
