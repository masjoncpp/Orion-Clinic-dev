<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$hour = (int) date('H');
$greeting = ($hour >= 5 && $hour < 11) ? 'Selamat Pagi' : (($hour >= 11 && $hour < 15) ? 'Selamat Siang' : (($hour >= 15 && $hour < 18) ? 'Selamat Sore' : 'Selamat Malam'));
$latestRecord = $latest_record ?? null;
?>
<div id="home-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Hero Header -->
        <div class="bg-[#003E7E] relative overflow-hidden px-4 sm:px-6 pt-7 pb-16 md:px-8 md:pt-9 md:pb-20">
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.16] rounded-full blur-3xl"></div>
                <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.12) 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
            </div>

            <div class="relative z-10 max-w-5xl mx-auto">
                <div class="flex items-center justify-between gap-3 mb-6">
                    <div class="flex items-center min-w-0">
                        <img src="<?= base_url('assets/profile.png') ?>" alt="Foto profil"
                            class="w-11 h-11 md:w-14 md:h-14 rounded-full mr-3 object-cover border-2 border-white/30 flex-shrink-0">
                        <div class="min-w-0">
                            <p class="text-[#D9E7F6] text-xs md:text-sm font-medium"><?= $greeting ?></p>
                            <h1 class="text-white font-extrabold text-base md:text-xl truncate"><?= esc(session()->get('name') ?? 'Pengguna') ?></h1>
                        </div>
                    </div>
                    <a href="<?= base_url('patient/notifications') ?>" aria-label="Buka notifikasi<?= !empty($unread_count) ? ' (' . (int) $unread_count . ' belum dibaca)' : '' ?>"
                        class="relative w-11 h-11 bg-white/10 rounded-full hover:bg-white/20 transition-colors flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <?php if (!empty($unread_count)): ?>
                            <span class="absolute top-2 right-2 w-2.5 h-2.5 bg-red-400 rounded-full border-2 border-[#003E7E]"></span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Search -->
                <form action="<?= base_url('patient/consultation') ?>" method="GET" role="search" class="relative">
                    <label for="home-doctor-search" class="sr-only">Cari nama dokter atau spesialisasi</label>
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="home-doctor-search" type="search" name="q" placeholder="Cari nama dokter atau spesialisasi (misal: Umum, Anak, Jantung)..."
                        class="w-full min-h-[48px] pl-12 pr-24 py-3 bg-[#FFFFFF] rounded-[18px] text-[#111111] placeholder:text-[#5C5B57] text-sm shadow-lg shadow-black/10">
                    <button type="submit" class="absolute right-1.5 top-1/2 -translate-y-1/2 min-h-[38px] bg-[#003E7E] hover:bg-[#002855] text-white text-xs font-bold px-4 py-2 rounded-[14px] transition-colors">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 md:px-8">

            <!-- Quick Actions (Semantic Links) -->
            <div class="-mt-8 mb-6 relative z-10">
                <div class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] p-3.5 sm:p-5">
                    <div class="grid grid-cols-4 gap-1.5 sm:gap-3">
                        <a href="<?= base_url('patient/consultation') ?>"
                            class="flex flex-col items-center p-2.5 sm:p-4 rounded-[16px] hover:bg-[#EDF4FC] transition-colors group">
                            <div class="w-11 h-11 sm:w-14 sm:h-14 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[16px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('appointments', 32, 'w-7 h-7 sm:w-9 sm:h-9') ?>
                            </div>
                            <span class="text-xs font-bold text-[#111111] text-center leading-tight">Konsultasi</span>
                        </a>

                        <a href="<?= base_url('patient/prescription') ?>"
                            class="flex flex-col items-center p-2.5 sm:p-4 rounded-[16px] hover:bg-[#E8F7F6] transition-colors group">
                            <div class="w-11 h-11 sm:w-14 sm:h-14 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[16px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('prescription', 32, 'w-7 h-7 sm:w-9 sm:h-9') ?>
                            </div>
                            <span class="text-xs font-bold text-[#111111] text-center leading-tight">Resep &amp; Obat</span>
                        </a>

                        <a href="<?= base_url('patient/wellness') ?>"
                            class="flex flex-col items-center p-2.5 sm:p-4 rounded-[16px] hover:bg-emerald-50 transition-colors group">
                            <div class="w-11 h-11 sm:w-14 sm:h-14 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[16px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('wellness', 32, 'w-7 h-7 sm:w-9 sm:h-9') ?>
                            </div>
                            <span class="text-xs font-bold text-[#111111] text-center leading-tight">Wellness</span>
                        </a>

                        <a href="<?= base_url('patient/history') ?>"
                            class="flex flex-col items-center p-2.5 sm:p-4 rounded-[16px] hover:bg-[#F5F1EC] transition-colors group">
                            <div class="w-11 h-11 sm:w-14 sm:h-14 bg-[#F5F1EC] border border-[#E7E2DA] rounded-[16px] flex items-center justify-center mb-2 group-hover:bg-[#FFFFFF] transition-colors">
                                <?= icon('medical_records', 32, 'w-7 h-7 sm:w-9 sm:h-9') ?>
                            </div>
                            <span class="text-xs font-bold text-[#111111] text-center leading-tight">Riwayat</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Upcoming Appointments -->
            <section class="mb-7" aria-labelledby="upcoming-heading">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="upcoming-heading" class="font-extrabold text-[#111111] text-base md:text-lg">Jadwal Konsultasi Aktif</h2>
                    <a href="<?= base_url('patient/history') ?>" class="text-xs sm:text-sm text-[#003E7E] font-bold hover:underline">Lihat Semua</a>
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
                            <p class="text-xs text-[#4A4A48] mt-0.5">Anda memiliki jadwal konsultasi dengan <strong><?= esc($upcoming[0]['doctor_name']) ?></strong> dalam kurang dari 24 jam.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (empty($upcoming)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#5C5B57] text-sm">Belum ada jadwal konsultasi yang dikonfirmasi.</p>
                        <a href="<?= base_url('patient/consultation') ?>" class="mt-3 inline-flex items-center justify-center min-h-[42px] px-5 py-2 rounded-[12px] bg-[#003E7E] text-white font-bold text-xs hover:bg-[#002855] transition-colors">
                            Cari Dokter Sekarang
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($upcoming as $apt):
                            $isDocOnline = ($apt['doctor_status'] ?? '') === 'online';
                        ?>
                            <div class="bg-[#003E7E] rounded-[24px] p-5 card-hover border border-[#002855]">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center min-w-0">
                                        <div class="w-12 h-12 md:w-14 md:h-14 bg-white/15 rounded-[16px] flex items-center justify-center mr-3.5 flex-shrink-0">
                                            <?= icon('doctor', 30, 'w-7 h-7 md:w-8 md:h-8') ?>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="w-2 h-2 <?= $isDocOnline ? 'bg-emerald-400 status-online' : 'bg-slate-300' ?> rounded-full" aria-hidden="true"></span>
                                                <span class="text-xs font-semibold <?= $isDocOnline ? 'text-emerald-200' : 'text-[#D9E7F6]' ?>">
                                                    <?= $isDocOnline ? 'Online' : 'Offline' ?> &bull; Dikonfirmasi
                                                </span>
                                            </div>
                                            <h3 class="text-white font-bold text-sm md:text-base truncate"><?= esc($apt['doctor_name']) ?></h3>
                                            <p class="text-[#D9E7F6] text-xs mt-0.5 font-mono-data">
                                                <?= esc($apt['specialization']) ?> &bull; <?= format_tanggal_id($apt['appointment_date']) ?>, <?= format_waktu_wib($apt['time_slot']) ?>
                                            </p>
                                        </div>
                                    </div>
                                    <a href="<?= base_url('patient/chat?id=' . (int) $apt['id']) ?>"
                                        class="inline-flex items-center justify-center min-h-[44px] bg-[#FFFFFF] text-[#003E7E] px-5 py-2.5 rounded-[14px] font-bold text-sm hover:bg-[#EBE7E1] transition-colors flex-shrink-0 shadow-sm">
                                        Mulai Chat
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Bottom 2-column grid -->
            <div class="md:grid md:grid-cols-2 md:gap-6">

                <!-- Health Summary (Real DB vitals when available + clearly labeled simulation) -->
                <section class="mb-6 md:mb-0" aria-labelledby="summary-heading">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2">
                            <h2 id="summary-heading" class="font-extrabold text-[#111111] text-base md:text-lg">Ringkasan Kesehatan</h2>
                            <span class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full <?= $latestRecord ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' ?>">
                                <?= $latestRecord ? 'Rekam Medis' : 'Data Simulasi' ?>
                            </span>
                        </div>
                        <a href="<?= base_url('patient/wellness') ?>" class="text-xs sm:text-sm text-[#003E7E] font-bold hover:underline">Detail</a>
                    </div>

                    <div class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm">
                        <?php if ($latestRecord): ?>
                            <div class="grid grid-cols-3 gap-2.5 mb-3">
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3 border border-[#E7E2DA]">
                                    <p class="text-[11px] font-semibold text-[#5C5B57]">Tekanan Darah</p>
                                    <p class="font-mono-data text-base font-extrabold text-[#111111] mt-1"><?= esc($latestRecord['blood_pressure'] ?: '-') ?></p>
                                    <p class="text-[11px] text-[#0E6F69] font-semibold">mmHg</p>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3 border border-[#E7E2DA]">
                                    <p class="text-[11px] font-semibold text-[#5C5B57]">Berat Badan</p>
                                    <p class="font-mono-data text-base font-extrabold text-[#111111] mt-1"><?= $latestRecord['weight'] ? esc($latestRecord['weight']) : '-' ?></p>
                                    <p class="text-[11px] text-[#5C5B57] font-semibold">kg</p>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3 border border-[#E7E2DA]">
                                    <p class="text-[11px] font-semibold text-[#5C5B57]">Tinggi Badan</p>
                                    <p class="font-mono-data text-base font-extrabold text-[#111111] mt-1"><?= $latestRecord['height'] ? esc($latestRecord['height']) : '-' ?></p>
                                    <p class="text-[11px] text-[#5C5B57] font-semibold">cm</p>
                                </div>
                            </div>
                            <p class="text-xs text-[#5C5B57]">
                                Catatan pemeriksaan terakhir pada <span class="font-semibold text-[#111111]"><?= format_tanggal_id($latestRecord['created_at']) ?></span>.
                            </p>
                        <?php else: ?>
                            <p class="text-xs text-[#5C5B57] mb-3 bg-[#F9F8F6] px-3 py-2 rounded-[12px] border border-[#E7E2DA]">
                                Belum ada catatan tanda vital dari dokter. Nilai di bawah adalah <strong>contoh simulasi</strong> target harian.
                            </p>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3 border border-[#E7E2DA]">
                                    <span class="text-xs text-[#5C5B57] font-semibold">Detak Jantung</span>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1">72 <span class="text-xs font-normal text-[#5C5B57]">bpm</span></p>
                                    <span class="text-[11px] text-emerald-800 font-bold">Contoh Normal</span>
                                </div>
                                <div class="bg-[#F9F8F6] rounded-[16px] p-3 border border-[#E7E2DA]">
                                    <span class="text-xs text-[#5C5B57] font-semibold">Target Hidrasi</span>
                                    <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1">2,0 <span class="text-xs font-normal text-[#5C5B57]">liter</span></p>
                                    <span class="text-[11px] text-[#003E7E] font-bold">8 gelas/hari</span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Health Tips (Semantic Buttons) -->
                <section class="mb-6 md:mb-0" aria-labelledby="tips-heading">
                    <div class="flex items-center justify-between mb-3">
                        <h2 id="tips-heading" class="font-extrabold text-[#111111] text-base md:text-lg">Tips Kesehatan</h2>
                        <a href="<?= base_url('patient/wellness') ?>" class="text-xs sm:text-sm text-[#003E7E] font-bold hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-3">
                        <button type="button" onclick="showHealthTip('Jaga Kesehatan Jantung', '1. Rutin berolahraga ringan minimal 30 menit sehari.\n2. Kurangi konsumsi garam berlebih dan makanan olahan.\n3. Perbanyak konsumsi sayur, buah, dan lemak sehat (omega-3).\n4. Kelola stres dengan baik dan tidur cukup 7–8 jam.\n5. Rutin periksa tekanan darah dan kolesterol secara berkala.')"
                            class="w-full text-left bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-red-50 text-red-700 border border-red-100 rounded-[14px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Jaga Kesehatan Jantung</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">5 langkah praktis untuk jantung sehat</p>
                            </div>
                            <svg class="w-4 h-4 text-[#5C5B57] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <button type="button" onclick="showHealthTip('Manfaat Vitamin D', '1. Berjemur di bawah sinar matahari pagi (pukul 07:00–09:00 WIB) selama 10–15 menit.\n2. Vitamin D membantu penyerapan kalsium untuk kekuatan tulang dan gigi.\n3. Mendukung sistem kekebalan tubuh agar tidak mudah terserang infeksi.\n4. Sumber makanan kaya Vitamin D: ikan salmon, kuning telur, susu terfortifikasi.')"
                            class="w-full text-left bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-amber-50 text-amber-800 border border-amber-100 rounded-[14px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Manfaat Vitamin D</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">Pentingnya sinar matahari pagi</p>
                            </div>
                            <svg class="w-4 h-4 text-[#5C5B57] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <button type="button" onclick="showHealthTip('Pentingnya Hidrasi', '1. Minum minimal 8 gelas (2 liter) air putih setiap hari.\n2. Awali pagi hari dengan segelas air hangat untuk membantu metabolisme.\n3. Jangan tunggu haus—rasa haus menandakan tubuh mulai kekurangan cairan.\n4. Kurangi minuman tinggi gula dan kafein berlebih.')"
                            class="w-full text-left bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                            <div class="w-11 h-11 bg-[#E8F7F6] text-[#0E6F69] border border-teal-100 rounded-[14px] flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-[#111111] text-sm">Pentingnya Hidrasi</h3>
                                <p class="text-xs text-[#5C5B57] mt-0.5 truncate">Cara mudah memenuhi kebutuhan air harian</p>
                            </div>
                            <svg class="w-4 h-4 text-[#5C5B57] flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>

<script>
function showHealthTip(title, content) {
    const safeHtml = '<div class="whitespace-pre-line bg-[#F5F1EC] p-4 rounded-[14px] border border-[#D3CEC6] text-[#111111] text-sm leading-relaxed">'
        + content.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
    orionInfo(title, safeHtml);
}
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
