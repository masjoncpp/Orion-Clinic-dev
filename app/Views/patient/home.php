<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$hour = (int) date('H');
$greeting = ($hour >= 5 && $hour < 11) ? 'Selamat Pagi' : (($hour >= 11 && $hour < 15) ? 'Selamat Siang' : (($hour >= 15 && $hour < 18) ? 'Selamat Sore' : 'Selamat Malam'));
$latestRecord = $latest_record ?? null;
$patientName = (string) (session()->get('name') ?? 'Pengguna');
$patientInitial = mb_strtoupper(mb_substr(trim($patientName), 0, 2));
$unreadCount = (int) ($unread_count ?? 0);
?>
<div id="home-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Hero Header -->
        <header class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-14 md:px-8 md:pt-8 md:pb-16">
            <div class="max-w-5xl mx-auto">
                <div class="flex items-center justify-between gap-3 mb-5">
                    <div class="flex items-center min-w-0">
                        <div class="w-11 h-11 md:w-12 md:h-12 rounded-full mr-3 bg-white/15 border border-white/25 text-white font-extrabold text-sm md:text-base flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= esc($patientInitial ?: 'PS') ?>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[#D9E7F6] text-xs md:text-sm font-medium"><?= $greeting ?></p>
                            <h1 class="text-white font-extrabold text-lg md:text-[22px] leading-tight truncate"><?= esc($patientName) ?></h1>
                        </div>
                    </div>
                    <a href="<?= base_url('patient/notifications') ?>" aria-label="Buka notifikasi<?= $unreadCount > 0 ? ' (' . $unreadCount . ' belum dibaca)' : '' ?>"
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

                <!-- Search -->
                <form action="<?= base_url('patient/consultation') ?>" method="GET" role="search" class="relative">
                    <label for="home-doctor-search" class="sr-only">Cari nama dokter atau spesialisasi</label>
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="home-doctor-search" type="search" name="q" placeholder="Cari dokter atau spesialisasi (Umum, Anak, Jantung)..."
                        class="w-full min-h-[52px] pl-12 pr-24 py-3 bg-[#FFFFFF] rounded-[16px] text-[#111111] placeholder:text-[#5C5B57] text-sm">
                    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 min-h-[44px] bg-[#003E7E] hover:bg-[#002855] text-white text-xs font-bold px-4 py-2 rounded-[12px] transition-colors">
                        Cari
                    </button>
                </form>
            </div>
        </header>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 md:px-8">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mt-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="-mt-7 mb-6 relative z-10">
                <div class="bg-[#FFFFFF] rounded-[24px] orion-card p-3.5 sm:p-5">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 sm:gap-3">
                        <a href="<?= base_url('patient/consultation') ?>"
                            class="flex flex-col items-center justify-center min-h-[88px] p-3 rounded-[16px] hover:bg-[#EDF4FC] transition-colors group">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[12px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('appointments', 28, 'w-7 h-7') ?>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#111111] text-center leading-tight">Konsultasi</span>
                        </a>

                        <a href="<?= base_url('patient/prescription') ?>"
                            class="flex flex-col items-center justify-center min-h-[88px] p-3 rounded-[16px] hover:bg-[#E8F7F6] transition-colors group">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[12px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('prescription', 28, 'w-7 h-7') ?>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#111111] text-center leading-tight">Resep &amp; Obat</span>
                        </a>

                        <a href="<?= base_url('patient/payments') ?>"
                            class="flex flex-col items-center justify-center min-h-[88px] p-3 rounded-[16px] hover:bg-[#EDF4FC] transition-colors group">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[12px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('receipt', 28, 'w-7 h-7') ?>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#111111] text-center leading-tight">Pembayaran</span>
                        </a>

                        <a href="<?= base_url('patient/history') ?>"
                            class="flex flex-col items-center justify-center min-h-[88px] p-3 rounded-[16px] hover:bg-[#F5F1EC] transition-colors group">
                            <div class="w-11 h-11 sm:w-12 sm:h-12 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[12px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('medical_records', 28, 'w-7 h-7') ?>
                            </div>
                            <span class="text-xs sm:text-sm font-bold text-[#111111] text-center leading-tight">Riwayat</span>
                        </a>
                    </div>
                </div>
            </div>

            <?php if (!empty($pending_payments) || !empty($unredeemed_prescriptions)): ?>
                <!-- Action Needed Cards -->
                <section class="mb-7" aria-labelledby="action-needed-heading">
                    <div class="flex items-center justify-between mb-3">
                        <h2 id="action-needed-heading" class="font-bold text-[#111111] text-base md:text-lg">Menunggu Tindakan Anda</h2>
                        <span class="font-mono-data text-xs font-bold px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                            <?= count($pending_payments ?? []) + count($unredeemed_prescriptions ?? []) ?> tugas
                        </span>
                    </div>

                    <div class="space-y-3">
                        <?php foreach (($pending_payments ?? []) as $pay):
                            $payStatus = strtolower((string) ($pay['status'] ?? 'pending'));
                            $payMeta = payment_status_meta($payStatus);
                            $isPendingPay = $payStatus === 'pending';
                            $payCtaHref = $isPendingPay
                                ? base_url('patient/payment?id=' . (int) $pay['id'])
                                : base_url('patient/invoice?id=' . (int) $pay['id']);
                            $payCtaLabel = $isPendingPay ? 'Bayar Sekarang' : 'Lihat Status';
                        ?>
                            <article class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card border border-[#E7E2DA]">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-0.5 rounded-full <?= $payMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $payMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc($payMeta['label']) ?>
                                            </span>
                                            <span class="text-xs font-semibold text-[#5C5B57]"><?= esc(tx_type_label($pay['type'] ?? 'consultation')) ?></span>
                                        </div>
                                        <h3 class="font-bold text-[#111111] text-sm sm:text-base truncate">
                                            Pembayaran <?= esc(tx_type_label($pay['type'] ?? 'consultation')) ?> &bull; <?= esc($pay['doctor_name'] ?? 'Dokter') ?>
                                        </h3>
                                        <p class="text-xs text-[#5C5B57] mt-1">
                                            Jadwal <?= format_tanggal_id($pay['appointment_date'] ?? null) ?>, <span class="font-mono-data"><?= format_waktu_wib($pay['time_slot'] ?? null) ?></span>
                                        </p>
                                    </div>
                                    <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-[#E7E2DA] flex-shrink-0">
                                        <p class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($pay['amount'] ?? 0) ?></p>
                                        <a href="<?= $payCtaHref ?>"
                                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-[12px] text-xs font-bold transition-colors <?= $isPendingPay ? 'bg-[#003E7E] text-white hover:bg-[#002855]' : 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#dbeafe]' ?>">
                                            <?= esc($payCtaLabel) ?>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>

                        <?php foreach (($unredeemed_prescriptions ?? []) as $rx):
                            $rxMeta = prescription_status_meta('issued', false);
                            $rxCode = 'RX-' . str_pad((string) $rx['id'], 4, '0', STR_PAD_LEFT);
                        ?>
                            <article class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card border border-[#E7E2DA]">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-0.5 rounded-full <?= $rxMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $rxMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc($rxMeta['label']) ?>
                                            </span>
                                            <span class="font-mono-data text-xs font-semibold text-[#5C5B57]"><?= esc($rxCode) ?></span>
                                        </div>
                                        <h3 class="font-bold text-[#111111] text-sm sm:text-base truncate">
                                            Resep dari <?= esc($rx['doctor_name'] ?? 'Dokter') ?>
                                        </h3>
                                        <p class="text-xs text-[#5C5B57] mt-1">
                                            <span class="font-mono-data font-semibold text-[#111111]"><?= (int) ($rx['item_count'] ?? 0) ?></span> jenis obat &bull; <?= esc($rx['diagnosis'] ?: 'Konsultasi Umum') ?>
                                        </p>
                                    </div>
                                    <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-2 sm:pt-0 border-t sm:border-t-0 border-[#E7E2DA] flex-shrink-0">
                                        <p class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($rx['total_cost'] ?? 0) ?></p>
                                        <a href="<?= base_url('patient/prescription') ?>"
                                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-[12px] text-xs font-bold bg-[#003E7E] text-white hover:bg-[#002855] transition-colors">
                                            Tebus Obat
                                        </a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Upcoming Appointments -->
            <section class="mb-7" aria-labelledby="upcoming-heading">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="upcoming-heading" class="font-bold text-[#111111] text-base md:text-lg">Jadwal Konsultasi Aktif</h2>
                    <a href="<?= base_url('patient/history') ?>" class="inline-flex items-center min-h-[44px] px-2 -mr-2 text-xs sm:text-sm text-[#003E7E] font-bold hover:underline rounded-[12px]">Lihat Semua</a>
                </div>

                <?php
                    $hasReminder = false;
                    if (!empty($upcoming)) {
                        $firstApt = $upcoming[0];
                        $aptTime = strtotime($firstApt['appointment_date'] . ' ' . $firstApt['time_slot']);
                        $timeDiff = $aptTime - time();
                        if ($timeDiff > 0 && $timeDiff <= 86400) {
                            $hasReminder = true;
                        }
                    }
                ?>

                <?php if ($hasReminder): ?>
                    <div role="status" class="mb-4 bg-amber-50 border border-amber-200 rounded-[16px] p-4 flex items-start gap-3">
                        <div class="w-9 h-9 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-amber-800" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-amber-900 text-sm">Pengingat Jadwal</h3>
                            <p class="text-xs text-[#4A4A48] mt-0.5 leading-relaxed">Anda memiliki jadwal konsultasi dengan <strong><?= esc($upcoming[0]['doctor_name']) ?></strong> dalam kurang dari 24 jam.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (empty($upcoming)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#111111] font-bold text-sm">Belum ada jadwal konsultasi yang dikonfirmasi.</p>
                        <p class="text-[#5C5B57] text-xs mt-1">Pilih dokter terverifikasi dan buat janji temu pada jam praktik Senin–Jumat, 08.00–17.00 WIB.</p>
                        <a href="<?= base_url('patient/consultation') ?>" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] text-white font-bold text-sm hover:bg-[#002855] transition-colors">
                            Buat Janji Temu
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($upcoming as $apt):
                            $isDocOnline = ($apt['doctor_status'] ?? '') === 'online';
                        ?>
                            <div class="bg-[#003E7E] rounded-[24px] p-5 border border-[#002855]">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center min-w-0">
                                        <div class="w-12 h-12 bg-white/15 rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                                            <?= icon('doctor', 28, 'w-7 h-7') ?>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="w-2 h-2 <?= $isDocOnline ? 'bg-emerald-400' : 'bg-[#D9E7F6]' ?> rounded-full" aria-hidden="true"></span>
                                                <span class="text-xs font-semibold <?= $isDocOnline ? 'text-emerald-200' : 'text-[#D9E7F6]' ?>">
                                                    <?= $isDocOnline ? 'Online' : 'Offline' ?> &bull; Dikonfirmasi
                                                </span>
                                            </div>
                                            <h3 class="text-white font-bold text-[15px] md:text-base truncate"><?= esc($apt['doctor_name']) ?></h3>
                                            <p class="text-[#D9E7F6] text-xs mt-0.5 font-mono-data">
                                                <?= esc($apt['specialization']) ?> &bull; <?= format_tanggal_id($apt['appointment_date']) ?>, <?= format_waktu_wib($apt['time_slot']) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= base_url('patient/chat?id=' . (int) $apt['id']) ?>"
                                        class="inline-flex items-center justify-center min-h-[44px] bg-[#FFFFFF] text-[#003E7E] px-5 py-2.5 rounded-[16px] font-bold text-sm hover:bg-[#EBE7E1] transition-colors flex-shrink-0">
                                        Buka Ruang Chat
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Bottom 2-column grid -->
            <div class="md:grid md:grid-cols-2 md:gap-6">

                <!-- Health Summary -->
                <section class="mb-6 md:mb-0" aria-labelledby="summary-heading">
                    <div class="flex items-center justify-between mb-3 gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 id="summary-heading" class="font-bold text-[#111111] text-base md:text-lg">Ringkasan Kesehatan</h2>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full <?= $latestRecord ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' ?>">
                                <?= $latestRecord ? 'Rekam Medis' : 'Data Simulasi' ?>
                            </span>
                        </div>
                        <a href="<?= base_url('patient/wellness') ?>" class="inline-flex items-center min-h-[44px] px-2 -mr-2 text-xs sm:text-sm text-[#003E7E] font-bold hover:underline rounded-[12px]">Detail</a>
                    </div>

                    <div class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] orion-card">
                        <?php if ($latestRecord): ?>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                    <p class="text-xs font-semibold text-[#5C5B57]">Tekanan Darah</p>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= esc($latestRecord['blood_pressure'] ?: '-') ?></p>
                                    <p class="text-xs text-[#0E6F69] font-semibold">mmHg</p>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                    <p class="text-xs font-semibold text-[#5C5B57]">Berat Badan</p>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= $latestRecord['weight'] ? esc($latestRecord['weight']) : '-' ?></p>
                                    <p class="text-xs text-[#5C5B57] font-semibold">kg</p>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                    <p class="text-xs font-semibold text-[#5C5B57]">Tinggi Badan</p>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= $latestRecord['height'] ? esc($latestRecord['height']) : '-' ?></p>
                                    <p class="text-xs text-[#5C5B57] font-semibold">cm</p>
                                </div>
                            </div>
                            <p class="text-xs text-[#5C5B57]">
                                Catatan pemeriksaan terakhir pada <span class="font-semibold text-[#111111]"><?= format_tanggal_id($latestRecord['created_at']) ?></span>.
                            </p>
                        <?php else: ?>
                            <p class="text-xs text-[#5C5B57] mb-3 bg-[#F9F8F6] px-3.5 py-2.5 rounded-[12px] border border-[#E7E2DA] leading-relaxed">
                                Belum ada catatan tanda vital dari dokter. Nilai di bawah adalah <strong>Data Simulasi</strong> target kebugaran harian.
                            </p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                    <span class="text-xs text-[#5C5B57] font-semibold">Detak Jantung</span>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1">72 <span class="text-xs font-normal text-[#5C5B57]">bpm</span></p>
                                    <span class="text-xs text-emerald-800 font-bold">Contoh Normal</span>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                    <span class="text-xs text-[#5C5B57] font-semibold">Target Hidrasi</span>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1">2,0 <span class="text-xs font-normal text-[#5C5B57]">liter</span></p>
                                    <span class="text-xs text-[#003E7E] font-bold">8 gelas/hari</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Health Tips -->
                <section class="mb-6 md:mb-0" aria-labelledby="tips-heading">
                    <div class="flex items-center justify-between mb-3">
                        <h2 id="tips-heading" class="font-bold text-[#111111] text-base md:text-lg">Panduan Kesehatan</h2>
                        <a href="<?= base_url('patient/wellness') ?>" class="inline-flex items-center min-h-[44px] px-2 -mr-2 text-xs sm:text-sm text-[#003E7E] font-bold hover:underline rounded-[12px]">Lihat Semua</a>
                    </div>
                    <div class="space-y-3">
                        <button type="button" onclick="showHealthTip('Jaga Kesehatan Jantung', '1. Rutin berolahraga ringan minimal 30 menit sehari.\n2. Kurangi konsumsi garam berlebih dan makanan olahan.\n3. Perbanyak konsumsi sayur, buah, dan lemak sehat (omega-3).\n4. Kelola stres dengan baik dan tidur cukup 7–8 jam.\n5. Rutin periksa tekanan darah dan kolesterol secara berkala.')"
                            class="w-full min-h-[68px] text-left bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-red-50 text-[#B91C1C] border border-red-200 rounded-[12px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Jaga Kesehatan Jantung</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">5 langkah praktis untuk jantung sehat</p>
                            </div>
                        </button>

                        <button type="button" onclick="showHealthTip('Manfaat Vitamin D', '1. Berjemur di bawah sinar matahari pagi (pukul 07:00–09:00 WIB) selama 10–15 menit.\n2. Vitamin D membantu penyerapan kalsium untuk kekuatan tulang dan gigi.\n3. Mendukung sistem kekebalan tubuh agar tidak mudah terserang infeksi.\n4. Sumber makanan kaya Vitamin D: ikan salmon, kuning telur, susu terfortifikasi.')"
                            class="w-full min-h-[68px] text-left bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-amber-50 text-amber-800 border border-amber-200 rounded-[12px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Manfaat Vitamin D</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">Pentingnya sinar matahari pagi</p>
                            </div>
                        </button>

                        <button type="button" onclick="showHealthTip('Pentingnya Hidrasi', '1. Minum minimal 8 gelas (2 liter) air putih setiap hari.\n2. Awali pagi hari dengan segelas air hangat untuk membantu metabolisme.\n3. Jangan tunggu haus, karena rasa haus menandakan tubuh mulai kekurangan cairan.\n4. Kurangi minuman tinggi gula dan kafein berlebih.')"
                            class="w-full min-h-[68px] text-left bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-[#E8F7F6] text-[#0E6F69] border border-[#1BA098]/30 rounded-[12px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Pentingnya Hidrasi</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">Cara mudah memenuhi kebutuhan air harian</p>
                            </div>
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>

<script>
function showHealthTip(title, content) {
    var safeHtml = '<div class="whitespace-pre-line bg-[#F5F1EC] p-4 rounded-[16px] border border-[#D3CEC6] text-[#111111] text-sm leading-relaxed">'
        + content.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
    orionInfo(title, safeHtml);
}
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
