<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $latestRecord = $latest_record ?? null; ?>
<div id="wellness-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <div class="bg-[#003E7E] relative overflow-hidden px-4 sm:px-6 pt-7 pb-14 md:pb-18">
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.16] rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10 max-w-2xl mx-auto flex items-center">
                <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                    class="w-11 h-11 -ml-1 bg-white/15 rounded-[14px] hover:bg-white/25 transition-colors mr-3 flex items-center justify-center text-white">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-white">Wellness &amp; Kesehatan</h1>
                    <p class="text-[#D9E7F6] text-xs mt-0.5">Rekam vital medis, simulasi target harian, &amp; pengingat</p>
                </div>
            </div>
        </div>

        <div class="px-4 sm:px-6 max-w-2xl mx-auto">

            <!-- Real Clinical Vitals (from DB medical_records) -->
            <section class="-mt-8 mb-5 relative z-10" aria-labelledby="vitals-heading">
                <div class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h2 id="vitals-heading" class="font-extrabold text-[#111111] text-sm">Catatan Vital Rekam Medis</h2>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                            Data Klinis Asli
                        </span>
                    </div>
                    <?php if ($latestRecord): ?>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                <p class="text-[11px] font-semibold text-[#5C5B57]">Tekanan Darah</p>
                                <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= esc($latestRecord['blood_pressure'] ?: '-') ?></p>
                                <p class="text-[11px] text-[#0E6F69] font-semibold">mmHg</p>
                            </div>
                            <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                <p class="text-[11px] font-semibold text-[#5C5B57]">Berat Badan</p>
                                <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= $latestRecord['weight'] ? esc($latestRecord['weight']) : '-' ?></p>
                                <p class="text-[11px] text-[#5C5B57] font-semibold">kg</p>
                            </div>
                            <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                <p class="text-[11px] font-semibold text-[#5C5B57]">Tinggi Badan</p>
                                <p class="font-mono-data text-lg font-extrabold text-[#111111] mt-1"><?= $latestRecord['height'] ? esc($latestRecord['height']) : '-' ?></p>
                                <p class="text-[11px] text-[#5C5B57] font-semibold">cm</p>
                            </div>
                        </div>
                        <p class="text-xs text-[#5C5B57] mt-3">Diperbarui pada <?= format_tanggal_id($latestRecord['created_at']) ?>.</p>
                    <?php else: ?>
                        <p class="text-xs text-[#5C5B57]">Belum ada catatan vital dari konsultasi dokter. Data akan terisi otomatis setelah dokter melengkapi rekam medis Anda.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Simulation Wellness Tracker (Explicitly labeled as Data Simulasi!) -->
            <section class="mb-6" aria-labelledby="sim-heading">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="sim-heading" class="font-extrabold text-[#111111] text-sm">Target Kebugaran Harian</h2>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        Data Simulasi
                    </span>
                </div>
                <p class="text-xs text-[#5C5B57] mb-3">
                    Angka di bawah ini adalah contoh target kebugaran harian (belum terhubung ke perangkat wearable).
                </p>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA]">
                        <span class="text-xs font-semibold text-[#5C5B57]">Detak Jantung</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">72 <span class="text-xs font-normal text-[#5C5B57]">bpm</span></p>
                        <span class="text-xs text-emerald-800 font-bold">Contoh Normal</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA]">
                        <span class="text-xs font-semibold text-[#5C5B57]">Langkah Kaki</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">6.240 <span class="text-xs font-normal text-[#5C5B57]">/ 10k</span></p>
                        <span class="text-xs text-amber-800 font-bold">62% target contoh</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA]">
                        <span class="text-xs font-semibold text-[#5C5B57]">Air Minum</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">1,8 <span class="text-xs font-normal text-[#5C5B57]">/ 2 L</span></p>
                        <span class="text-xs text-[#003E7E] font-bold">90% target contoh</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA]">
                        <span class="text-xs font-semibold text-[#5C5B57]">Durasi Tidur</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">6,5 <span class="text-xs font-normal text-[#5C5B57]">jam</span></p>
                        <span class="text-xs text-amber-800 font-bold">Target 7–8 jam</span>
                    </div>
                </div>
            </section>

            <!-- Semantic Reminders (Real <input type="checkbox"> instead of <div>!) -->
            <section class="mb-6" aria-labelledby="reminders-heading">
                <div class="flex items-center justify-between mb-3">
                    <h2 id="reminders-heading" class="font-extrabold text-[#111111] text-sm">Pengingat Kebiasaan Hari Ini</h2>
                    <button type="button" onclick="openReminderModal()"
                        class="min-h-[38px] text-xs text-[#003E7E] font-bold bg-[#EDF4FC] border border-[#BFDBFE] px-3.5 py-1.5 rounded-[12px] hover:bg-[#dbeafe] transition-colors">
                        + Tambah
                    </button>
                </div>
                <div id="reminders-list" class="space-y-3">
                    <label class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center gap-3 cursor-pointer hover:border-[#003E7E]/40 transition-colors">
                        <input type="checkbox" checked class="w-5 h-5 accent-[#003E7E] rounded cursor-pointer flex-shrink-0">
                        <span class="flex-1 min-w-0">
                            <span class="block text-sm font-bold text-[#111111]">Minum Obat / Vitamin</span>
                            <span class="block font-mono-data text-xs text-[#5C5B57]">08:00, 14:00, 20:00 WIB</span>
                        </span>
                    </label>

                    <label class="bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center gap-3 cursor-pointer hover:border-[#003E7E]/40 transition-colors">
                        <input type="checkbox" class="w-5 h-5 accent-[#003E7E] rounded cursor-pointer flex-shrink-0">
                        <span class="flex-1 min-w-0">
                            <span class="block text-sm font-bold text-[#111111]">Minum Air Putih</span>
                            <span class="block text-xs text-[#5C5B57]">Target 8 gelas (2 liter) per hari</span>
                        </span>
                    </label>
                </div>
            </section>

            <!-- Health Tips (Semantic Buttons) -->
            <section class="mb-5" aria-labelledby="w-tips-heading">
                <h2 id="w-tips-heading" class="font-extrabold text-[#111111] text-sm mb-3">Panduan Hidup Sehat</h2>
                <div class="space-y-3">
                    <button type="button" onclick="showWellnessTip('Jaga Kesehatan Jantung', '1. Rutin berolahraga ringan minimal 30 menit sehari.\n2. Kurangi konsumsi garam berlebih dan makanan olahan.\n3. Perbanyak konsumsi sayur, buah, dan lemak sehat (omega-3).\n4. Kelola stres dengan baik dan tidur cukup 7–8 jam.\n5. Rutin periksa tekanan darah dan kolesterol secara berkala.')"
                        class="w-full text-left bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                        <div class="flex-1">
                            <h3 class="font-bold text-[#111111] text-sm">Jaga Kesehatan Jantung</h3>
                            <p class="text-xs text-[#5C5B57] mt-0.5">5 tips praktis untuk menjaga kesehatan jantung</p>
                        </div>
                        <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    <button type="button" onclick="showWellnessTip('Manfaat Vitamin D', '1. Berjemur di bawah sinar matahari pagi (pukul 07:00–09:00 WIB) selama 10–15 menit.\n2. Vitamin D membantu penyerapan kalsium untuk kekuatan tulang dan gigi.\n3. Mendukung sistem kekebalan tubuh agar tidak mudah terserang infeksi.\n4. Sumber makanan kaya Vitamin D: ikan salmon, kuning telur, susu terfortifikasi.')"
                        class="w-full text-left bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                        <div class="flex-1">
                            <h3 class="font-bold text-[#111111] text-sm">Manfaat Vitamin D</h3>
                            <p class="text-xs text-[#5C5B57] mt-0.5">Pentingnya sinar matahari pagi pukul 07:00–09:00 WIB</p>
                        </div>
                        <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengingat -->
<div id="add-reminder-modal" role="dialog" aria-modal="true" aria-labelledby="add-rem-title"
     class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-[#001A38]/50 backdrop-blur-sm">
    <div class="bg-[#FFFFFF] rounded-[24px] border border-[#D3CEC6] p-6 w-full max-w-md shadow-2xl">
        <h2 id="add-rem-title" class="text-base font-extrabold text-[#111111] mb-4">Tambah Pengingat Baru</h2>
        <form id="add-reminder-form" class="space-y-3.5">
            <div>
                <label for="rem-title" class="block text-xs font-bold text-[#111111] mb-1">Nama Pengingat</label>
                <input id="rem-title" type="text" required placeholder="Contoh: Olahraga Sore"
                    class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm">
            </div>
            <div>
                <label for="rem-desc" class="block text-xs font-bold text-[#111111] mb-1">Waktu / Catatan (WIB)</label>
                <input id="rem-desc" type="text" placeholder="Contoh: 16:30 WIB"
                    class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeReminderModal()" class="min-h-[44px] px-4 py-2 rounded-[12px] bg-[#F5F1EC] text-[#111111] border border-[#D3CEC6] text-sm font-semibold">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2 rounded-[12px] bg-[#003E7E] text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function showWellnessTip(title, body) {
    const safeHtml = '<div class="whitespace-pre-line bg-[#F5F1EC] p-4 rounded-[14px] border border-[#D3CEC6] text-[#111111] text-sm leading-relaxed">'
        + body.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
    orionInfo(title, safeHtml);
}
function openReminderModal() {
    document.getElementById('add-reminder-modal').classList.remove('hidden');
    document.getElementById('rem-title')?.focus();
}
function closeReminderModal() {
    document.getElementById('add-reminder-modal').classList.add('hidden');
}
document.getElementById('add-reminder-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const title = document.getElementById('rem-title').value.trim();
    const desc = document.getElementById('rem-desc').value.trim() || 'Hari ini';
    if (!title) return;

    const label = document.createElement('label');
    label.className = 'bg-[#FFFFFF] rounded-[20px] p-4 border border-[#E7E2DA] flex items-center gap-3 cursor-pointer hover:border-[#003E7E]/40 transition-colors';

    const cb = document.createElement('input');
    cb.type = 'checkbox';
    cb.className = 'w-5 h-5 accent-[#003E7E] rounded cursor-pointer flex-shrink-0';

    const wrap = document.createElement('span');
    wrap.className = 'flex-1 min-w-0';
    const tEl = document.createElement('span');
    tEl.className = 'block text-sm font-bold text-[#111111]';
    tEl.textContent = title;
    const dEl = document.createElement('span');
    dEl.className = 'block text-xs text-[#5C5B57]';
    dEl.textContent = desc;
    wrap.appendChild(tEl);
    wrap.appendChild(dEl);

    label.appendChild(cb);
    label.appendChild(wrap);
    document.getElementById('reminders-list').appendChild(label);

    this.reset();
    closeReminderModal();
    orionToast({ icon: 'success', title: 'Pengingat kebiasaan berhasil ditambahkan.' });
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeReminderModal();
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
