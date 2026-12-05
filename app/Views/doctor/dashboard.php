<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$docName = session()->get('name') ?? 'Dokter';
$cleanName = preg_replace('/^Dr\.\s*/i', '', $docName);
$parts = preg_split('/\s+/', trim($cleanName));
$initials = mb_strtoupper(mb_substr($parts[0] ?? 'D', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
$totalPatients = (int) ($stats['total_patients'] ?? $stats['total_today'] ?? 0);
$unreadCount = (int) ($unread_count ?? 0);
$isOnline = (($doctor['status'] ?? '') === 'online');
?>
<div id="home-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative">
    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <header class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-14">
            <div class="max-w-5xl mx-auto flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center min-w-0">
                    <div class="w-12 h-12 bg-white/15 rounded-full flex items-center justify-center mr-3 border border-white/25 text-white font-extrabold text-base flex-shrink-0" aria-hidden="true">
                        <?= esc($initials) ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[#D9E7F6] text-xs sm:text-sm font-medium">Portal Dokter</p>
                        <h1 class="text-white font-extrabold text-lg sm:text-[22px] leading-tight truncate"><?= esc($docName) ?></h1>
                    </div>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3">
                    <!-- Live Online Status Toggle -->
                    <form id="dash-status-form" action="<?= base_url('doctor/profile/toggle-status') ?>" method="POST"
                        class="flex items-center gap-2.5 bg-white/10 border border-white/20 rounded-full px-3.5 py-1.5 min-h-[44px]">
                        <?= csrf_field() ?>
                        <span class="w-2 h-2 rounded-full <?= $isOnline ? 'bg-emerald-400' : 'bg-[#D9E7F6]' ?>" aria-hidden="true"></span>
                        <label for="dash-online-switch" class="inline-flex items-center gap-2.5 cursor-pointer text-xs font-bold text-white">
                            <span><?= $isOnline ? 'Online' : 'Offline' ?></span>
                            <span class="relative inline-flex items-center">
                                <input id="dash-online-switch" type="checkbox" role="switch" aria-checked="<?= $isOnline ? 'true' : 'false' ?>"
                                    aria-label="Ubah status ketersediaan praktik dokter"
                                    class="sr-only peer" <?= $isOnline ? 'checked' : '' ?>>
                                <span class="w-10 h-5 bg-[#8C8A84] rounded-full peer peer-focus-visible:ring-2 peer-focus-visible:ring-white peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></span>
                            </span>
                        </label>
                    </form>

                    <a href="<?= base_url('doctor/notifications') ?>" aria-label="Buka notifikasi<?= $unreadCount > 0 ? ' (' . $unreadCount . ' belum dibaca)' : '' ?>"
                        class="relative min-w-[44px] min-h-[44px] px-2.5 bg-white/10 rounded-full hover:bg-white/20 transition-colors flex items-center justify-center gap-1.5 flex-shrink-0 text-white">
                        <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <?php if ($unreadCount > 0): ?>
                            <span class="font-mono-data min-w-[20px] h-5 px-1.5 rounded-full bg-[#DC2626] text-white text-[11px] font-bold inline-flex items-center justify-center">
                                <?= $unreadCount > 99 ? '99+' : $unreadCount ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </header>

        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mt-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Clickable KPI Stats -->
            <div class="-mt-8 relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <a href="<?= base_url('doctor/patients') ?>" class="block bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-[#EDF4FC] rounded-[12px] flex items-center justify-center">
                            <?= icon('patient', 22) ?>
                        </div>
                    </div>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= $totalPatients ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Total Pasien</p>
                </a>

                <a href="<?= base_url('doctor/consultation#pending-heading') ?>" class="block bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-amber-50 text-amber-800 rounded-[12px] flex items-center justify-center">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= (int) ($stats['pending'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Menunggu Konfirmasi</p>
                </a>

                <a href="<?= base_url('doctor/consultation#today-heading') ?>" class="block bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-[#E8F7F6] text-[#0E6F69] rounded-[12px] flex items-center justify-center">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= (int) ($stats['waiting'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Dikonfirmasi</p>
                </a>

                <a href="<?= base_url('doctor/consultation#completed-heading') ?>" class="block bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-[12px] flex items-center justify-center">
                            <?= icon('success', 22) ?>
                        </div>
                    </div>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= (int) ($stats['completed'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Selesai</p>
                </a>
            </div>

            <!-- Active Queue -->
            <section class="mt-7" aria-labelledby="doc-upcoming-heading">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 id="doc-upcoming-heading" class="font-bold text-[#111111] text-base sm:text-lg">Antrean Konsultasi Dikonfirmasi</h2>
                    <a href="<?= base_url('doctor/consultation') ?>" class="inline-flex items-center min-h-[44px] px-2 -mr-2 text-xs sm:text-sm text-[#003E7E] font-bold hover:underline rounded-[12px]">Lihat Semua</a>
                </div>
                <div class="space-y-3.5">
                    <?php if (empty($upcoming)): ?>
                        <div class="bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                            <p class="text-[#111111] font-bold text-sm">Belum ada antrean konsultasi yang dikonfirmasi saat ini.</p>
                            <p class="text-[#5C5B57] text-xs mt-1">Periksa permintaan masuk atau pastikan jadwal praktik mingguan Anda sudah aktif.</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2.5">
                                <a href="<?= base_url('doctor/consultation') ?>" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white text-sm font-bold transition-colors">
                                    Buka Jadwal Konsultasi
                                </a>
                                <a href="<?= base_url('doctor/schedules') ?>" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#FFFFFF] border border-[#D3CEC6] hover:bg-[#EBE7E1] text-[#111111] text-sm font-semibold transition-colors">
                                    Atur Jadwal Praktik
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming as $apt): ?>
                            <article class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-hover">
                                <div class="flex items-start sm:items-center min-w-0">
                                    <div class="w-11 h-11 rounded-full bg-[#EDF4FC] text-[#003E7E] flex items-center justify-center mr-3.5 font-extrabold text-sm flex-shrink-0" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-bold text-[#111111] text-[15px]"><?= esc($apt['patient_name']) ?></h3>
                                            <?= statusBadge($apt['status'] ?? 'confirmed') ?>
                                        </div>
                                        <p class="text-xs text-[#4A4A48] mt-1 break-words">Keluhan: <?= esc($apt['reason']) ?></p>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-1">
                                            <?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?>
                                        </p>
                                    </div>
                                </div>
                                <a href="<?= base_url('doctor/chat?id=' . (int) $apt['id']) ?>"
                                    class="inline-flex items-center justify-center min-h-[44px] bg-[#003E7E] text-[#FFFFFF] text-sm px-5 py-2.5 rounded-[16px] font-bold hover:bg-[#002855] transition-colors flex-shrink-0">
                                    Masuk Chat
                                </a>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sw = document.getElementById('dash-online-switch');
    var form = document.getElementById('dash-status-form');
    if (sw && form) {
        sw.addEventListener('change', function() {
            var nextOnline = sw.checked;
            orionConfirm({
                title: nextOnline ? 'Aktifkan Status Online?' : 'Ubah Status ke Offline?',
                text: nextOnline
                    ? 'Pasien akan melihat Anda sebagai Online dan dapat membuat janji konsultasi.'
                    : 'Pasien tidak dapat membuat janji baru sementara status Anda Offline.',
                confirmText: nextOnline ? 'Ya, Aktifkan' : 'Ya, Offline',
                cancelText: 'Batal',
                danger: !nextOnline
            }, function() {
                form.submit();
            }, function() {
                sw.checked = !nextOnline;
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
