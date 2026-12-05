<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $latestRecord = $latest_record ?? null; ?>
<div id="wellness-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Header -->
        <header class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-14 md:pb-16">
            <div class="max-w-2xl mx-auto flex items-center">
                <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                    class="w-11 h-11 -ml-1 bg-white/15 rounded-[12px] hover:bg-white/25 transition-colors mr-3 flex items-center justify-center text-white flex-shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-lg sm:text-[22px] font-extrabold text-white">Kebugaran &amp; Kesehatan</h1>
                    <p class="text-[#D9E7F6] text-xs mt-0.5">Catatan vital rekam medis, contoh target harian, dan pengingat</p>
                </div>
            </div>
        </header>

        <div class="px-4 sm:px-6 max-w-2xl mx-auto">

            <!-- Real Clinical Vitals (from DB medical_records) -->
            <section class="-mt-8 mb-5 relative z-10" aria-labelledby="vitals-heading">
                <div class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <h2 id="vitals-heading" class="font-bold text-[#111111] text-base">Catatan Vital Rekam Medis</h2>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">
                            Data Klinis Asli
                        </span>
                    </div>
                    <?php if ($latestRecord): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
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
                        <p class="text-xs text-[#5C5B57] mt-3">Diperbarui pada <?= format_tanggal_id($latestRecord['created_at']) ?>.</p>
                    <?php else: ?>
                        <p class="text-sm text-[#5C5B57] leading-relaxed">Belum ada catatan vital dari konsultasi dokter. Data akan terisi otomatis setelah dokter melengkapi rekam medis Anda.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Simulation Wellness Tracker -->
            <section class="mb-6" aria-labelledby="sim-heading">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                    <h2 id="sim-heading" class="font-bold text-[#111111] text-base">Target Kebugaran Harian</h2>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">
                        Data Simulasi
                    </span>
                </div>
                <p class="text-xs text-[#5C5B57] mb-3 leading-relaxed">
                    Nilai berikut adalah contoh <strong>Data Simulasi</strong> target harian karena belum terhubung dengan perangkat pengukur kebugaran.
                </p>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-[#FFFFFF] rounded-[24px] p-4 orion-card">
                        <span class="text-xs font-semibold text-[#5C5B57]">Detak Jantung</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">72 <span class="text-xs font-normal text-[#5C5B57]">bpm</span></p>
                        <span class="text-xs text-emerald-800 font-bold">Contoh Normal</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-4 orion-card">
                        <span class="text-xs font-semibold text-[#5C5B57]">Langkah Kaki</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">6.240 <span class="text-xs font-normal text-[#5C5B57]">/ 10k</span></p>
                        <span class="text-xs text-amber-800 font-bold">Contoh 62% target</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-4 orion-card">
                        <span class="text-xs font-semibold text-[#5C5B57]">Air Minum</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">1,8 <span class="text-xs font-normal text-[#5C5B57]">/ 2 L</span></p>
                        <span class="text-xs text-[#003E7E] font-bold">Contoh 90% target</span>
                    </div>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-4 orion-card">
                        <span class="text-xs font-semibold text-[#5C5B57]">Durasi Tidur</span>
                        <p class="font-mono-data text-xl font-extrabold text-[#111111] mt-1">6,5 <span class="text-xs font-normal text-[#5C5B57]">jam</span></p>
                        <span class="text-xs text-amber-800 font-bold">Target 7–8 jam</span>
                    </div>
                </div>
            </section>

            <!-- Local Habit Reminders -->
            <section class="mb-6" aria-labelledby="reminders-heading">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <div>
                        <h2 id="reminders-heading" class="font-bold text-[#111111] text-base">Pengingat Kebiasaan Hari Ini</h2>
                        <p class="text-xs text-[#5C5B57]">Disimpan lokal di browser perangkat ini.</p>
                    </div>
                    <button id="open-reminder-btn" type="button" onclick="openReminderModal(this)"
                        class="min-h-[44px] text-xs text-[#003E7E] font-bold bg-[#EDF4FC] border border-[#BFDBFE] px-4 py-2 rounded-[12px] hover:bg-[#dbeafe] transition-colors flex-shrink-0">
                        + Tambah
                    </button>
                </div>
                <div id="reminders-list" class="space-y-3"></div>
            </section>

            <!-- Health Guides -->
            <section class="mb-5" aria-labelledby="w-tips-heading">
                <h2 id="w-tips-heading" class="font-bold text-[#111111] text-base mb-3">Panduan Hidup Sehat</h2>
                <div class="space-y-3">
                    <button type="button" onclick="showWellnessTip('Jaga Kesehatan Jantung', '1. Rutin berolahraga ringan minimal 30 menit sehari.\n2. Kurangi konsumsi garam berlebih dan makanan olahan.\n3. Perbanyak konsumsi sayur, buah, dan lemak sehat (omega-3).\n4. Kelola stres dengan baik dan tidur cukup 7–8 jam.\n5. Rutin periksa tekanan darah dan kolesterol secara berkala.')"
                        class="w-full min-h-[64px] text-left bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                        <div class="flex-1">
                            <h3 class="font-bold text-[#111111] text-sm">Jaga Kesehatan Jantung</h3>
                            <p class="text-xs text-[#5C5B57] mt-0.5">5 langkah praktis untuk menjaga kesehatan jantung</p>
                        </div>
                    </button>

                    <button type="button" onclick="showWellnessTip('Manfaat Vitamin D', '1. Berjemur di bawah sinar matahari pagi (pukul 07:00–09:00 WIB) selama 10–15 menit.\n2. Vitamin D membantu penyerapan kalsium untuk kekuatan tulang dan gigi.\n3. Mendukung sistem kekebalan tubuh agar tidak mudah terserang infeksi.\n4. Sumber makanan kaya Vitamin D: ikan salmon, kuning telur, susu terfortifikasi.')"
                        class="w-full min-h-[64px] text-left bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center space-x-3 card-hover">
                        <div class="flex-1">
                            <h3 class="font-bold text-[#111111] text-sm">Manfaat Vitamin D</h3>
                            <p class="text-xs text-[#5C5B57] mt-0.5">Pentingnya sinar matahari pagi pukul 07:00–09:00 WIB</p>
                        </div>
                    </button>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengingat -->
<div id="add-reminder-modal" role="dialog" aria-modal="true" aria-labelledby="add-rem-title"
     class="fixed inset-0 z-50 hidden flex items-end sm:items-center justify-center sm:p-4 bg-[#001A38]/55">
    <div class="bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] border border-[#D3CEC6] p-6 w-full max-w-md shadow-2xl slide-up-fast">
        <div class="flex items-center justify-between mb-4">
            <h2 id="add-rem-title" class="text-base font-extrabold text-[#111111]">Tambah Pengingat Baru</h2>
            <button type="button" onclick="closeReminderModal()" aria-label="Tutup dialog pengingat"
                class="w-11 h-11 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#4A4A48] flex items-center justify-center">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="add-reminder-form" class="space-y-3.5">
            <div>
                <label for="rem-title" class="block text-sm font-semibold text-[#111111] mb-1">Nama Pengingat</label>
                <input id="rem-title" type="text" required placeholder="Contoh: Olahraga Sore"
                    class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm">
            </div>
            <div>
                <label for="rem-desc" class="block text-sm font-semibold text-[#111111] mb-1">Waktu / Catatan (WIB)</label>
                <input id="rem-desc" type="text" placeholder="Contoh: 16:30 WIB"
                    class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeReminderModal()" class="min-h-[44px] px-4 py-2 rounded-[16px] bg-[#F5F1EC] text-[#111111] border border-[#D3CEC6] text-sm font-semibold hover:bg-[#EBE7E1]">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 py-2 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white text-sm font-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
var REMINDER_STORAGE_KEY = 'orion_wellness_reminders_v1';
var DEFAULT_REMINDERS = [
    { title: 'Minum Obat / Vitamin', desc: '08:00, 14:00, 20:00 WIB', done: false },
    { title: 'Minum Air Putih', desc: 'Target 8 gelas (2 liter) per hari', done: false }
];
var lastReminderTrigger = null;

function loadReminders() {
    try {
        var raw = localStorage.getItem(REMINDER_STORAGE_KEY);
        if (raw) {
            var parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) return parsed;
        }
    } catch (e) {}
    return DEFAULT_REMINDERS.slice();
}

function saveReminders(items) {
    try { localStorage.setItem(REMINDER_STORAGE_KEY, JSON.stringify(items)); } catch (e) {}
}

function renderReminders() {
    var listEl = document.getElementById('reminders-list');
    if (!listEl) return;
    var items = loadReminders();
    listEl.innerHTML = '';
    items.forEach(function(item, idx) {
        var label = document.createElement('label');
        label.className = 'bg-[#FFFFFF] rounded-[16px] p-4 border border-[#E7E2DA] flex items-center gap-3 cursor-pointer hover:border-[#003E7E]/40 transition-colors min-h-[60px]';

        var cb = document.createElement('input');
        cb.type = 'checkbox';
        cb.checked = !!item.done;
        cb.className = 'w-5 h-5 accent-[#003E7E] rounded flex-shrink-0';
        cb.addEventListener('change', function() {
            var current = loadReminders();
            if (current[idx]) {
                current[idx].done = cb.checked;
                saveReminders(current);
            }
        });

        var wrap = document.createElement('span');
        wrap.className = 'flex-1 min-w-0';
        var tEl = document.createElement('span');
        tEl.className = 'block text-sm font-bold text-[#111111]';
        tEl.textContent = item.title;
        var dEl = document.createElement('span');
        dEl.className = 'block text-xs text-[#5C5B57]';
        dEl.textContent = item.desc;
        wrap.appendChild(tEl);
        wrap.appendChild(dEl);

        label.appendChild(cb);
        label.appendChild(wrap);
        listEl.appendChild(label);
    });
}

function showWellnessTip(title, body) {
    var safeHtml = '<div class="whitespace-pre-line bg-[#F5F1EC] p-4 rounded-[16px] border border-[#D3CEC6] text-[#111111] text-sm leading-relaxed">'
        + body.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '</div>';
    orionInfo(title, safeHtml);
}

function openReminderModal(triggerEl) {
    lastReminderTrigger = triggerEl || document.activeElement;
    document.getElementById('add-reminder-modal').classList.remove('hidden');
    document.getElementById('rem-title')?.focus();
}

function closeReminderModal() {
    var modal = document.getElementById('add-reminder-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    if (lastReminderTrigger && typeof lastReminderTrigger.focus === 'function') {
        lastReminderTrigger.focus();
    }
}

document.getElementById('add-reminder-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    var title = document.getElementById('rem-title').value.trim();
    var desc = document.getElementById('rem-desc').value.trim() || 'Hari ini';
    if (!title) return;

    var items = loadReminders();
    items.push({ title: title, desc: desc, done: false });
    saveReminders(items);
    renderReminders();

    this.reset();
    closeReminderModal();
    orionToast({ icon: 'success', title: 'Pengingat kebiasaan berhasil ditambahkan.' });
});

document.getElementById('add-reminder-modal')?.addEventListener('click', function(e) {
    if (e.target === this) closeReminderModal();
});

document.addEventListener('keydown', function(e) {
    var modal = document.getElementById('add-reminder-modal');
    if (modal && !modal.classList.contains('hidden')) {
        if (e.key === 'Escape') {
            closeReminderModal();
        } else if (window.orionTrapFocus) {
            window.orionTrapFocus(modal, e);
        }
    }
});

document.addEventListener('DOMContentLoaded', renderReminders);
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
