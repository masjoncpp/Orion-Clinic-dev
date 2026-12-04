<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex flex-col h-full bg-[#F5F1EC] fade-in">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('patient/profile') ?>" aria-label="Kembali ke Profil"
            class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Riwayat Pembayaran</h1>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto flex-1 overflow-y-auto pb-24 w-full">
        <?php if (empty($payments)): ?>
            <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#5C5B57] font-medium text-sm">Belum ada riwayat pembayaran.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($payments as $p):
                    // Status pembayaran seragam (Lunas / Menunggu Verifikasi / Menunggu Pembayaran / Gagal)
                    $meta = payment_status_meta($p['status'] ?? 'pending');
                    $isPrescription = ($p['type'] ?? 'consultation') === 'prescription';
                    // Blocker #4: Membaca langsung total tersimpan pada payments.amount
                    $totalAmount = (float) $p['amount'];
                    $targetUrl = ($p['status'] === 'pending')
                        ? base_url('patient/payment?id=' . (int) $p['id'])
                        : base_url('patient/invoice?id=' . (int) $p['id']);
                ?>
                    <a href="<?= $targetUrl ?>" class="block bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 shadow-sm border border-[#E7E2DA] card-hover">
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
                                    <h2 class="font-bold text-[#111111] text-sm"><?= $isPrescription ? 'Tebus Obat Resep' : 'Konsultasi Dokter' ?></h2>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_datetime_wib($p['created_at']) ?></p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-full flex-shrink-0 whitespace-nowrap <?= $meta['class'] ?>">
                                <span class="w-1.5 h-1.5 rounded-full <?= $meta['dot'] ?>" aria-hidden="true"></span>
                                <?= esc($meta['label']) ?>
                            </span>
                        </div>

                        <div class="flex justify-between items-end border-t border-[#E7E2DA] pt-3">
                            <div>
                                <p class="text-xs text-[#4A4A48] mb-0.5"><?= esc($p['doctor_name']) ?></p>
                                <p class="font-mono-data font-extrabold text-[#111111] text-base"><?= format_rupiah($totalAmount) ?></p>
                            </div>
                            <?php if ($p['status'] === 'pending'): ?>
                                <span class="inline-flex items-center min-h-[36px] text-xs font-bold text-white bg-[#003E7E] px-4 py-1.5 rounded-[10px]">Bayar Sekarang</span>
                            <?php else: ?>
                                <span class="inline-flex items-center min-h-[36px] text-xs font-bold text-[#003E7E] bg-[#EDF4FC] px-4 py-1.5 rounded-[10px]">Lihat Invoice</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
