<?php
$stats = $stats ?? [
    'verified_doctors'       => 0,
    'registered_patients'    => 0,
    'active_specializations' => 0,
    'total_consultations'    => 0,
];
$featuredDoctors = $featuredDoctors ?? [];
$heroDoc = $featuredDoctors[0] ?? null;
$heroDocTotal = $heroDoc ? ((float) $heroDoc['consultation_fee'] + ORION_ADMIN_FEE) : 52500;
$heroDocSchedule = ($heroDoc && !empty($heroDoc['schedules'])) ? $heroDoc['schedules'][0] : null;
?>
<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orion Clinic — Platform Telemedisin Terpercaya</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <style>
        .sidebar-link {
            position: relative;
            transition: color 0.2s ease;
        }
        .sidebar-link::after {
            content: "";
            position: absolute;
            left: 0.875rem;
            right: 0.875rem;
            bottom: 0.25rem;
            height: 2px;
            background: #003E7E;
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.22s ease;
        }
        .sidebar-link:hover::after,
        .sidebar-link.active::after {
            transform: scaleX(1);
        }
        .section-fade {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .section-fade.visible {
            opacity: 1;
            transform: translateY(0);
        }
        #mobile-menu .mobile-panel { transition: transform 0.28s ease; }
        #mobile-menu.hidden .mobile-panel { transform: translateX(100%); }
        #mobile-menu.open .mobile-panel { transform: translateX(0); }
        #mobile-menu { transition: opacity 0.28s ease; }
        #mobile-menu.hidden { opacity: 0; pointer-events: none; }
        #mobile-menu.open { opacity: 1; pointer-events: all; }
    </style>
</head>
<body class="min-h-full bg-[#F5F1EC] text-[#111111] overflow-x-hidden">

<div class="min-h-full flex flex-col">

    <?= view('components/landing_sidebar') ?>

    <main id="main-content" class="flex-grow">

        <!-- ============ SIGNATURE HERO SECTION ============ -->
        <section id="hero" class="relative bg-[#F5F1EC] pt-24 pb-16 md:pt-32 md:pb-24 px-5 md:px-10 overflow-hidden">
            <!-- Subtle architectural grid backdrop -->
            <div class="absolute inset-0 pointer-events-none opacity-45" aria-hidden="true"
                 style="background-image: linear-gradient(to right, rgba(0,62,126,0.045) 1px, transparent 1px), linear-gradient(to bottom, rgba(0,62,126,0.045) 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="absolute -top-32 right-0 w-[460px] h-[460px] rounded-full bg-[#1BA098]/10 blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                    <!-- Left Editorial Copy -->
                    <div class="lg:col-span-7">
                        <div class="inline-flex items-center gap-2 bg-[#FFFFFF] text-[#003E7E] px-4 py-1.5 rounded-full text-xs font-bold mb-6 border border-[#D3CEC6] shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[#1BA098]" aria-hidden="true"></span>
                            Klinik Telemedisin Terintegrasi — Rekam Medis &amp; E-Resep
                        </div>

                        <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-[#111111] leading-[1.08] tracking-[-0.025em] mb-6">
                            Perawatan Medis,<br>
                            <span class="font-editorial text-[#003E7E] text-[44px] sm:text-[58px] lg:text-[66px] leading-[1.04]">Lebih Tenang &amp; Dekat.</span>
                        </h1>

                        <p class="text-base sm:text-lg text-[#4A4A48] leading-relaxed max-w-xl mb-8">
                            Jadwalkan konsultasi dengan dokter terverifikasi STR/SIP, diskusikan keluhan lewat ruang chat terenkripsi, dan tebus resep langsung ke farmasi klinik — semua transparan tanpa biaya tersembunyi.
                        </p>

                        <div class="flex flex-col sm:flex-row gap-3.5 mb-9">
                            <a href="<?= base_url('register') ?>"
                               class="btn-primary inline-flex items-center justify-center min-h-[52px] px-7 py-3.5 rounded-[16px] font-bold text-[15px]">
                                Mulai Konsultasi Sekarang
                                <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <a href="#dokter"
                               class="inline-flex items-center justify-center min-h-[52px] px-7 py-3.5 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-[15px] bg-[#FFFFFF] hover:bg-[#EBE7E1] transition-colors">
                                Lihat Dokter &amp; Tarif
                            </a>
                        </div>

                        <!-- Clinical Trust Strip -->
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2.5 pt-5 border-t border-[#D3CEC6]/80 text-xs sm:text-sm text-[#4A4A48]">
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
                                <span class="font-semibold">Resep &amp; Farmasi Terhubung</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#0E6F69] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-semibold">Praktik <?= esc($clinicScheduleSummary ?? 'Senin–Jumat, 08:00–17:00 WIB') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Signature Artifact: Architectural Clinical Dossier Card -->
                    <div class="lg:col-span-5">
                        <div class="mx-auto max-w-md space-y-3">
                            <!-- Primary Live Clinical Card -->
                            <div class="relative bg-[#FFFFFF] rounded-[24px] border border-[#D3CEC6] shadow-[0_20px_48px_-16px_rgba(0,62,126,0.18)] overflow-hidden">
                                <!-- Top Navy Credential Strip -->
                                <div class="bg-[#003E7E] px-5 py-3.5 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full <?= ($heroDoc['status'] ?? 'online') === 'online' ? 'bg-emerald-400 status-online' : 'bg-slate-300' ?>" aria-hidden="true"></span>
                                        <span class="text-xs font-bold text-white">
                                            <?= ($heroDoc['status'] ?? 'online') === 'online' ? 'Tersedia Konsultasi' : 'Jadwal Praktik Aktif' ?>
                                        </span>
                                    </div>
                                    <span class="font-mono-data text-[11px] font-semibold text-[#D9E7F6] bg-white/10 px-2.5 py-0.5 rounded-full">
                                        <?= esc($heroDoc['str_number'] ?? 'STR Terverifikasi') ?>
                                    </span>
                                </div>

                                <div class="p-6 space-y-5">
                                    <!-- Doctor identity -->
                                    <div class="flex items-start gap-4">
                                        <div class="w-14 h-14 rounded-[18px] bg-[#EDF4FC] border border-[#BFDBFE] flex items-center justify-center flex-shrink-0 text-[#003E7E] font-extrabold text-lg">
                                            <?= esc(mb_strtoupper(mb_substr($heroDoc['name'] ?? 'DR', 0, 2))) ?>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <span class="inline-block text-[11px] font-bold text-[#0E6F69] bg-[#E8F7F6] px-2.5 py-0.5 rounded-full mb-1">
                                                <?= esc($heroDoc['specialization'] ?? 'Dokter Umum') ?>
                                            </span>
                                            <h2 class="text-base font-extrabold text-[#111111] truncate">
                                                <?= esc($heroDoc['name'] ?? 'Tim Dokter Orion Clinic') ?>
                                            </h2>
                                            <p class="text-xs text-[#5C5B57] mt-0.5">
                                                <?= (int) ($heroDoc['experience_years'] ?? 6) ?> tahun pengalaman praktik klinis
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Schedule & Transparent Cost Breakdown -->
                                    <div class="bg-[#F9F8F6] rounded-[16px] p-4 border border-[#E7E2DA] space-y-3">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="text-[#5C5B57] font-medium">Jam Praktik</span>
                                            <span class="font-mono-data font-semibold text-[#111111]">
                                                <?php if ($heroDocSchedule): ?>
                                                    <?= esc($heroDocSchedule['day_of_week']) ?>, <?= date('H:i', strtotime($heroDocSchedule['start_time'])) ?>–<?= date('H:i', strtotime($heroDocSchedule['end_time'])) ?> WIB
                                                <?php else: ?>
                                                    Senin–Jumat, 08:00–16:00 WIB
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <div class="h-px bg-[#E7E2DA]"></div>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <p class="text-[11px] text-[#5C5B57] font-semibold">Total Biaya Konsultasi</p>
                                                <p class="text-[11px] text-[#5C5B57]">Sudah termasuk biaya admin <?= format_rupiah(ORION_ADMIN_FEE) ?></p>
                                            </div>
                                            <span class="font-mono-data text-lg font-extrabold text-[#003E7E]">
                                                <?= format_rupiah($heroDocTotal) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Direct action -->
                                    <a href="<?= base_url('register') ?>"
                                       class="w-full inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-[14px] bg-[#1BA098] hover:bg-[#14857D] text-white font-bold text-sm transition-colors">
                                        Buat Janji Konsultasi
                                    </a>
                                </div>
                            </div>

                            <!-- Integrated E-Resep Flow Strip (clean stacked below card, zero overlap) -->
                            <div class="bg-[#003E7E] text-white rounded-[20px] px-5 py-3.5 shadow-md border border-[#002855] flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[11px] text-[#D9E7F6] font-mono-data uppercase tracking-wider">Alur E-Resep Terintegrasi</p>
                                    <p class="text-xs font-semibold text-white mt-0.5">Dokter Terbitkan Resep &rarr; Antrean Farmasi Klinik</p>
                                </div>
                                <span class="flex-shrink-0 px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-bold text-white">Tanpa Antre</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ============ DOKTER TERVERIFIKASI (DATA ASLI DATABASE) ============ -->
        <section id="dokter" class="py-16 md:py-20 px-5 md:px-10 bg-[#FFFFFF] border-y border-[#E7E2DA]">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 section-fade">
                    <div>
                        <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#0E6F69] bg-[#E8F7F6] px-3 py-1 rounded-full mb-3">
                            Tim Medis Aktif
                        </span>
                        <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] tracking-tight">
                            Dokter Terverifikasi di Orion Clinic
                        </h2>
                        <p class="text-sm md:text-base text-[#4A4A48] mt-1.5 max-w-2xl">
                            Tarif ditampilkan transparan termasuk biaya admin <?= format_rupiah(ORION_ADMIN_FEE) ?> sejak awal sebelum Anda membuat janji.
                        </p>
                    </div>
                    <a href="<?= base_url('auth/login') ?>" class="inline-flex items-center text-sm font-bold text-[#003E7E] hover:underline whitespace-nowrap">
                        Masuk untuk pilih jadwal &rarr;
                    </a>
                </div>

                <?php if (!empty($featuredDoctors)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <?php foreach ($featuredDoctors as $doc):
                            $totalFee = (float) $doc['consultation_fee'] + ORION_ADMIN_FEE;
                            $isOnline = ($doc['status'] ?? '') === 'online';
                            $daysList = array_map(static fn($s) => $s['day_of_week'], $doc['schedules'] ?? []);
                        ?>
                        <article class="bg-[#F9F8F6] rounded-[24px] p-5 border border-[#E7E2DA] card-hover flex flex-col justify-between section-fade">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full <?= $isOnline ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-[#EBE7E1] text-[#5C5B57] border border-[#D3CEC6]' ?>">
                                        <span class="w-2 h-2 rounded-full <?= $isOnline ? 'bg-emerald-600' : 'bg-[#8C8A84]' ?>" aria-hidden="true"></span>
                                        <?= $isOnline ? 'Online' : 'Offline' ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#003E7E] bg-[#EDF4FC] border border-[#BFDBFE] px-2.5 py-1 rounded-full">
                                        <svg class="w-3.5 h-3.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                        STR Terverifikasi
                                    </span>
                                </div>

                                <h3 class="text-base font-extrabold text-[#111111]"><?= esc($doc['name']) ?></h3>
                                <p class="text-xs font-semibold text-[#0E6F69] mt-0.5"><?= esc($doc['specialization']) ?></p>
                                <p class="text-xs text-[#5C5B57] mt-1"><?= (int) $doc['experience_years'] ?> tahun pengalaman</p>

                                <?php if (!empty($daysList)): ?>
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        <?php foreach ($daysList as $day): ?>
                                            <span class="text-[11px] font-semibold bg-[#FFFFFF] text-[#4A4A48] border border-[#E7E2DA] px-2 py-0.5 rounded-[8px]">
                                                <?= esc($day) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#E7E2DA] flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-[11px] text-[#5C5B57]">Total termasuk admin</p>
                                    <p class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($totalFee) ?></p>
                                </div>
                                <a href="<?= base_url('auth/login') ?>" class="inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-[12px] bg-[#003E7E] hover:bg-[#002855] text-white text-xs font-bold transition-colors">
                                    Konsultasi
                                </a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-[#F9F8F6] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-sm text-[#4A4A48] font-medium">Daftar dokter aktif akan tampil di sini setelah layanan database terhubung.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- ============ LAYANAN SECTION ============ -->
        <section id="layanan" class="py-16 md:py-20 px-5 md:px-10 bg-[#F5F1EC]">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12 section-fade">
                    <span class="inline-block bg-[#EBE7E1] text-[#003E7E] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        Layanan Terintegrasi
                    </span>
                    <h2 class="text-2xl md:text-4xl font-extrabold text-[#111111] tracking-tight mb-3">
                        Satu Ekosistem untuk <span class="text-[#003E7E]">Kesehatan Keluarga</span>
                    </h2>
                    <p class="text-[#4A4A48] text-base max-w-2xl mx-auto">
                        Dari konsultasi awal hingga penebusan obat di farmasi klinik, seluruh riwayat tersimpan rapi dalam satu akun.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    <?php
                    $services = [
                        ['icon' => 'appointments', 'title' => 'Konsultasi Dokter', 'desc' => 'Pilih dokter sesuai spesialisasi, lihat jadwal praktik dokter (WIB), dan jadwalkan sesi dengan biaya transparan.', 'cta' => 'Mulai konsultasi'],
                        ['icon' => 'chat', 'title' => 'Ruang Chat Medis', 'desc' => 'Komunikasi langsung dengan dokter beserta dukungan kirim foto gejala atau dokumen hasil laboratorium.', 'cta' => 'Masuk ruang chat'],
                        ['icon' => 'prescription', 'title' => 'E-Resep & Farmasi', 'desc' => 'Terima resep digital setelah konsultasi, tebus langsung di aplikasi, dan pantau status penyiapan obat di apotek.', 'cta' => 'Lihat alur resep'],
                        ['icon' => 'medical_records', 'title' => 'Rekam Medis Digital', 'desc' => 'Ringkasan diagnosis, tanda vital, catatan dokter, dan resep tersimpan aman dan siap dicetak kapan pun.', 'cta' => 'Akses rekam medis'],
                        ['icon' => 'patient', 'title' => 'Profil Anggota Keluarga', 'desc' => 'Tambahkan pasangan, anak, atau orang tua ke akun Anda untuk memudahkan pendaftaran konsultasi keluarga.', 'cta' => 'Kelola keluarga'],
                        ['icon' => 'wellness', 'title' => 'Pantau Kebugaran', 'desc' => 'Akses ringkasan tanda vital dari kunjungan terakhir serta panduan kebiasaan hidup sehat harian.', 'cta' => 'Lihat panduan'],
                    ];
                    foreach ($services as $svc): ?>
                    <a href="<?= base_url('auth/login') ?>" class="card-hover block bg-[#FFFFFF] rounded-[24px] p-6 border border-[#E7E2DA] section-fade group">
                        <div class="w-12 h-12 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[16px] flex items-center justify-center mb-4 group-hover:bg-[#EDF4FC] transition-colors">
                            <?= icon($svc['icon'], 28, 'w-7 h-7') ?>
                        </div>
                        <h3 class="text-lg font-bold text-[#111111] mb-2"><?= esc($svc['title']) ?></h3>
                        <p class="text-[#4A4A48] leading-relaxed text-sm mb-4"><?= esc($svc['desc']) ?></p>
                        <span class="inline-flex items-center text-[#003E7E] font-bold text-sm">
                            <?= esc($svc['cta']) ?>
                            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ============ CARA KERJA SECTION ============ -->
        <section id="cara-kerja" class="py-16 md:py-20 px-5 md:px-10 bg-[#FFFFFF] border-t border-[#E7E2DA]">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12 section-fade">
                    <span class="inline-block bg-[#EBE7E1] text-[#003E7E] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        Cara Kerja
                    </span>
                    <h2 class="text-2xl md:text-4xl font-extrabold text-[#111111] tracking-tight mb-3">
                        Mulai dalam <span class="text-[#003E7E]">3 Langkah Jelas</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-[#F9F8F6] rounded-[24px] p-6 border border-[#E7E2DA] section-fade">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-[14px] bg-[#003E7E] text-white font-mono-data font-bold text-sm mb-4">01</span>
                        <h3 class="text-lg font-bold text-[#111111] mb-2">Daftar &amp; Pilih Dokter</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Buat akun gratis, pilih dokter sesuai spesialisasi yang tersedia, lalu tentukan tanggal dan jam konsultasi (WIB).</p>
                    </div>
                    <div class="bg-[#F9F8F6] rounded-[24px] p-6 border border-[#E7E2DA] section-fade">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-[14px] bg-[#1BA098] text-white font-mono-data font-bold text-sm mb-4">02</span>
                        <h3 class="text-lg font-bold text-[#111111] mb-2">Bayar Transparan &amp; Chat</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Selesaikan pembayaran sesuai rincian tarif. Setelah dokter menerima jadwal, ruang chat medis langsung aktif.</p>
                    </div>
                    <div class="bg-[#F9F8F6] rounded-[24px] p-6 border border-[#E7E2DA] section-fade">
                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-[14px] bg-[#003E7E] text-white font-mono-data font-bold text-sm mb-4">03</span>
                        <h3 class="text-lg font-bold text-[#111111] mb-2">Tebus Resep &amp; Simpan Riwayat</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Resep digital dapat langsung ditebus untuk masuk ke antrean Farmasi klinik, dan rekam medis tersimpan otomatis.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ DATA KLINIK (REAL DATABASE METRICS) ============ -->
        <section id="ringkasan" class="py-16 md:py-20 px-5 md:px-10 bg-[#003E7E] text-white">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-10 section-fade">
                    <span class="inline-block bg-white/10 text-[#D9E7F6] px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        Data Aktual Klinik
                    </span>
                    <h2 class="text-2xl md:text-4xl font-extrabold text-white tracking-tight mb-3">
                        Ringkasan Layanan Orion Clinic Saat Ini
                    </h2>
                    <p class="text-[#D9E7F6] text-sm md:text-base max-w-xl mx-auto">
                        Angka di bawah ini diambil langsung dari sistem aktif Orion Clinic secara real-time.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 section-fade">
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-6 text-center">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1.5"><?= (int) $stats['verified_doctors'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs md:text-sm">Dokter Terverifikasi</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-6 text-center">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1.5"><?= (int) $stats['active_specializations'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs md:text-sm">Spesialisasi Aktif</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-6 text-center">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1.5"><?= (int) $stats['registered_patients'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs md:text-sm">Pasien Terdaftar</div>
                    </div>
                    <div class="bg-white/10 border border-white/15 rounded-[24px] p-6 text-center">
                        <div class="font-mono-data text-3xl md:text-4xl font-extrabold text-white mb-1.5"><?= (int) $stats['total_consultations'] ?></div>
                        <div class="text-[#D9E7F6] font-medium text-xs md:text-sm">Konsultasi Tercatat</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ CTA SECTION ============ -->
        <section class="py-16 md:py-20 px-5 md:px-10 bg-[#F5F1EC]">
            <div class="max-w-4xl mx-auto section-fade">
                <div class="bg-[#FFFFFF] rounded-[28px] p-8 md:p-12 border border-[#D3CEC6] shadow-sm text-center">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] tracking-tight mb-3">
                        Siap Memulai Konsultasi Kesehatan Anda?
                    </h2>
                    <p class="text-[#4A4A48] text-sm md:text-base mb-8 max-w-xl mx-auto">
                        Daftar akun pasien gratis dalam satu menit atau masuk ke portal Anda untuk mengelola janji temu dan resep obat.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3.5 justify-center">
                        <a href="<?= base_url('register') ?>"
                           class="btn-primary inline-flex items-center justify-center min-h-[48px] px-8 py-3.5 rounded-[16px] font-bold text-sm md:text-base">
                            Daftar Akun Pasien
                        </a>
                        <a href="<?= base_url('auth/login') ?>"
                           class="inline-flex items-center justify-center min-h-[48px] px-8 py-3.5 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-sm md:text-base bg-[#F5F1EC] hover:bg-[#EBE7E1] transition-colors">
                            Sudah Punya Akun? Masuk
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ FOOTER ============ -->
        <footer class="bg-[#001A38] text-[#D9E7F6] py-12 px-5 md:px-10">
            <div class="max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-10">
                    <div>
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-[#FFFFFF] rounded-[12px] p-1.5 flex items-center justify-center">
                                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-full h-full object-contain">
                            </div>
                            <div>
                                <div class="text-white font-extrabold text-base">Orion Clinic</div>
                                <div class="text-[#6EE7DF] text-xs font-semibold">Platform Telemedisin</div>
                            </div>
                        </div>
                        <p class="text-sm text-[#D9E7F6]/85 leading-relaxed">
                            Layanan konsultasi dokter, rekam medis digital, dan farmasi terpadu untuk kemudahan perawatan kesehatan keluarga.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-white font-bold mb-4 text-sm">Layanan</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#dokter" class="hover:text-white transition-colors">Dokter Terverifikasi</a></li>
                            <li><a href="#layanan" class="hover:text-white transition-colors">Konsultasi &amp; Chat Medis</a></li>
                            <li><a href="#layanan" class="hover:text-white transition-colors">E-Resep &amp; Farmasi</a></li>
                            <li><a href="#cara-kerja" class="hover:text-white transition-colors">Cara Kerja</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-white font-bold mb-4 text-sm">Akses Platform</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="<?= base_url('register') ?>" class="hover:text-white transition-colors">Daftar Pasien</a></li>
                            <li><a href="<?= base_url('auth/login') ?>" class="hover:text-white transition-colors">Masuk Akun</a></li>
                            <li><a href="<?= base_url('mitra-dokter') ?>" class="hover:text-white transition-colors">Gabung Mitra Dokter</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-white/15 pt-6 flex flex-col md:flex-row items-center justify-between text-xs text-[#D9E7F6]/80 gap-3">
                    <p>&copy; <?= date('Y') ?> Orion Clinic. Hak cipta dilindungi.</p>
                    <p>Jl. Imam Bonjol No.123 Semarang Barat &bull; Waktu layanan mengikuti WIB</p>
                </div>
            </div>
        </footer>

    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    document.querySelectorAll('.section-fade').forEach(el => observer.observe(el));
});
</script>
</body>
</html>
