<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$availableSpecs = [];
$onlineCount = 0;
$doctorSchedulesMap = [];
if (!empty($doctors)) {
    foreach ($doctors as $doc) {
        if (($doc['status'] ?? '') === 'online') {
            $onlineCount++;
        }
        $spec = trim((string) ($doc['specialization'] ?? ''));
        if ($spec !== '' && !in_array($spec, $availableSpecs, true)) {
            $availableSpecs[] = $spec;
        }
        $docSched = [];
        foreach (($doc['schedules'] ?? []) as $s) {
            $docSched[$s['day_of_week']] = [
                'start' => date('H:i', strtotime($s['start_time'])),
                'end'   => date('H:i', strtotime($s['end_time'])),
            ];
        }
        $doctorSchedulesMap[(string) $doc['id']] = $docSched;
    }
}
$adminFee = ORION_ADMIN_FEE;
$defaultTimeOptions = [
    '08:00','08:30','09:00','09:30','10:00','10:30',
    '11:00','11:30','12:00','12:30','13:00','13:30',
    '14:00','14:30','15:00','15:30','16:00','16:30','17:00'
];
?>
<div id="doctor-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Sticky Header -->
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between gap-3 sticky top-0 z-10">
            <div class="flex items-center min-w-0">
                <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                    class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111] leading-tight truncate">Konsultasi Dokter</h1>
                    <p class="text-xs text-[#5C5B57] hidden sm:block">Semua tarif sudah termasuk biaya admin <?= format_rupiah($adminFee) ?> &bull; Jam klinik Senin–Jumat, 08:00–17:00 WIB</p>
                </div>
            </div>
            <span class="text-xs font-bold text-[#003E7E] bg-[#EDF4FC] border border-[#BFDBFE] px-3 py-1.5 rounded-full whitespace-nowrap flex-shrink-0">
                <?= $onlineCount ?> Online / <?= count($doctors ?? []) ?> Dokter
            </span>
        </header>

        <!-- Booking Stepper + Search & Specialization Filter -->
        <div class="bg-[#FFFFFF] border-b border-[#E7E2DA]">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 space-y-3.5">
                <ol aria-label="Tahapan pemesanan konsultasi" class="grid grid-cols-3 gap-2 text-xs">
                    <li class="flex items-center gap-2 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[12px] px-3 py-2 text-[#003E7E] font-bold">
                        <span class="font-mono-data w-5 h-5 rounded-full bg-[#003E7E] text-white text-[11px] inline-flex items-center justify-center flex-shrink-0">1</span>
                        <span class="truncate">Pilih Dokter</span>
                    </li>
                    <li class="flex items-center gap-2 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[12px] px-3 py-2 text-[#5C5B57] font-semibold">
                        <span class="font-mono-data w-5 h-5 rounded-full bg-[#EBE7E1] text-[#4A4A48] text-[11px] inline-flex items-center justify-center flex-shrink-0">2</span>
                        <span class="truncate">Pilih Jadwal</span>
                    </li>
                    <li class="flex items-center gap-2 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[12px] px-3 py-2 text-[#5C5B57] font-semibold">
                        <span class="font-mono-data w-5 h-5 rounded-full bg-[#EBE7E1] text-[#4A4A48] text-[11px] inline-flex items-center justify-center flex-shrink-0">3</span>
                        <span class="truncate">Bayar</span>
                    </li>
                </ol>

                <div class="relative">
                    <label for="doctor-search" class="sr-only">Cari nama dokter atau spesialisasi</label>
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search" id="doctor-search" value="<?= esc(service('request')->getGet('q') ?? '') ?>"
                        placeholder="Cari nama dokter atau spesialisasi..."
                        class="w-full min-h-[44px] pl-10 pr-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF] transition-colors">
                </div>

                <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide" id="spec-filters" role="group" aria-label="Filter spesialisasi dokter">
                    <button type="button" data-spec="all" aria-pressed="true"
                        class="spec-pill flex-shrink-0 min-h-[44px] px-4 py-2 bg-[#003E7E] text-[#FFFFFF] rounded-full text-xs font-bold transition-colors">
                        Semua
                    </button>
                    <?php foreach ($availableSpecs as $specName): ?>
                        <button type="button" data-spec="<?= esc(strtolower($specName)) ?>" aria-pressed="false"
                            class="spec-pill flex-shrink-0 min-h-[44px] px-4 py-2 bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] rounded-full text-xs font-semibold hover:bg-[#EBE7E1] transition-colors">
                            <?= esc($specName) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="px-4 sm:px-6 pt-4">
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Doctor Cards Grid -->
            <div id="doctor-grid" class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                <?php if (!empty($doctors)): ?>
                    <?php foreach ($doctors as $doctor):
                        $isOnline = ($doctor['status'] ?? '') === 'online';
                        $baseFee  = (float) ($doctor['consultation_fee'] ?? 0);
                        $totalFee = $baseFee + $adminFee;
                        $docName  = $doctor['name'] ?? 'Dokter';
                        $initials = mb_strtoupper(mb_substr(preg_replace('/^Dr\.\s*/i', '', $docName), 0, 2));
                    ?>
                        <article class="doctor-card bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] card-hover overflow-hidden flex flex-col"
                             data-name="<?= esc(strtolower($docName)) ?>"
                             data-spec="<?= esc(strtolower($doctor['specialization'])) ?>">

                            <!-- Top Status & Credential Strip -->
                            <div class="px-5 py-3 flex items-center justify-between gap-2 border-b border-[#E7E2DA] <?= $isOnline ? 'bg-[#EDF4FC]/60' : 'bg-[#F9F8F6]' ?>">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full <?= $isOnline ? 'bg-emerald-600' : 'bg-[#8C8A84]' ?>" aria-hidden="true"></span>
                                    <span class="text-xs font-bold <?= $isOnline ? 'text-emerald-800' : 'text-[#5C5B57]' ?>">
                                        <?= $isOnline ? 'Online' : 'Offline' ?>
                                    </span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#003E7E] bg-[#FFFFFF] border border-[#BFDBFE] px-2.5 py-0.5 rounded-full">
                                    STR Terverifikasi
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-start gap-3.5 mb-4">
                                    <div class="w-12 h-12 rounded-full <?= $isOnline ? 'bg-[#003E7E] text-white' : 'bg-[#EBE7E1] text-[#4A4A48]' ?> flex items-center justify-center font-extrabold text-sm flex-shrink-0" aria-hidden="true">
                                        <?= esc($initials) ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h2 class="font-bold text-[#111111] text-[15px] leading-snug"><?= esc($docName) ?></h2>
                                        <p class="text-xs font-bold text-[#0E6F69] mt-0.5"><?= esc($doctor['specialization']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= (int) $doctor['experience_years'] ?> tahun pengalaman</p>
                                    </div>
                                </div>

                                <!-- Practice Schedule -->
                                <div class="bg-[#F9F8F6] p-3.5 rounded-[16px] border border-[#E7E2DA] mb-4 flex-1">
                                    <p class="text-xs font-bold text-[#4A4A48] mb-2 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#003E7E]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Jadwal Praktik
                                    </p>
                                    <?php if (!empty($doctor['schedules'])): ?>
                                        <ul class="text-xs text-[#111111] space-y-1.5">
                                            <?php foreach ($doctor['schedules'] as $sch): ?>
                                                <li class="flex justify-between items-center gap-2">
                                                    <span class="font-semibold text-[#4A4A48]"><?= esc($sch['day_of_week']) ?></span>
                                                    <span class="font-mono-data text-xs font-medium text-[#111111]">
                                                        <?= date('H:i', strtotime($sch['start_time'])) ?>–<?= date('H:i', strtotime($sch['end_time'])) ?> WIB
                                                    </span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-xs text-[#5C5B57]">Jadwal praktik belum diatur.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Transparent Pricing Summary -->
                                <div class="bg-[#EDF4FC] border border-[#BFDBFE] rounded-[16px] px-3.5 py-2.5 mb-4">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-xs font-semibold text-[#4A4A48]">Total Biaya</span>
                                        <span class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($totalFee) ?></span>
                                    </div>
                                    <p class="text-xs text-[#5C5B57] mt-0.5 tabular-nums">
                                        Tarif <?= format_rupiah($baseFee) ?> + biaya admin <?= format_rupiah($adminFee) ?>
                                    </p>
                                </div>

                                <!-- CTA Button -->
                                <?php if ($isOnline): ?>
                                    <button type="button"
                                        onclick="openBookingModal(this, <?= (int) $doctor['id'] ?>, <?= htmlspecialchars(json_encode($docName), ENT_QUOTES, 'UTF-8') ?>, <?= $baseFee ?>)"
                                        class="w-full min-h-[44px] py-2.5 px-4 bg-[#003E7E] text-[#FFFFFF] rounded-[16px] text-sm font-bold hover:bg-[#002855] transition-colors">
                                        Buat Janji Temu
                                    </button>
                                <?php else: ?>
                                    <button type="button" disabled
                                        class="w-full min-h-[44px] py-2.5 px-4 bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6] rounded-[16px] text-sm font-semibold">
                                        Sedang Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <div id="no-doctor-match" class="hidden col-span-full bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#111111] font-bold text-sm">Dokter dengan kriteria tersebut tidak ditemukan.</p>
                        <p class="text-xs text-[#5C5B57] mt-1">Coba ubah kata kunci pencarian atau pilih spesialisasi lain.</p>
                        <button type="button" onclick="resetDoctorFilter()" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] text-xs font-bold text-[#003E7E] bg-[#EDF4FC] hover:bg-[#dbeafe] transition-colors">
                            Tampilkan Semua Dokter
                        </button>
                    </div>
                <?php else: ?>
                    <div class="col-span-full bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#111111] font-bold text-sm">Belum ada dokter terverifikasi yang tersedia saat ini.</p>
                        <p class="text-xs text-[#5C5B57] mt-1">Silakan periksa kembali pada jam praktik klinik Senin–Jumat, 08.00–17.00 WIB.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title"
     class="fixed inset-0 z-[60] hidden flex items-end sm:items-center justify-center bg-[#001A38]/55">
    <div class="bg-[#FFFFFF] w-full sm:w-[480px] max-h-[92vh] flex flex-col rounded-t-[28px] sm:rounded-[24px] overflow-hidden shadow-2xl border border-[#D3CEC6] slide-up-fast" id="booking-modal-content">
        <div class="px-6 py-4 border-b border-[#E7E2DA] flex items-center justify-between sticky top-0 bg-[#FFFFFF] z-10">
            <div>
                <h2 id="booking-modal-title" class="text-lg font-extrabold text-[#111111]">Pilih Jadwal Konsultasi</h2>
                <p class="text-xs text-[#5C5B57]">Langkah 2 dari 3: Tentukan tanggal, jam WIB, dan keluhan</p>
            </div>
            <button type="button" onclick="closeBookingModal()" aria-label="Tutup dialog jadwal konsultasi"
                class="w-11 h-11 flex items-center justify-center rounded-full bg-[#F5F1EC] text-[#4A4A48] hover:bg-[#EBE7E1] transition-colors flex-shrink-0">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1">
            <form id="booking-form" action="<?= base_url('patient/book_appointment') ?>" method="POST" class="flex flex-col space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="doctor_id" id="modal-doctor-id" value="">

                <div class="bg-[#F5F1EC] p-3.5 rounded-[16px] flex items-center border border-[#E7E2DA]">
                    <div class="w-11 h-11 bg-[#FFFFFF] rounded-full flex items-center justify-center mr-3 border border-[#E7E2DA] flex-shrink-0">
                        <svg class="w-5 h-5 text-[#003E7E]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-[#5C5B57]">Dokter Pilihan</p>
                        <p class="text-sm font-bold text-[#003E7E] truncate" id="modal-doctor-name">-</p>
                    </div>
                </div>

                <div>
                    <label for="family_member_id" class="block text-sm font-semibold text-[#111111] mb-1.5">Pasien Konsultasi</label>
                    <select name="family_member_id" id="family_member_id"
                        class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm text-[#111111]">
                        <option value="">Diri Sendiri (<?= esc(session()->get('name')) ?>)</option>
                        <?php if (!empty($family_members)): ?>
                            <?php foreach ($family_members as $fm): ?>
                                <option value="<?= (int) $fm['id'] ?>"><?= esc($fm['name']) ?> (<?= esc($fm['relation']) ?>)</option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="appointment_date" class="block text-sm font-semibold text-[#111111] mb-1.5">Tanggal Konsultasi</label>
                        <input type="date" name="appointment_date" id="appointment_date" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2.5 text-sm text-[#111111]">
                    </div>
                    <div>
                        <label for="time_slot" class="block text-sm font-semibold text-[#111111] mb-1.5">Jam (24 Jam WIB)</label>
                        <select name="time_slot" id="time_slot" required
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2.5 text-sm text-[#111111] font-mono-data">
                            <?php foreach ($defaultTimeOptions as $slot): ?>
                                <option value="<?= $slot ?>" <?= $slot === '09:00' ? 'selected' : '' ?>><?= $slot ?> WIB</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Slot waktu praktik 24-jam WIB -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <p class="text-xs font-semibold text-[#4A4A48]">Pilih Slot Jam Praktik (WIB):</p>
                        <p id="booked-slot-hint" class="hidden text-xs font-semibold text-amber-800">Slot terisi tidak dapat dipilih</p>
                    </div>
                    <div id="schedule-closed-alert" role="alert" class="hidden bg-amber-50 border border-amber-200 text-amber-900 rounded-[16px] p-3.5 text-xs font-medium mb-2"></div>
                    <div id="time-slot-grid" class="grid grid-cols-3 sm:grid-cols-4 gap-2"></div>
                </div>

                <div>
                    <label for="reason" class="block text-sm font-semibold text-[#111111] mb-1.5">Keluhan Utama <span class="text-[#B91C1C]">*</span></label>
                    <textarea name="reason" id="reason" rows="3" required
                        placeholder="Ceritakan secara singkat gejala atau keluhan yang dirasakan..."
                        class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-3 text-sm text-[#111111] resize-none"></textarea>
                </div>

                <!-- Transparent Cost Breakdown -->
                <div class="pt-3 border-t border-[#E7E2DA]">
                    <div class="bg-[#EDF4FC] p-4 rounded-[16px] border border-[#BFDBFE] space-y-2 mb-4">
                        <div class="flex items-center justify-between text-xs text-[#4A4A48]">
                            <span>Biaya Konsultasi</span>
                            <span class="font-mono-data font-semibold text-[#111111]" id="modal-base-fee">Rp0</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-[#4A4A48]">
                            <span>Biaya Admin Klinik</span>
                            <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($adminFee) ?></span>
                        </div>
                        <div class="h-px bg-[#BFDBFE]"></div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-[#003E7E]">Total Pembayaran</span>
                            <span class="font-mono-data text-lg font-extrabold text-[#003E7E]" id="modal-total-fee">Rp0</span>
                        </div>
                    </div>

                    <button id="booking-submit-btn" type="submit"
                        class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm flex justify-center items-center">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var ADMIN_FEE = <?= (int) $adminFee ?>;
var BOOKED_SLOTS = <?= json_encode($booked_slots ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
var DOCTOR_SCHEDULES = <?= json_encode($doctorSchedulesMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
var DEFAULT_SLOTS = <?= json_encode($defaultTimeOptions) ?>;
var DAY_NAMES_ID = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
var activeSpec = 'all';
var lastBookingTrigger = null;

function generateHalfHourSlots(startHm, endHm) {
    var sParts = startHm.split(':').map(Number);
    var eParts = endHm.split(':').map(Number);
    var cur = sParts[0] * 60 + sParts[1];
    var end = eParts[0] * 60 + eParts[1];
    var out = [];
    while (cur <= end) {
        var hh = String(Math.floor(cur / 60)).padStart(2, '0');
        var mm = String(cur % 60).padStart(2, '0');
        out.push(hh + ':' + mm);
        cur += 30;
    }
    return out;
}

function getIndonesianDay(dateStr) {
    if (!dateStr) return '';
    var parts = dateStr.split('-').map(Number);
    if (parts.length !== 3) return '';
    var d = new Date(parts[0], parts[1] - 1, parts[2]);
    return DAY_NAMES_ID[d.getDay()] || '';
}

function refreshBookedSlots() {
    var docId = String(document.getElementById('modal-doctor-id')?.value || '');
    var dateVal = String(document.getElementById('appointment_date')?.value || '');
    var taken = (BOOKED_SLOTS[docId] && BOOKED_SLOTS[docId][dateVal]) ? BOOKED_SLOTS[docId][dateVal] : [];
    var takenSet = new Set(taken);

    var dayName = getIndonesianDay(dateVal);
    var docScheds = DOCTOR_SCHEDULES[docId] || {};
    var hasSchedData = Object.keys(docScheds).length > 0;
    var daySched = docScheds[dayName] || null;

    var closedAlert = document.getElementById('schedule-closed-alert');
    var slotGrid = document.getElementById('time-slot-grid');
    var select = document.getElementById('time_slot');
    var submitBtn = document.getElementById('booking-submit-btn');
    var hint = document.getElementById('booked-slot-hint');

    var slots = DEFAULT_SLOTS;
    if (hasSchedData) {
        if (daySched) {
            slots = generateHalfHourSlots(daySched.start, daySched.end);
            if (closedAlert) closedAlert.classList.add('hidden');
        } else {
            var activeDays = Object.keys(docScheds).join(', ');
            slots = [];
            if (closedAlert) {
                closedAlert.textContent = 'Dokter tidak praktik pada hari ' + dayName + '. Pilih hari praktik dokter: ' + activeDays + '.';
                closedAlert.classList.remove('hidden');
            }
        }
    } else if (closedAlert) {
        closedAlert.classList.add('hidden');
    }

    var currentVal = select ? select.value : '';
    var firstAvailable = null;

    if (select) {
        select.innerHTML = '';
        if (slots.length === 0) {
            var emptyOpt = document.createElement('option');
            emptyOpt.value = '';
            emptyOpt.textContent = 'Tidak ada slot tersedia';
            select.appendChild(emptyOpt);
            select.disabled = true;
        } else {
            select.disabled = false;
            slots.forEach(function(slot) {
                var isTaken = takenSet.has(slot);
                var opt = document.createElement('option');
                opt.value = slot;
                opt.disabled = isTaken;
                opt.textContent = isTaken ? (slot + ' WIB (Terisi)') : (slot + ' WIB');
                select.appendChild(opt);
                if (!isTaken && firstAvailable === null) firstAvailable = slot;
            });
            if (slots.includes(currentVal) && !takenSet.has(currentVal)) {
                select.value = currentVal;
            } else if (firstAvailable !== null) {
                select.value = firstAvailable;
            }
        }
    }

    if (slotGrid) {
        slotGrid.innerHTML = '';
        slots.forEach(function(slot) {
            var isTaken = takenSet.has(slot);
            var isSelected = !isTaken && select && select.value === slot;
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('data-slot', slot);
            btn.disabled = isTaken;
            btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
            if (isTaken) {
                btn.className = 'time-chip min-h-[44px] px-2 py-2 text-xs font-mono-data font-semibold rounded-[12px] border border-dashed border-[#D3CEC6] bg-[#EBE7E1] text-[#5C5B57] line-through flex flex-col items-center justify-center';
                btn.innerHTML = '<span>' + slot + '</span><span class="text-[10px] no-underline font-sans">Terisi</span>';
            } else {
                btn.className = 'time-chip min-h-[44px] px-2 py-2 text-xs font-mono-data font-semibold rounded-[12px] border border-[#D3CEC6] bg-[#F5F1EC] text-[#111111] hover:border-[#003E7E] transition-colors flex items-center justify-center' + (isSelected ? ' active' : '');
                btn.textContent = slot;
                btn.addEventListener('click', function() { selectTimeChip(btn, slot); });
            }
            slotGrid.appendChild(btn);
        });
    }

    if (hint) {
        var anyTakenVisible = slots.some(function(s) { return takenSet.has(s); });
        hint.classList.toggle('hidden', !anyTakenVisible);
    }

    if (submitBtn) {
        submitBtn.disabled = (firstAvailable === null);
    }
}

function formatRupiahJs(num) {
    return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
}

function filterDoctors() {
    var query = (document.getElementById('doctor-search')?.value || '').toLowerCase().trim();
    var cards = document.querySelectorAll('.doctor-card');
    var visibleCount = 0;

    cards.forEach(function(card) {
        var name = card.getAttribute('data-name') || '';
        var spec = card.getAttribute('data-spec') || '';
        var matchSpec = (activeSpec === 'all') || spec === activeSpec || spec.includes(activeSpec);
        var matchQuery = !query || name.includes(query) || spec.includes(query);

        if (matchSpec && matchQuery) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    var noMatch = document.getElementById('no-doctor-match');
    if (noMatch) {
        noMatch.classList.toggle('hidden', visibleCount > 0);
    }
}

function setActivePill(selectedBtn) {
    document.querySelectorAll('.spec-pill').forEach(function(btn) {
        var isSelected = btn === selectedBtn;
        btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        btn.className = isSelected
            ? 'spec-pill flex-shrink-0 min-h-[44px] px-4 py-2 bg-[#003E7E] text-[#FFFFFF] rounded-full text-xs font-bold transition-colors'
            : 'spec-pill flex-shrink-0 min-h-[44px] px-4 py-2 bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] rounded-full text-xs font-semibold hover:bg-[#EBE7E1] transition-colors';
    });
}

function resetDoctorFilter() {
    activeSpec = 'all';
    var search = document.getElementById('doctor-search');
    if (search) search.value = '';
    var allPill = document.querySelector('.spec-pill[data-spec="all"]');
    if (allPill) setActivePill(allPill);
    filterDoctors();
}

function selectTimeChip(btn, time) {
    if (btn.disabled) return;
    var select = document.getElementById('time_slot');
    if (select) select.value = time;
    document.querySelectorAll('.time-chip').forEach(function(chip) {
        chip.classList.remove('active');
        chip.setAttribute('aria-pressed', 'false');
    });
    btn.classList.add('active');
    btn.setAttribute('aria-pressed', 'true');
}

function openBookingModal(triggerEl, doctorId, doctorName, baseFee) {
    lastBookingTrigger = triggerEl || document.activeElement;
    document.getElementById('modal-doctor-id').value = doctorId;
    document.getElementById('modal-doctor-name').textContent = doctorName;
    document.getElementById('modal-base-fee').textContent = formatRupiahJs(baseFee);
    document.getElementById('modal-total-fee').textContent = formatRupiahJs(Number(baseFee) + ADMIN_FEE);
    refreshBookedSlots();

    var modal = document.getElementById('booking-modal');
    modal.classList.remove('hidden');
    document.getElementById('appointment_date')?.focus();
}

function closeBookingModal() {
    var modal = document.getElementById('booking-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    var reason = document.getElementById('reason');
    if (reason) reason.value = '';
    if (lastBookingTrigger && typeof lastBookingTrigger.focus === 'function') {
        lastBookingTrigger.focus();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('doctor-search');
    if (searchInput) {
        searchInput.addEventListener('input', filterDoctors);
        if (searchInput.value.trim() !== '') filterDoctors();
    }

    document.querySelectorAll('.spec-pill').forEach(function(pill) {
        pill.addEventListener('click', function() {
            activeSpec = this.getAttribute('data-spec');
            setActivePill(this);
            filterDoctors();
        });
    });

    var dateInput = document.getElementById('appointment_date');
    if (dateInput) dateInput.addEventListener('change', refreshBookedSlots);

    var timeSelect = document.getElementById('time_slot');
    if (timeSelect) {
        timeSelect.addEventListener('change', function() {
            var val = this.value;
            document.querySelectorAll('.time-chip').forEach(function(chip) {
                var slot = chip.getAttribute('data-slot');
                var active = !chip.disabled && slot === val;
                chip.classList.toggle('active', active);
                chip.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        });
    }

    var bookingForm = document.getElementById('booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function() {
            var btn = document.getElementById('booking-submit-btn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memproses...';
            }
        });
    }

    var modal = document.getElementById('booking-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeBookingModal();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (modal && !modal.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                closeBookingModal();
            } else if (window.orionTrapFocus) {
                window.orionTrapFocus(modal, e);
            }
        }
    });
});
</script>

<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
