<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="prescription-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Resep &amp; Obat</h1>
                <p class="text-xs text-[#5C5B57] hidden sm:block">Tebus resep digital langsung ke antrean farmasi klinik</p>
            </div>
        </header>

        <div class="p-4 sm:p-6 max-w-2xl mx-auto">

            <?php if (empty($prescriptions)): ?>
                <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                    <div class="w-14 h-14 bg-[#F5F1EC] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <p class="text-[#111111] font-bold text-sm">Belum ada resep obat.</p>
                    <p class="text-[#5C5B57] text-xs mt-1">Resep digital akan muncul di sini setelah dokter menerbitkannya.</p>
                </div>
            <?php else: ?>
                <div class="space-y-5">
                    <?php foreach ($prescriptions as $p):
                        $isAwaitingVerify = ($p['status'] ?? 'issued') === 'issued' && ($p['payment_status'] ?? '') === 'waiting_verification';
                        $meta = $isAwaitingVerify
                            ? ['label' => 'Menunggu Verifikasi', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200']
                            : prescription_status_meta($p['status'] ?? 'issued', false);
                        $steps = ['issued' => 1, 'redeemed' => 2, 'preparing' => 3, 'ready' => 4, 'completed' => 5];
                        $currentStep = $steps[$p['status'] ?? 'issued'] ?? 1;
                    ?>
                        <article class="bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] shadow-sm overflow-hidden">
                            <!-- Card Header -->
                            <div class="p-5 border-b border-[#E7E2DA]">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="text-xs font-bold px-3 py-1 rounded-full <?= $meta['class'] ?>">
                                        <?= esc($meta['label']) ?>
                                    </span>
                                    <span class="font-mono-data text-xs text-[#5C5B57]"><?= format_tanggal_id($p['created_at']) ?></span>
                                </div>
                                <h2 class="font-extrabold text-[#111111] text-base">Resep dari <?= esc($p['doctor_name']) ?></h2>
                                <p class="text-xs text-[#4A4A48] mt-1">Diagnosis: <span class="font-semibold text-[#111111]"><?= esc($p['diagnosis'] ?: 'Konsultasi Umum') ?></span></p>

                                <!-- Stepper status alur farmasi (Finding #8 clarity) -->
                                <div class="mt-4 grid grid-cols-4 gap-1.5 text-[11px]" aria-label="Tahapan penebusan obat">
                                    <?php
                                        $stepLabels = [
                                            1 => 'Diterbitkan',
                                            2 => 'Antrean Farmasi',
                                            3 => 'Disiapkan',
                                            4 => 'Siap / Selesai',
                                        ];
                                        foreach ($stepLabels as $num => $lbl):
                                            $reached = $currentStep >= $num;
                                    ?>
                                        <div class="text-center">
                                            <div class="h-1.5 rounded-full mb-1 <?= $reached ? 'bg-[#003E7E]' : 'bg-[#EBE7E1]' ?>"></div>
                                            <span class="<?= $reached ? 'font-bold text-[#003E7E]' : 'text-[#5C5B57]' ?>"><?= $lbl ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Medicine List -->
                            <div class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($p['items'] as $item): ?>
                                    <div class="p-4 flex items-center gap-3">
                                        <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[14px] flex items-center justify-center flex-shrink-0">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-bold text-[#111111] text-sm"><?= esc($item['medicine_name']) ?> <span class="font-medium text-[#4A4A48]"><?= esc($item['dosage']) ?></span></h3>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($item['frequency']) ?> &bull; <?= esc($item['duration']) ?></p>
                                        </div>
                                        <span class="font-mono-data text-xs font-bold text-[#111111] bg-[#F5F1EC] px-2.5 py-1 rounded-[10px] border border-[#E7E2DA] flex-shrink-0">
                                            <?= (int) $item['quantity'] ?> unit
                                        </span>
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
                                       class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[14px] text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors">
                                        Menunggu Verifikasi Admin &rarr;
                                    </a>
                                <?php elseif ($p['status'] === 'issued'): ?>
                                    <form action="<?= base_url('patient/checkout_prescription') ?>" method="POST" class="sm:w-auto w-full">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="w-full sm:w-auto min-h-[44px] px-6 py-2.5 btn-primary rounded-[14px] font-bold text-sm">
                                            Tebus Obat
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-[12px] text-xs font-bold <?= $meta['class'] ?>">
                                        <?= esc($meta['label']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
