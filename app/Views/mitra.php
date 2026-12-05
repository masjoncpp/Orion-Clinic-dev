<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bermitra dengan Orion Clinic | Kemitraan Dokter</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7">
                    <h1 class="text-[36px] sm:text-5xl font-extrabold text-[#111111] leading-[1.1] tracking-tight mb-5">
                        Praktik Digital Bersama
                        <span class="font-editorial text-[#003E7E] text-[44px] sm:text-[56px] block mt-1">Orion Clinic.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#4A4A48] leading-relaxed max-w-xl mb-7">
                        Atur jadwal praktik Anda dalam jam operasional klinik (Senin sampai Jumat, 08.00 sampai 17.00 WIB), layani konsultasi pasien, dan kelola rekam medis serta resep digital dari satu ruang kerja.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="mailto:admin@orionclinic.id?subject=Pendaftaran%20Mitra%20Dokter%20Orion%20Clinic"
                           class="btn-primary inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-[16px] font-bold text-sm sm:text-base">
                            Kirim Email ke Admin Klinik
                        </a>
                        <a href="#syarat"
                           class="inline-flex items-center justify-center min-h-[48px] px-7 py-3 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-sm sm:text-base bg-[#FFFFFF] hover:bg-[#EBE7E1] transition-colors">
                            Lihat Persyaratan
                        </a>
                    </div>
                    <p class="text-xs text-[#5C5B57] mt-3">
                        Verifikasi administrasi dilayani pada jam kerja Senin sampai Jumat, 08.00 sampai 17.00 WIB.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 border border-[#D3CEC6] orion-card space-y-4">
                        <div class="flex items-center gap-3 pb-4 border-b border-[#E7E2DA]">
                            <div class="w-12 h-12 rounded-[12px] bg-[#EDF4FC] flex items-center justify-center flex-shrink-0">
                                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="32" height="26" class="w-8 h-auto object-contain">
                            </div>
                            <div>
                                <p class="font-extrabold text-[#003E7E] text-base">Portal Dokter Orion</p>
                                <p class="text-xs text-[#5C5B57]">Akun dokter melalui verifikasi STR &amp; SIP</p>
                            </div>
                        </div>
                        <ul class="space-y-3 text-sm text-[#4A4A48]">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5" aria-hidden="true">&#10003;</span>
                                <span>Pengaturan jadwal praktik per hari dalam format 24 jam WIB (Senin–Jumat, 08.00–17.00 WIB)</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5" aria-hidden="true">&#10003;</span>
                                <span>Ruang chat konsultasi privat dengan lampiran gambar dan PDF</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5" aria-hidden="true">&#10003;</span>
                                <span>Penerbitan resep digital terhubung ke antrean Farmasi klinik</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Syarat -->
        <section id="syarat" class="py-12 md:py-16 px-4 sm:px-6 lg:px-10 bg-[#FFFFFF] border-t border-[#E7E2DA]">
            <div class="max-w-4xl mx-auto">
                <div class="mb-8">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] mb-2">Syarat Bergabung sebagai Mitra Dokter</h2>
                    <p class="text-[#4A4A48] text-sm md:text-base">Setiap akun dokter didaftarkan dan diverifikasi oleh Admin Orion Clinic sebelum menerima pasien.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="bg-[#F9F8F6] p-6 rounded-[24px] border border-[#E7E2DA]">
                        <h3 class="text-base font-bold text-[#111111] mb-2">1. Dokumen Legalitas Medis</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Surat Tanda Registrasi (STR) dan Surat Izin Praktik (SIP) yang masih aktif.</p>
                    </div>
                    <div class="bg-[#F9F8F6] p-6 rounded-[24px] border border-[#E7E2DA]">
                        <h3 class="text-base font-bold text-[#111111] mb-2">2. Identitas dan Kontak Aktif</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Salinan digital KTP, email, dan nomor telepon aktif untuk pembuatan kredensial Portal Dokter.</p>
                    </div>
                </div>

                <div class="mt-8 bg-[#F5F1EC] rounded-[24px] p-6 md:p-8 border border-[#D3CEC6]">
                    <h3 class="text-lg font-bold text-[#111111] mb-4">Alur Pendaftaran Mitra</h3>
                    <ol class="space-y-3 text-sm text-[#4A4A48]">
                        <li class="flex items-start gap-3">
                            <span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                            <span>Kirim pengajuan beserta salinan STR, SIP, dan identitas diri ke admin@orionclinic.id.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                            <span>Tim Admin Orion Clinic memeriksa kelengkapan dokumen pada hari kerja (Senin–Jumat, 08.00–17.00 WIB).</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">3</span>
                            <span>Setelah lolos verifikasi, akun dokter didaftarkan dan kredensial masuk dikirim ke email Anda.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">4</span>
                            <span>Masuk ke Portal Dokter, atur jadwal praktik mingguan, lalu mulai menerima konsultasi.</span>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#001A38] text-[#D9E7F6] py-10 px-4 sm:px-6 lg:px-10">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-[12px] p-1 flex items-center justify-center">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="32" height="26" class="w-full h-full object-contain">
                </div>
                <span class="font-bold text-white text-sm">Orion Clinic</span>
            </div>
            <p class="text-[#D9E7F6]">&copy; <?= date('Y') ?> Orion Clinic. Hak cipta dilindungi.</p>
        </div>
    </footer>
</div>
</body>
</html>
