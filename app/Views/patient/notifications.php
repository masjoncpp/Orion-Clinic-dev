<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$notifRole = isset($role) ? $role : (session()->get('role') === 'doctor' ? 'doctor' : 'patient');
$unreadTotal = 0;
foreach (($notifications ?? []) as $notifItem) {
    if (empty($notifItem['is_read'])) {
        $unreadTotal++;
    }
}
?>
<div class="flex flex-col h-full bg-[#F5F1EC]">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between gap-2 sticky top-0 z-10">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url($notifRole) ?>" aria-label="Kembali ke Beranda"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111] truncate">Notifikasi</h1>
        </div>
        <form action="<?= base_url($notifRole . '/notifications/read-all') ?>" method="POST" id="read-all-form">
            <?= csrf_field() ?>
            <button id="read-all-btn" type="submit" <?= $unreadTotal === 0 ? 'disabled' : '' ?>
                class="min-h-[44px] px-3.5 py-2 rounded-[12px] text-xs font-bold transition-colors <?= $unreadTotal === 0 ? 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]' : 'text-[#003E7E] bg-[#EDF4FC] border border-[#BFDBFE] hover:bg-[#dbeafe]' ?>">
                Tandai Semua Dibaca
            </button>
        </form>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto flex-1 overflow-y-auto pb-24 w-full">
        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (empty($notifications)): ?>
            <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#111111] font-bold text-sm">Belum ada notifikasi.</p>
                <p class="text-[#5C5B57] text-xs mt-1 leading-relaxed">
                    <?= $notifRole === 'doctor'
                        ? 'Pemberitahuan mengenai permintaan konsultasi dan jadwal pasien akan tampil di sini.'
                        : 'Pemberitahuan mengenai jadwal konsultasi, verifikasi pembayaran, dan resep akan tampil di sini.' ?>
                </p>
                <a href="<?= base_url($notifRole) ?>" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white font-bold text-sm transition-colors">
                    Kembali ke <?= $notifRole === 'doctor' ? 'Dashboard' : 'Beranda' ?>
                </a>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($notifications as $n):
                    $isRead = !empty($n['is_read']);
                ?>
                    <article class="rounded-[24px] p-4 sm:p-5 orion-card border <?= $isRead ? 'bg-[#FFFFFF] border-[#E7E2DA]' : 'bg-[#EDF4FC]/45 border-[#BFDBFE]' ?>">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                                    <h2 class="font-bold text-[#111111] text-sm"><?= esc($n['title']) ?></h2>
                                    <?php if (!$isRead): ?>
                                        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-0.5 rounded-full bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#003E7E]" aria-hidden="true"></span>
                                            Belum Dibaca
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-xs text-[#4A4A48] leading-relaxed mb-2 break-words"><?= esc($n['message']) ?></p>
                                <span class="font-mono-data text-xs text-[#5C5B57] font-medium">
                                    <?= format_datetime_wib($n['created_at'] ?? null) ?>
                                </span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
document.getElementById('read-all-form')?.addEventListener('submit', function() {
    var btn = document.getElementById('read-all-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Memproses...';
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
