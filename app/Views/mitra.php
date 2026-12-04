<!doctype html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bermitra dengan Orion Clinic — Peluang untuk Dokter</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <style>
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

        <!-- HERO -->
        <section id="hero" class="bg-[#F5F1EC] pt-24 pb-16 md:pt-32 md:pb-24 px-5 md:px-10">
            <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 bg-[#FFFFFF] text-[#003E7E] px-4 py-1.5 rounded-full text-xs font-bold mb-6 border border-[#D3CEC6]">
                        <span class="w-2 h-2 rounded-full bg-[#1BA098]" aria-hidden="true"></span>
                        Kemitraan Tenaga Medis
                    </span>

                    <h1 class="text-4xl sm:text-5xl font-extrabold text-[#111111] leading-[1.1] tracking-tight mb-6">
                        Praktik Digital Bersama
                        <span class="font-editorial text-[#003E7E] text-[46px] sm:text-[58px] block mt-1">Orion Clinic.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#4A4A48] leading-relaxed max-w-xl mb-8">
                        Jangkau pasien lebih luas, atur jam praktik Anda sendiri dalam format WIB, serta kelola rekam medis dan resep digital secara terstruktur dalam satu ruang kerja.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-3.5">
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Orion%20Clinic,%20saya%20tertarik%20untuk%20bergabung%20sebagai%20dokter%20mitra."
                           target="_blank" rel="noopener noreferrer"
                           class="btn-primary inline-flex items-center justify-center min-h-[50px] px-7 py-3.5 rounded-[16px] font-bold text-sm sm:text-base">
                            Hubungi Admin via WhatsApp
                        </a>
                        <a href="#syarat"
                           class="inline-flex items-center justify-center min-h-[50px] px-7 py-3.5 rounded-[16px] border border-[#D3CEC6] text-[#111111] font-bold text-sm sm:text-base bg-[#FFFFFF] hover:bg-[#EBE7E1] transition-colors">
                            Lihat Persyaratan
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 border border-[#D3CEC6] shadow-sm space-y-4">
                        <div class="flex items-center gap-3 pb-4 border-b border-[#E7E2DA]">
                            <div class="w-12 h-12 rounded-[14px] bg-[#EDF4FC] flex items-center justify-center">
                                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-8 h-8 object-contain">
                            </div>
                            <div>
                                <p class="font-extrabold text-[#003E7E] text-base">Portal Dokter Orion</p>
                                <p class="text-xs text-[#5C5B57]">Terverifikasi STR &amp; SIP</p>
                            </div>
                        </div>
                        <ul class="space-y-3 text-sm text-[#4A4A48]">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">&#10003;</span>
                                <span>Pengaturan jadwal praktik mandiri per hari (WIB)</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">&#10003;</span>
                                <span>Ruang chat terenkripsi dengan lampiran gambar &amp; PDF</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">&#10003;</span>
                                <span>Penerbitan resep digital terhubung ke Farmasi klinik</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- SYARAT -->
        <section id="syarat" class="py-16 md:py-20 px-5 md:px-10 bg-[#FFFFFF] border-t border-[#E7E2DA]">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12 section-fade">
                    <span class="inline-block bg-[#EBE7E1] text-[#003E7E] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                        Persyaratan
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#111111] mb-3">Syarat Bergabung sebagai Mitra Dokter</h2>
                    <p class="text-[#4A4A48] text-sm md:text-base">Untuk menjaga kualitas dan keamanan layanan klinis, setiap akun dokter melalui verifikasi admin.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 section-fade">
                    <div class="bg-[#F9F8F6] p-6 rounded-[24px] border border-[#E7E2DA]">
                        <h3 class="text-base font-bold text-[#111111] mb-2">1. Dokumen Legalitas Medis</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Memiliki Surat Tanda Registrasi (STR) dan Surat Izin Praktik (SIP) yang masih aktif dan valid.</p>
                    </div>
                    <div class="bg-[#F9F8F6] p-6 rounded-[24px] border border-[#E7E2DA]">
                        <h3 class="text-base font-bold text-[#111111] mb-2">2. Identitas &amp; Administrasi</h3>
                        <p class="text-sm text-[#4A4A48] leading-relaxed">Salinan digital Kartu Tanda Penduduk (KTP) dan informasi kontak aktif untuk pembuatan kredensial akun.</p>
                    </div>
                </div>

                <div class="mt-10 bg-[#F5F1EC] rounded-[24px] p-6 md:p-8 border border-[#D3CEC6] section-fade">
                    <h3 class="text-lg font-bold text-[#111111] mb-4">Alur Pendaftaran</h3>
                    <ol class="space-y-3 text-sm text-[#4A4A48]">
                        <li class="flex items-start gap-3"><span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">1</span><span>Hubungi tim Admin Orion Clinic melalui WhatsApp.</span></li>
                        <li class="flex items-start gap-3"><span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">2</span><span>Kirimkan salinan digital STR, SIP, dan identitas diri.</span></li>
                        <li class="flex items-start gap-3"><span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">3</span><span>Tim internal melakukan verifikasi dalam 1–3 hari kerja.</span></li>
                        <li class="flex items-start gap-3"><span class="bg-[#003E7E] text-white w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold flex-shrink-0">4</span><span>Akun dokter didaftarkan oleh Admin dan Anda menerima akses masuk ke Portal Dokter.</span></li>
                    </ol>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#001A38] text-[#D9E7F6] py-10 px-5 md:px-10">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white rounded-[10px] p-1 flex items-center justify-center">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-full h-full object-contain">
                </div>
                <span class="font-bold text-white text-sm">Orion Clinic</span>
            </div>
            <p class="text-[#D9E7F6]/80">&copy; <?= date('Y') ?> Orion Clinic. Hak cipta dilindungi.</p>
        </div>
    </footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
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
