<?php
$stats = $stats ?? [
    'verified_doctors'       => 0,
    'registered_patients'    => 0,
    'active_specializations' => 0,
    'total_consultations'    => 0,
];
$featuredDoctors = $featuredDoctors ?? [];
$heroDoc = $featuredDoctors[0] ?? null;
$heroDocTotal = $heroDoc ? ((float) $heroDoc['consultation_fee'] + ORION_ADMIN_FEE) : null;
$heroDocSchedule = ($heroDoc && !empty($heroDoc['schedules'])) ? $heroDoc['schedules'][0] : null;
$clinicHoursText = $clinicScheduleSummary ?? 'Senin–Jumat, 08:00–17:00 WIB';
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orion Clinic | Layanan Telemedisin dan Farmasi Klinik</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <style>
        .sidebar-link {
            position: relative;
            transition: color 0.18s ease;
        }
        .sidebar-link::after {
            content: "";
            position: absolute;
            left: 0.75rem;
            right: 0.75rem;
            bottom: 0.35rem;
            height: 2px;
            background: #003E7E;
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.18s ease;
        }
        .sidebar-link:hover::after,
        .sidebar-link[aria-current="page"]::after {
            transform: scaleX(1);
        }
        #mobile-menu .mobile-panel { transition: transform 0.22s ease; }
        #mobile-menu.hidden .mobile-panel { transform: translateX(100%); }
        #mobile-menu.open .mobile-panel { transform: translateX(0); }
        #mobile-menu { transition: opacity 0.22s ease; }
        #mobile-menu.hidden { opacity: 0; pointer-events: none; }
        #mobile-menu.open { opacity: 1; pointer-events: all; }
    </style>
</head>
<body class="min-h-full bg-[#F5F1EC] text-[#111111] overflow-x-hidden">

