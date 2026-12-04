<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="history-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Riwayat Kesehatan</h1>
        </header>

        <!-- Filter Tabs -->
        <div class="bg-[#FFFFFF] px-4 sm:px-6 border-b border-[#D3CEC6]">
            <div class="max-w-2xl mx-auto flex space-x-5 overflow-x-auto scrollbar-hide" role="tablist" aria-label="Filter status riwayat">
                <button type="button" role="tab" aria-selected="true" data-filter="all" class="history-tab min-h-[44px] py-3 text-sm font-bold text-[#003E7E] border-b-2 border-[#003E7E] whitespace-nowrap">Semua</button>
                <button type="button" role="tab" aria-selected="false" data-filter="active" class="history-tab min-h-[44px] py-3 text-sm font-semibold text-[#5C5B57] hover:text-[#111111] border-b-2 border-transparent transition-colors whitespace-nowrap">Berlangsung</button>
                <button type="button" role="tab" aria-selected="false" data-filter="completed" class="history-tab min-h-[44px] py-3 text-sm font-semibold text-[#5C5B57] hover:text-[#111111] border-b-2 border-transparent transition-colors whitespace-nowrap">Selesai</button>
                <a href="<?= base_url('patient/prescription') ?>" class="min-h-[44px] py-3 text-sm font-semibold text-[#5C5B57] hover:text-[#003E7E] border-b-2 border-transparent transition-colors whitespace-nowrap inline-flex items-center">
                    Resep Obat
                    <svg class="w-3.5 h-3.5 ml-1" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>

        <div class="p-4 sm:p-6 max-w-2xl mx-auto">
            <div class="relative" id="history-timeline">
                <div class="absolute left-4 top-2 bottom-2 w-0.5 bg-[#D3CEC6]" aria-hidden="true"></div>

                <?php if (empty($history)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6] ml-10">
                        <p class="text-[#5C5B57] text-sm">Belum ada riwayat kesehatan.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($history as $h):
                        $isAwaitingVerify = ($h['status'] ?? '') === 'unpaid' && ($h['payment_status'] ?? '') === 'waiting_verification';
                        $meta = $isAwaitingVerify
                            ? payment_status_meta('waiting_verification')
                            : appointment_status_meta($h['status'] ?? '');
                        $filterGroup = match ($h['status'] ?? '') {
                            'completed' => 'completed',
                            'cancelled' => 'cancelled',
                            default     => 'active',
                        };
                        if ($isAwaitingVerify && !empty($h['payment_id'])) {
                            $targetLink = base_url('patient/invoice?id=' . (int) $h['payment_id']);
                        } elseif (($h['status'] ?? '') === 'unpaid' && !empty($h['payment_id'])) {
                            $targetLink = base_url('patient/payment?id=' . (int) $h['payment_id']);
                        } else {
                            $targetLink = base_url('patient/historyDetail?id=' . (int) $h['id']);
                        }
                        $hasVitals = !empty($h['blood_pressure']) || !empty($h['weight']) || !empty($h['height']);
                    ?>
                        <div class="history-item relative pl-11 pb-5" data-group="<?= $filterGroup ?>">
                            <span class="absolute left-2.5 top-5 w-3.5 h-3.5 <?= $meta['dot'] ?> rounded-full border-2 border-[#F5F1EC] shadow-sm" aria-hidden="true"></span>
                            <a href="<?= $targetLink ?>" class="block bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm card-hover">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $meta['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $meta['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc($meta['label']) ?>
                                    </span>
                                    <span class="font-mono-data text-xs text-[#5C5B57]">
                                        <?= format_tanggal_id($h['appointment_date']) ?> &bull; <?= format_waktu_wib($h['time_slot']) ?>
                                    </span>
                                </div>
                                <h2 class="font-bold text-[#111111] text-sm sm:text-base"><?= esc($h['doctor_name']) ?></h2>
                                <p class="text-xs text-[#4A4A48] mt-1 leading-relaxed"><?= esc($h['reason']) ?></p>
                                <?php if (!empty($h['diagnosis'])): ?>
                                    <p class="text-xs text-[#003E7E] font-semibold mt-2 bg-[#EDF4FC] border border-[#BFDBFE] px-3 py-1.5 rounded-[10px] inline-block">
                                        Diagnosis: <?= esc($h['diagnosis']) ?>
                                    </p>
                                <?php endif; ?>
                                <?php if ($hasVitals || !empty($h['medical_summary'])): ?>
                                    <div class="mt-2.5 p-3 bg-[#F9F8F6] rounded-[12px] border border-[#E7E2DA] space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px] font-mono-data text-[#111111]">
                                            <span class="font-sans font-bold uppercase tracking-wider text-[#0E6F69]">Rekam Medis:</span>
                                            <?php if (!empty($h['blood_pressure'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-md">TD <?= esc($h['blood_pressure']) ?> mmHg</span>
                                            <?php endif; ?>
                                            <?php if (!empty($h['weight'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-md">BB <?= esc($h['weight']) ?> kg</span>
                                            <?php endif; ?>
                                            <?php if (!empty($h['height'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-md">TB <?= esc($h['height']) ?> cm</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if (!empty($h['medical_summary'])): ?>
                                            <p class="text-xs text-[#4A4A48] leading-relaxed"><?= esc($h['medical_summary']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-3 pt-2.5 border-t border-[#E7E2DA] flex justify-end">
                                    <?php if ($isAwaitingVerify): ?>
                                        <span class="text-xs text-amber-800 font-bold">Lihat Status Verifikasi &rarr;</span>
                                    <?php elseif (($h['status'] ?? '') === 'unpaid' && !empty($h['payment_id'])): ?>
                                        <span class="text-xs text-amber-800 font-bold">Bayar Sekarang &rarr;</span>
                                    <?php else: ?>
                                        <span class="text-xs text-[#003E7E] font-bold">Lihat Detail Rekam Medis &rarr;</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                    <div id="history-empty-filter" class="hidden bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6] ml-11">
                        <p class="text-sm text-[#5C5B57]">Tidak ada riwayat pada kategori ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.history-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.history-tab').forEach(t => {
            t.setAttribute('aria-selected', 'false');
            t.className = 'history-tab min-h-[44px] py-3 text-sm font-semibold text-[#5C5B57] hover:text-[#111111] border-b-2 border-transparent transition-colors whitespace-nowrap';
        });
        this.setAttribute('aria-selected', 'true');
        this.className = 'history-tab min-h-[44px] py-3 text-sm font-bold text-[#003E7E] border-b-2 border-[#003E7E] whitespace-nowrap';

        let visible = 0;
        document.querySelectorAll('.history-item').forEach(item => {
            const match = (filter === 'all') || (item.getAttribute('data-group') === filter);
            item.classList.toggle('hidden', !match);
            if (match) visible++;
        });
        const emptyEl = document.getElementById('history-empty-filter');
        if (emptyEl) emptyEl.classList.toggle('hidden', visible > 0);
    });
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
