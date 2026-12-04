<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$statusMeta = appointment_status_meta($appointment['status'] ?? '');
$timeOptions = [
    '07:00','07:30','08:00','08:30','09:00','09:30','10:00','10:30',
    '11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30',
    '15:00','15:30','16:00','16:30','17:00','17:30','18:00','18:30',
    '19:00','19:30','20:00','20:30','21:00'
];
$currentSlot = date('H:i', strtotime($appointment['time_slot']));
if (!in_array($currentSlot, $timeOptions, true)) {
    array_unshift($timeOptions, $currentSlot);
}
?>
<div id="history-detail-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between sticky top-0 z-10 no-print">
        <div class="flex items-center">
            <a href="<?= base_url('patient/history') ?>" aria-label="Kembali ke Riwayat Kesehatan"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Detail Rekam Medis</h1>
        </div>
        <button type="button" onclick="window.print()" class="min-h-[40px] px-3.5 py-2 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] rounded-[12px] hover:bg-[#003E7E] hover:text-white transition-colors inline-flex items-center text-xs font-bold">
            <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak
        </button>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 max-w-2xl mx-auto w-full print-container">
        <!-- Print-Only Official Header -->
        <div class="hidden print-only border-b-2 border-[#003E7E] pb-4 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-extrabold text-[#003E7E]">ORION CLINIC — RINGKASAN REKAM MEDIS</h2>
                    <p class="text-xs text-[#4A4A48]">Platform Telemedisin Terpadu &bull; Dokumen Medis Pasien</p>
                </div>
                <span class="font-mono-data text-xs text-[#5C5B57]">Dicetak: <?= format_datetime_wib(date('Y-m-d H:i:s')) ?></span>
            </div>
        </div>

        <!-- Consultation Info -->
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#111111]"><?= esc($appointment['doctor_name']) ?></h2>
                    <p class="text-sm font-semibold text-[#0E6F69] mt-0.5"><?= esc($appointment['specialization']) ?></p>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-full <?= $statusMeta['class'] ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                    <?= esc($statusMeta['label']) ?>
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-[#E7E2DA]">
                <div>
                    <p class="text-xs text-[#5C5B57] mb-1">Tanggal</p>
                    <p class="text-sm font-bold text-[#111111]"><?= format_tanggal_id($appointment['appointment_date'], true) ?></p>
                </div>
                <div>
                    <p class="text-xs text-[#5C5B57] mb-1">Waktu</p>
                    <p class="font-mono-data text-sm font-bold text-[#111111]"><?= format_waktu_wib($appointment['time_slot']) ?></p>
                </div>
                <div class="col-span-2">
                    <p class="text-xs text-[#5C5B57] mb-1">Keluhan Utama</p>
                    <p class="text-sm font-medium text-[#111111] leading-relaxed"><?= esc($appointment['reason']) ?></p>
                </div>
            </div>
        </section>

        <?php if ($consultation && !empty($consultation['diagnosis'])): ?>
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4">
            <h3 class="font-extrabold text-[#111111] text-base mb-4 flex items-center">
                <span class="w-8 h-8 bg-[#EDF4FC] text-[#003E7E] rounded-[10px] flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </span>
                Catatan Medis
            </h3>

            <div class="space-y-4">
                <?php if (!empty($medicalRecord) && ($medicalRecord['blood_pressure'] || $medicalRecord['weight'] || $medicalRecord['height'])): ?>
                <div class="grid grid-cols-3 gap-2.5">
                    <div class="p-3 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                        <p class="text-[11px] font-bold text-[#5C5B57] uppercase">Tekanan Darah</p>
                        <p class="font-mono-data text-sm font-extrabold text-[#111111] mt-1"><?= esc($medicalRecord['blood_pressure'] ?: '-') ?></p>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                        <p class="text-[11px] font-bold text-[#5C5B57] uppercase">Berat Badan</p>
                        <p class="font-mono-data text-sm font-extrabold text-[#111111] mt-1"><?= $medicalRecord['weight'] ? esc($medicalRecord['weight']) . ' kg' : '-' ?></p>
                    </div>
                    <div class="p-3 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                        <p class="text-[11px] font-bold text-[#5C5B57] uppercase">Tinggi Badan</p>
                        <p class="font-mono-data text-sm font-extrabold text-[#111111] mt-1"><?= $medicalRecord['height'] ? esc($medicalRecord['height']) . ' cm' : '-' ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <div>
                    <h4 class="text-xs font-bold text-[#5C5B57] uppercase tracking-wider mb-1.5">Diagnosis</h4>
                    <div class="p-3.5 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                        <p class="text-sm font-semibold text-[#111111]"><?= esc($consultation['diagnosis']) ?></p>
                    </div>
                </div>

                <?php if (!empty($consultation['doctor_notes'])): ?>
                <div>
                    <h4 class="text-xs font-bold text-[#5C5B57] uppercase tracking-wider mb-1.5">Catatan Dokter</h4>
                    <div class="p-3.5 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                        <p class="text-sm text-[#111111] leading-relaxed"><?= nl2br(esc($consultation['doctor_notes'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($consultation['follow_up'])): ?>
                <div>
                    <h4 class="text-xs font-bold text-[#5C5B57] uppercase tracking-wider mb-1.5">Tindak Lanjut</h4>
                    <div class="p-3.5 bg-[#EDF4FC] rounded-[14px] border border-[#BFDBFE]">
                        <p class="text-sm text-[#111111] leading-relaxed"><?= nl2br(esc($consultation['follow_up'])) ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if (!empty($prescriptionItems)): ?>
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4">
            <h3 class="font-extrabold text-[#111111] text-base mb-4 flex items-center">
                <span class="w-8 h-8 bg-emerald-50 text-emerald-700 rounded-[10px] flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h6a2 2 0 012 2v2"/>
                    </svg>
                </span>
                Resep Obat
            </h3>
            <div class="space-y-2.5">
                <?php foreach ($prescriptionItems as $item): ?>
                <div class="flex items-start p-3.5 bg-[#F9F8F6] rounded-[16px] border border-[#E7E2DA]">
                    <div class="flex-1">
                        <h4 class="font-bold text-[#111111] text-sm"><?= esc($item['medicine_name']) ?></h4>
                        <p class="text-xs text-[#4A4A48] mt-1"><?= esc($item['dosage']) ?> &bull; <?= esc($item['frequency']) ?> &bull; <?= (int) $item['quantity'] ?> unit</p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-5 no-print">
            <?php if ($appointment['status'] !== 'cancelled'): ?>
                <a href="<?= base_url('patient/chat?id=' . (int) $appointment['id']) ?>"
                    class="min-h-[48px] inline-flex items-center justify-center py-3 bg-[#FFFFFF] text-[#111111] border border-[#D3CEC6] rounded-[14px] text-sm font-bold hover:bg-[#EBE7E1] transition-colors">
                    Buka Ruang Chat
                </a>
            <?php endif; ?>

            <?php if (in_array($appointment['status'], ['unpaid', 'pending', 'confirmed'], true)): ?>
                <button type="button" onclick="openRescheduleModal()"
                    class="min-h-[48px] py-3 bg-[#003E7E] text-white rounded-[14px] text-sm font-bold hover:bg-[#002855] transition-colors shadow-sm">
                    Jadwalkan Ulang
                </button>
                <form action="<?= base_url('patient/cancel_appointment') ?>" method="POST" id="cancel-apt-form" class="sm:col-span-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">
                    <button type="button" onclick="confirmCancelApt()"
                        class="w-full min-h-[48px] py-3 bg-[#FFFFFF] text-[#B91C1C] border border-red-200 rounded-[14px] text-sm font-bold hover:bg-red-50 transition-colors">
                        Batalkan Janji Temu
                    </button>
                </form>
            <?php elseif ($appointment['status'] === 'cancelled'): ?>
                <a href="<?= base_url('patient/consultation') ?>"
                    class="sm:col-span-2 min-h-[48px] inline-flex items-center justify-center py-3 bg-[#003E7E] text-white rounded-[14px] text-sm font-bold hover:bg-[#002855] transition-colors shadow-sm">
                    Buat Janji Baru
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Jadwal Ulang -->
<div id="reschedule-modal" role="dialog" aria-modal="true" aria-labelledby="reschedule-title"
     class="fixed inset-0 z-50 hidden flex items-end sm:items-center justify-center">
    <div id="reschedule-backdrop" aria-hidden="true" class="absolute inset-0 bg-[#001A38]/50 backdrop-blur-sm"></div>
    <div class="relative w-full sm:w-[440px] bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] p-6 slide-up-fast shadow-2xl border border-[#D3CEC6]">
        <div class="w-12 h-1.5 bg-[#D3CEC6] rounded-full mx-auto mb-4 sm:hidden" aria-hidden="true"></div>
        <div class="flex items-center justify-between mb-4">
            <h2 id="reschedule-title" class="font-extrabold text-lg text-[#111111]">Jadwalkan Ulang Janji Temu</h2>
            <button type="button" onclick="closeRescheduleModal()" aria-label="Tutup dialog jadwalkan ulang"
                class="w-10 h-10 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] flex items-center justify-center text-[#4A4A48]">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="<?= base_url('patient/reschedule_appointment') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="reschedule-date" class="block text-xs font-bold text-[#111111] mb-1.5">Tanggal Baru</label>
                    <?php $defaultReschedDate = max(date('Y-m-d'), (string) $appointment['appointment_date']); ?>
                    <input type="date" id="reschedule-date" name="appointment_date" required min="<?= date('Y-m-d') ?>" value="<?= esc($defaultReschedDate) ?>"
                        class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="reschedule-time" class="block text-xs font-bold text-[#111111] mb-1.5">Waktu Baru (24 Jam WIB)</label>
                    <select id="reschedule-time" name="time_slot" required
                        class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm font-mono-data">
                        <?php foreach ($timeOptions as $slot): ?>
                            <option value="<?= $slot ?>" <?= $slot === $currentSlot ? 'selected' : '' ?>><?= $slot ?> WIB</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div>
                <p class="text-xs font-semibold text-[#5C5B57] mb-2">Pilihan Jam Cepat (WIB):</p>
                <div class="flex flex-wrap gap-1.5">
                    <?php foreach (['08:00', '09:00', '10:00', '13:00', '14:00', '15:00', '16:00', '19:00'] as $slot): ?>
                        <button type="button" onclick="document.getElementById('reschedule-time').value='<?= $slot ?>'"
                            class="min-h-[36px] px-3 py-1 text-xs font-mono-data font-semibold rounded-[10px] border border-[#D3CEC6] bg-[#F5F1EC] text-[#111111] hover:bg-[#003E7E] hover:text-white transition-colors">
                            <?= $slot ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <button type="submit" class="w-full min-h-[48px] btn-primary rounded-[14px] font-bold text-sm mt-2">
                Simpan Jadwal Baru
            </button>
        </form>
    </div>
</div>
<script>
const RESCHED_BOOKED_SLOTS = <?= json_encode($booked_slots ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
function refreshRescheduleSlots() {
    const dateVal = String(document.getElementById('reschedule-date')?.value || '');
    const takenSet = new Set(RESCHED_BOOKED_SLOTS[dateVal] || []);
    const select = document.getElementById('reschedule-time');
    let firstAvail = null;
    if (select) {
        Array.from(select.options).forEach(opt => {
            const isTaken = takenSet.has(opt.value);
            opt.disabled = isTaken;
            opt.textContent = isTaken ? `${opt.value} WIB (Sudah Terisi)` : `${opt.value} WIB`;
            if (!isTaken && firstAvail === null) firstAvail = opt.value;
        });
        if (takenSet.has(select.value) && firstAvail !== null) select.value = firstAvail;
    }
}
function openRescheduleModal() {
    refreshRescheduleSlots();
    document.getElementById('reschedule-modal').classList.remove('hidden');
    document.getElementById('reschedule-date')?.focus();
}
document.getElementById('reschedule-date')?.addEventListener('change', refreshRescheduleSlots);
function closeRescheduleModal() {
    document.getElementById('reschedule-modal').classList.add('hidden');
}
function confirmCancelApt() {
    orionConfirm({
        title: 'Batalkan Janji Temu?',
        text: 'Jadwal konsultasi Anda akan dibatalkan dan tidak dapat dikembalikan.',
        confirmText: 'Ya, Batalkan',
        cancelText: 'Kembali',
        danger: true
    }, function() {
        document.getElementById('cancel-apt-form').submit();
    });
}
document.getElementById('reschedule-backdrop')?.addEventListener('click', closeRescheduleModal);
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeRescheduleModal();
});
</script>
<?= $this->endSection() ?>