<div class="min-h-full flex flex-col">

    <?= view('components/landing_sidebar') ?>

    <main id="main-content" class="flex-grow">

        <!-- Hero -->
        <section id="hero" class="bg-[#F5F1EC] pt-20 pb-12 md:pt-28 md:pb-20 px-4 sm:px-6 lg:px-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                    <div class="lg:col-span-7">
                        <h1 class="text-[36px] sm:text-5xl lg:text-[56px] font-extrabold text-[#111111] leading-[1.1] tracking-[-0.025em] mb-5">
                            Perawatan Medis,<br>
                            <span class="font-editorial text-[#003E7E] text-[42px] sm:text-[56px] lg:text-[64px] leading-[1.06]">Lebih Tenang dan Dekat.</span>
                        </h1>

                        <p class="text-base sm:text-lg text-[#4A4A48] leading-relaxed max-w-xl mb-7">
                            Jadwalkan konsultasi dengan dokter terverifikasi STR dan SIP, diskusikan keluhan melalui ruang chat konsultasi privat, dan tebus resep ke farmasi klinik dengan rincian tarif terbuka sejak awal.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3 mb-8">
                            <a href="#dokter"
                               class="btn-teal inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-[16px] font-bold text-sm sm:text-base">
                                Lihat Daftar Dokter
                            </a>
                            <a href="<?= base_url('register') ?>"
                               class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-sm sm:text-base bg-[#FFFFFF] hover:bg-[#EBE7E1] transition-colors">
                                Buat Akun Pasien
                            </a>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2.5 pt-5 border-t border-[#D3CEC6] text-xs sm:text-sm text-[#4A4A48]">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0E6F69] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                <span class="font-semibold">Verifikasi STR &amp; SIP</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0E6F69] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="font-semibold">Resep &amp; Farmasi Klinik</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0E6F69] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold">Jam Praktik <?= esc($clinicHoursText) ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Real Doctor Card -->
                    <div class="lg:col-span-5">
                        <div class="mx-auto max-w-md space-y-3">
                            <?php if ($heroDoc): ?>
                                <?php $heroIsOnline = ($heroDoc['status'] ?? '') === 'online'; ?>
                                <div class="bg-[#FFFFFF] rounded-[24px] border border-[#D3CEC6] orion-card overflow-hidden">
                                    <div class="bg-[#003E7E] px-5 py-3.5 flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full <?= $heroIsOnline ? 'bg-emerald-400' : 'bg-[#D9E7F6]' ?>" aria-hidden="true"></span>
                                            <span class="text-xs font-bold text-white">
                                                <?= $heroIsOnline ? 'Online' : 'Offline' ?>
                                            </span>
                                        </div>
                                        <span class="font-mono-data text-xs font-semibold text-[#D9E7F6] bg-white/10 px-2.5 py-0.5 rounded-full truncate">
                                            <?= esc($heroDoc['str_number'] ?: 'STR Terverifikasi') ?>
                                        </span>
                                    </div>

                                    <div class="p-6 space-y-5">
                                        <div class="flex items-start gap-4">
                                            <div class="w-14 h-14 rounded-full bg-[#EDF4FC] border border-[#BFDBFE] flex items-center justify-center flex-shrink-0 text-[#003E7E] font-extrabold text-lg" aria-hidden="true">
                                                <?= esc(mb_strtoupper(mb_substr($heroDoc['name'] ?? 'DR', 0, 2))) ?>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <span class="inline-block text-xs font-bold text-[#0E6F69] bg-[#E8F7F6] px-2.5 py-0.5 rounded-full mb-1">
                                                    <?= esc($heroDoc['specialization'] ?? 'Dokter Umum') ?>
                                                </span>
                                                <h2 class="text-base font-extrabold text-[#111111] truncate">
                                                    <?= esc($heroDoc['name']) ?>
                                                </h2>
                                                <p class="text-xs text-[#5C5B57] mt-0.5">
                                                    <?= (int) $heroDoc['experience_years'] ?> tahun pengalaman praktik klinis
                                                </p>
                                            </div>
                                        </div>

                                        <div class="bg-[#F9F8F6] rounded-[16px] p-4 border border-[#E7E2DA] space-y-3">
                                            <div class="flex items-center justify-between gap-2 text-xs">
                                                <span class="text-[#5C5B57] font-medium">Jam Praktik</span>
                                                <span class="font-mono-data font-semibold text-[#111111] text-right">
                                                    <?php if ($heroDocSchedule): ?>
                                                        <?= esc($heroDocSchedule['day_of_week']) ?>, <?= date('H:i', strtotime($heroDocSchedule['start_time'])) ?>–<?= date('H:i', strtotime($heroDocSchedule['end_time'])) ?> WIB
                                                    <?php else: ?>
                                                        <?= esc($clinicHoursText) ?>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <div class="h-px bg-[#E7E2DA]"></div>
                                            <div class="flex items-center justify-between gap-2">
                                                <div>
                                                    <p class="text-xs text-[#5C5B57] font-semibold">Total Biaya Konsultasi</p>
                                                    <p class="text-xs text-[#5C5B57]">Termasuk biaya admin <?= format_rupiah(ORION_ADMIN_FEE) ?></p>
                                                </div>
                                                <span class="font-mono-data text-lg font-extrabold text-[#003E7E]">
                                                    <?= format_rupiah($heroDocTotal) ?>
                                                </span>
                                            </div>
                                        </div>

                                        <a href="<?= base_url('register') ?>"
                                           class="w-full btn-primary inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-[16px] font-bold text-sm">
                                            Buat Janji Temu
                                        </a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="bg-[#FFFFFF] rounded-[24px] border border-[#D3CEC6] p-6 orion-card space-y-3">
                                    <h2 class="text-base font-extrabold text-[#111111]">Jadwal Dokter Klinik</h2>
                                    <p class="text-sm text-[#4A4A48] leading-relaxed">
                                        Daftar dokter terverifikasi akan tampil di sini setelah layanan database tersedia. Jam operasional klinik: <?= esc($clinicHoursText) ?>.
                                    </p>
                                    <a href="<?= base_url('auth/login') ?>"
                                       class="w-full btn-primary inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-[16px] font-bold text-sm">
                                        Masuk ke Portal Pasien
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="bg-[#003E7E] text-white rounded-[16px] px-5 py-3.5 border border-[#002855] flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs text-[#D9E7F6] font-semibold">Alur Resep Digital Klinik</p>
                                    <p class="text-xs font-medium text-white mt-0.5">Dokter menerbitkan resep, lalu diteruskan ke antrean Farmasi setelah pembayaran terverifikasi.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Dokter Terverifikasi (Database Nyata) -->
        <section id="dokter" class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#FFFFFF] border-y border-[#E7E2DA]">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] tracking-tight">
                            Dokter Terverifikasi di Orion Clinic
                        </h2>
                        <p class="text-sm md:text-base text-[#4A4A48] mt-1.5 max-w-2xl">
                            Tarif sudah termasuk biaya admin <?= format_rupiah(ORION_ADMIN_FEE) ?> dan ditampilkan terbuka sebelum Anda memilih jadwal.
                        </p>
                    </div>
                    <a href="<?= base_url('auth/login') ?>"
                       class="inline-flex items-center min-h-[44px] text-sm font-bold text-[#003E7E] hover:underline whitespace-nowrap">
                        Masuk untuk pilih jadwal
                    </a>
                </div>

                <?php if (!empty($featuredDoctors)): ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        <?php foreach ($featuredDoctors as $doc):
                            $totalFee = (float) $doc['consultation_fee'] + ORION_ADMIN_FEE;
                            $isOnline = ($doc['status'] ?? '') === 'online';
                            $daysList = array_map(static fn($s) => $s['day_of_week'], $doc['schedules'] ?? []);
                            $firstSched = $doc['schedules'][0] ?? null;
                        ?>
                        <article class="bg-[#F9F8F6] rounded-[24px] p-5 border border-[#E7E2DA] card-hover flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $isOnline ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]' ?>">
                                        <span class="w-2 h-2 rounded-full <?= $isOnline ? 'bg-emerald-600' : 'bg-[#8C8A84]' ?>" aria-hidden="true"></span>
                                        <?= $isOnline ? 'Online' : 'Offline' ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-[#003E7E] bg-[#EDF4FC] border border-[#BFDBFE] px-2.5 py-1 rounded-full">
                                        STR Terverifikasi
                                    </span>
                                </div>

                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-11 h-11 rounded-full bg-[#003E7E] text-white font-bold text-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr($doc['name'] ?? 'DR', 0, 2))) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-base font-extrabold text-[#111111] truncate"><?= esc($doc['name']) ?></h3>
                                        <p class="text-xs font-semibold text-[#0E6F69]"><?= esc($doc['specialization']) ?></p>
                                    </div>
                                </div>

                                <p class="text-xs text-[#5C5B57]"><?= (int) $doc['experience_years'] ?> tahun pengalaman praktik</p>

                                <?php if (!empty($daysList)): ?>
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        <?php foreach ($daysList as $day): ?>
                                            <span class="text-xs font-medium bg-[#FFFFFF] text-[#4A4A48] border border-[#E7E2DA] px-2.5 py-0.5 rounded-[12px]">
                                                <?= esc($day) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if ($firstSched): ?>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-2">
                                        <?= date('H:i', strtotime($firstSched['start_time'])) ?>–<?= date('H:i', strtotime($firstSched['end_time'])) ?> WIB
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#E7E2DA] flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs text-[#5C5B57]">Total termasuk admin</p>
                                    <p class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($totalFee) ?></p>
                                </div>
                                <a href="<?= base_url('auth/login') ?>"
                                   class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-[12px] bg-[#003E7E] hover:bg-[#002855] text-white text-xs font-bold transition-colors whitespace-nowrap">
                                    Buat Janji Temu
                                </a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-[#F9F8F6] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-sm text-[#4A4A48] font-medium">Belum ada dokter terverifikasi yang dapat ditampilkan saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="layanan" class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#F5F1EC]">
            <div class="max-w-6xl mx-auto">
                <div class="max-w-2xl mb-8">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] tracking-tight mb-2">
                        Layanan Klinik dalam Satu Portal Pasien
                    </h2>
                    <p class="text-[#4A4A48] text-sm md:text-base leading-relaxed">
                        Mulai dari pemilihan dokter hingga penebusan obat di farmasi klinik, seluruh catatan kunjungan tersimpan rapi dalam satu akun keluarga.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- Dua layanan inti dengan bobot visual lebih tinggi -->
                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="bg-[#FFFFFF] rounded-[24px] p-6 border border-[#E7E2DA] orion-card">
                            <div class="w-12 h-12 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[12px] flex items-center justify-center mb-4">
                                <?= icon('appointments', 26, 'w-6 h-6') ?>
                            </div>
                            <h3 class="text-base font-extrabold text-[#111111] mb-2">Konsultasi &amp; Chat Medis</h3>
                            <p class="text-sm text-[#4A4A48] leading-relaxed">
                                Pilih dokter sesuai spesialisasi dan jam praktik WIB. Diskusikan gejala secara langsung bersama dukungan lampiran foto atau hasil laboratorium PDF.
                            </p>
                        </div>

                        <div class="bg-[#FFFFFF] rounded-[24px] p-6 border border-[#E7E2DA] orion-card">
                            <div class="w-12 h-12 bg-[#E8F7F6] border border-[#1BA098]/30 rounded-[12px] flex items-center justify-center mb-4">
                                <?= icon('prescription', 26, 'w-6 h-6') ?>
                            </div>
                            <h3 class="text-base font-extrabold text-[#111111] mb-2">Resep Digital &amp; Farmasi</h3>
                            <p class="text-sm text-[#4A4A48] leading-relaxed">
                                Resep terbit langsung setelah konsultasi selesai. Tebus obat dari aplikasi dan pantau status penyiapan apoteker hingga siap diambil.
                            </p>
                        </div>
                    </div>

                    <!-- Daftar fitur pendukung (bukan kartu copy-paste) -->
                    <div class="lg:col-span-5 bg-[#FFFFFF] rounded-[24px] p-6 border border-[#E7E2DA] orion-card">
                        <h3 class="text-base font-extrabold text-[#111111] mb-4">Dukungan Riwayat &amp; Keluarga</h3>
                        <dl class="divide-y divide-[#E7E2DA] text-sm">
                            <div class="py-3 first:pt-0">
                                <dt class="font-bold text-[#111111]">Rekam Medis Siap Cetak</dt>
                                <dd class="text-[#4A4A48] mt-1 leading-relaxed">Ringkasan diagnosis, tanda vital, dan catatan tindak lanjut dokter tersimpan setelah sesi selesai.</dd>
                            </div>
                            <div class="py-3">
                                <dt class="font-bold text-[#111111]">Profil Anggota Keluarga</dt>
                                <dd class="text-[#4A4A48] mt-1 leading-relaxed">Tambahkan pasangan, anak, atau orang tua ke akun Anda untuk memudahkan pendaftaran konsultasi.</dd>
                            </div>
                            <div class="py-3 last:pb-0">
                                <dt class="font-bold text-[#111111]">Riwayat Pembayaran &amp; Invoice</dt>
                                <dd class="text-[#4A4A48] mt-1 leading-relaxed">Rincian tarif dokter, biaya admin <?= format_rupiah(ORION_ADMIN_FEE) ?>, status verifikasi, dan bukti tagihan dapat dicetak kapan saja.</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </section>

        <section id="cara-kerja" class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#FFFFFF] border-t border-[#E7E2DA]">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <div class="lg:col-span-4">
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] tracking-tight mb-3">
                            Alur Konsultasi di Orion Clinic
                        </h2>
                        <p class="text-sm md:text-base text-[#4A4A48] leading-relaxed mb-5">
                            Setiap langkah dari pemilihan jadwal sampai pengambilan obat memiliki status yang dapat dipantau di portal pasien.
                        </p>
                        <p class="text-xs font-semibold text-[#5C5B57] bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-4 leading-relaxed">
                            Jam layanan klinik berlangsung pada <?= esc($clinicHoursText) ?>. Permintaan di luar jam praktik dijadwalkan ke hari kerja berikutnya.
                        </p>
                    </div>

                    <ol class="lg:col-span-8 divide-y divide-[#E7E2DA] bg-[#F9F8F6] rounded-[24px] border border-[#E7E2DA] px-5 sm:px-7 py-2">
                        <?php
                        $steps = [
                            ['no' => '01', 'title' => 'Cari Dokter', 'desc' => 'Saring dokter terverifikasi STR/SIP berdasarkan spesialisasi, lihat jadwal praktik WIB, dan periksa tarif total termasuk biaya admin ' . format_rupiah(ORION_ADMIN_FEE) . '.'],
                            ['no' => '02', 'title' => 'Buat Janji Temu', 'desc' => 'Pilih tanggal dan slot jam yang masih tersedia, lalu tuliskan keluhan utama Anda.'],
                            ['no' => '03', 'title' => 'Bayar dan Verifikasi Admin', 'desc' => 'Selesaikan pembayaran dan unggah bukti bayar. Status berubah menjadi Menunggu Verifikasi hingga admin klinik menyetujuinya.'],
                            ['no' => '04', 'title' => 'Konsultasi dengan Dokter', 'desc' => 'Setelah dokter mengonfirmasi jadwal, ruang chat konsultasi dibuka untuk diskusi keluhan dan pengiriman lampiran medis.'],
                            ['no' => '05', 'title' => 'Tebus Obat dan Simpan Riwayat', 'desc' => 'Jika dokter menerbitkan resep, tebus langsung di aplikasi untuk masuk ke antrean Farmasi klinik. Ringkasan rekam medis tersimpan di menu Riwayat.'],
                        ];
                        foreach ($steps as $step): ?>
                        <li class="py-4 sm:py-5 flex items-start gap-4">
                            <span class="font-mono-data w-9 h-9 rounded-[12px] bg-[#003E7E] text-white font-bold text-xs inline-flex items-center justify-center flex-shrink-0 mt-0.5">
                                <?= esc($step['no']) ?>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-base font-bold text-[#111111]"><?= esc($step['title']) ?></h3>
                                <p class="text-sm text-[#4A4A48] mt-1 leading-relaxed"><?= esc($step['desc']) ?></p>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </section>

        <!-- Data Klinik Aktual -->
        <section id="ringkasan" class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#003E7E] text-white">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-8">
                    <div>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight">
                            Ringkasan Data Aktif Orion Clinic
                        </h2>
                        <p class="text-[#D9E7F6] text-sm md:text-base mt-1">
                            Angka berikut dibaca langsung dari database aktif klinik saat halaman ini dimuat.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-5">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1"><?= (int) $stats['verified_doctors'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs sm:text-sm">Dokter Terverifikasi</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-5">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1"><?= (int) $stats['active_specializations'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs sm:text-sm">Spesialisasi Aktif</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-5">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1"><?= (int) $stats['registered_patients'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs sm:text-sm">Pasien Terdaftar</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-5">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1"><?= (int) $stats['total_consultations'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs sm:text-sm">Konsultasi Tercatat</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Penutup -->
        <section class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#F5F1EC]">
            <div class="max-w-4xl mx-auto">
                <div class="bg-[#FFFFFF] rounded-[24px] p-6 sm:p-8 md:p-10 border border-[#D3CEC6] orion-card flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-lg">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-[#111111] tracking-tight mb-2">
                            Mulai Jadwalkan Konsultasi Anda
                        </h2>
                        <p class="text-[#4A4A48] text-sm sm:text-base leading-relaxed">
                            Buat akun pasien untuk memilih dokter, memantau verifikasi pembayaran, dan mengakses resep serta rekam medis Anda.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3 flex-shrink-0">
                        <a href="<?= base_url('register') ?>"
                           class="btn-primary inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-[16px] font-bold text-sm whitespace-nowrap">
                            Daftar Akun Pasien
                        </a>
                        <a href="<?= base_url('auth/login') ?>"
                           class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-sm bg-[#F5F1EC] hover:bg-[#EBE7E1] transition-colors whitespace-nowrap">
                            Masuk Akun
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-[#001A38] text-[#D9E7F6] py-12 px-4 sm:px-6 lg:px-10">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 bg-[#FFFFFF] rounded-[12px] p-1.5 flex items-center justify-center">
                            <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="40" height="33" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <div class="text-white font-extrabold text-base">Orion Clinic</div>
                            <div class="text-[#6EE7DF] text-xs font-semibold">Klinik Telemedisin</div>
                        </div>
                    </div>
                    <p class="text-sm text-[#D9E7F6] leading-relaxed">
                        Konsultasi dokter terverifikasi, rekam medis digital, dan farmasi klinik dengan jam layanan <?= esc($clinicHoursText) ?>.
                    </p>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-3 text-sm">Navigasi</h3>
                    <ul class="space-y-1 text-sm">
                        <li><a href="#dokter" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Dokter Terverifikasi</a></li>
                        <li><a href="#layanan" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Layanan Klinik</a></li>
                        <li><a href="#cara-kerja" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Alur Konsultasi</a></li>
                        <li><a href="#ringkasan" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Data Klinik</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-bold mb-3 text-sm">Akses Portal</h3>
                    <ul class="space-y-1 text-sm">
                        <li><a href="<?= base_url('register') ?>" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Daftar Pasien</a></li>
                        <li><a href="<?= base_url('auth/login') ?>" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Masuk Akun</a></li>
                        <li><a href="<?= base_url('mitra-dokter') ?>" class="min-h-[44px] inline-flex items-center hover:text-white hover:underline transition-colors">Gabung Mitra Dokter</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/15 pt-6 flex flex-col md:flex-row items-center justify-between text-xs text-[#D9E7F6] gap-3">
                <p>&copy; <?= date('Y') ?> Orion Clinic. Hak cipta dilindungi.</p>
                <p>Jl. Imam Bonjol No.123 Semarang Barat &bull; <?= esc($clinicHoursText) ?></p>
            </div>
        </div>
    </footer>
</div>
</body>
</html>
