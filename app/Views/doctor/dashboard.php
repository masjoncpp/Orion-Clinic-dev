<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$docName = session()->get('name') ?? 'Dokter';
$cleanName = preg_replace('/^Dr\.\s*/i', '', $docName);
$parts = preg_split('/\s+/', trim($cleanName));
$initials = mb_strtoupper(mb_substr($parts[0] ?? 'D', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
$totalPatients = (int) ($stats['total_patients'] ?? $stats['total_today'] ?? 0);
?>
<div id="home-screen" class="flex active flex-col h-full w-full bg-[#F5F1EC] flex-1 relative fade-in">
    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <div class="bg-[#003E7E] relative overflow-hidden px-4 sm:px-6 pt-7 pb-16 rounded-b-[28px]">
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.16] rounded-full blur-3xl"></div>
                <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.12) 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto flex items-center justify-between gap-3">
                <div class="flex items-center min-w-0">
                    <div class="w-12 h-12 bg-white/15 rounded-full flex items-center justify-center mr-3 border-2 border-white/25 text-white font-extrabold text-base flex-shrink-0">
                        <?= esc($initials) ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[#D9E7F6] text-xs sm:text-sm font-medium">Selamat Bertugas</p>
                        <h1 class="text-white font-extrabold text-base sm:text-xl truncate"><?= esc($docName) ?></h1>
                    </div>
                </div>
                <a href="<?= base_url('doctor/notifications') ?>" aria-label="Buka notifikasi<?= !empty($unread_count) ? ' (' . (int) $unread_count . ' belum dibaca)' : '' ?>"
                    class="relative w-11 h-11 bg-white/10 rounded-full hover:bg-white/20 transition-colors flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <?php if (!empty($unread_count)): ?>
                        <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-400 rounded-full border-2 border-[#003E7E]"></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <!-- Quick Stats (Finding #9: Total Pasien dihitung akurat termasuk janji Dikonfirmasi) -->
            <div class="-mt-9 relative z-10 grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-[#EDF4FC] rounded-[12px] flex items-center justify-center">
                            <?= icon('patient', 22) ?>
                        </div>
                        <span class="bg-[#EDF4FC] text-[#003E7E] text-[11px] px-2.5 py-0.5 rounded-full font-bold">Terdaftar</span>
                    </div>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]"><?= $totalPatients ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Total Pasien</p>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-[#003E7E]" aria-hidden="true"></div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-amber-50 text-amber-800 rounded-[12px] flex items-center justify-center">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]"><?= (int) ($stats['pending'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Permintaan Baru</p>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500" aria-hidden="true"></div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-[#E8F7F6] text-[#0E6F69] rounded-[12px] flex items-center justify-center">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]"><?= (int) ($stats['waiting'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Dalam Antrean</p>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-[#1BA098]" aria-hidden="true"></div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm relative overflow-hidden">
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-[12px] flex items-center justify-center">
                            <?= icon('success', 22) ?>
                        </div>
                    </div>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]"><?= (int) ($stats['completed'] ?? 0) ?></p>
                    <p class="text-xs sm:text-sm text-[#4A4A48] font-semibold mt-1">Selesai</p>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-600" aria-hidden="true"></div>
                </div>
            </div>

            <!-- Active Queue -->
            <section class="mt-7" aria-labelledby="doc-upcoming-heading">
                <div class="flex items-center justify-between mb-3.5">
                    <h2 id="doc-upcoming-heading" class="font-extrabold text-[#111111] text-base sm:text-lg">Antrean Konsultasi Dikonfirmasi</h2>
                    <a href="<?= base_url('doctor/consultation') ?>" class="text-xs sm:text-sm text-[#003E7E] font-bold hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-3.5">
                    <?php if (empty($upcoming)): ?>
                        <div class="bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                            <p class="text-[#5C5B57] text-sm">Belum ada antrean konsultasi yang dikonfirmasi saat ini.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($upcoming as $apt): ?>
                            <article class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-hover">
                                <div class="flex items-start sm:items-center min-w-0">
                                    <div class="w-11 h-11 rounded-[14px] bg-[#EDF4FC] text-[#003E7E] flex items-center justify-center mr-3.5 font-extrabold text-sm flex-shrink-0">
                                        <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-bold text-[#111111] text-sm sm:text-base"><?= esc($apt['patient_name']) ?></h3>
                                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]">Dikonfirmasi</span>
                                        </div>
                                        <p class="text-xs text-[#4A4A48] mt-1">Keluhan: <?= esc($apt['reason']) ?></p>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-1">
                                            <?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?>
                                        </p>
                                    </div>
                                </div>
                                <a href="<?= base_url('doctor/chat?id=' . (int) $apt['id']) ?>"
                                    class="inline-flex items-center justify-center min-h-[44px] bg-[#003E7E] text-[#FFFFFF] text-sm px-5 py-2.5 rounded-[14px] font-bold hover:bg-[#002855] transition-colors flex-shrink-0">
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
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
