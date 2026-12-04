<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $notifRole = isset($role) ? $role : (session()->get('role') === 'doctor' ? 'doctor' : 'patient'); ?>
<div class="flex flex-col h-full bg-[#F5F1EC] fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between sticky top-0 z-10">
        <div class="flex items-center">
            <a href="<?= base_url($notifRole) ?>" aria-label="Kembali ke Beranda"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Notifikasi</h1>
        </div>
        <form action="<?= base_url($notifRole . '/notifications/read-all') ?>" method="POST">
            <?= csrf_field() ?>
            <button type="submit" class="min-h-[40px] px-3 py-1.5 rounded-[10px] text-xs font-bold text-[#003E7E] hover:bg-[#EDF4FC] transition-colors">
                Tandai Semua Dibaca
            </button>
        </form>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto flex-1 overflow-y-auto pb-24 w-full">
        <?php if (empty($notifications)): ?>
            <div class="bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#111111] font-bold text-sm">Belum ada notifikasi.</p>
                <p class="text-[#5C5B57] text-xs mt-1">Pemberitahuan mengenai jadwal dan resep akan tampil di sini.</p>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($notifications as $n): ?>
                    <article class="bg-[#FFFFFF] rounded-[20px] p-4 shadow-sm border <?= !empty($n['is_read']) ? 'border-[#E7E2DA] opacity-80' : 'border-[#BFDBFE] bg-[#EDF4FC]/40' ?> relative">
                        <?php if (empty($n['is_read'])): ?>
                            <span class="absolute top-4 right-4 w-2.5 h-2.5 bg-[#003E7E] rounded-full" aria-label="Belum dibaca"></span>
                        <?php endif; ?>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-[14px] bg-[#EDF4FC] text-[#003E7E] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 pr-4">
                                <h2 class="font-bold text-[#111111] text-sm mb-0.5"><?= esc($n['title']) ?></h2>
                                <p class="text-xs text-[#4A4A48] leading-relaxed mb-2"><?= esc($n['message']) ?></p>
                                <span class="font-mono-data text-[11px] text-[#5C5B57] font-medium">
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
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
