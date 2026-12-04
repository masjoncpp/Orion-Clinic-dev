<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
// Finding #7: Bangun daftar filter spesialisasi HANYA dari dokter terverifikasi yang benar-benar ada
$availableSpecs = [];
if (!empty($doctors)) {
    foreach ($doctors as $doc) {
        $spec = trim((string) ($doc['specialization'] ?? ''));
        if ($spec !== '' && !in_array($spec, $availableSpecs, true)) {
            $availableSpecs[] = $spec;
        }
    }
}
$adminFee = ORION_ADMIN_FEE;
$timeOptions = [
    '07:00','07:30','08:00','08:30','09:00','09:30','10:00','10:30',
    '11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30',
    '15:00','15:30','16:00','16:30','17:00','17:30','18:00','18:30',
    '19:00','19:30','20:00','20:30','21:00'
];
?>
<div id="doctor-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Sticky Header -->
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between sticky top-0 z-10">
            <div class="flex items-center">
                <a href="<?= base_url('patient') ?>" aria-label="Kembali ke Beranda"
                    class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-base sm:text-lg font-extrabold text-[#111111] leading-tight">Konsultasi Dokter</h1>
                    <p class="text-xs text-[#5C5B57] hidden sm:block">Semua tarif sudah termasuk biaya admin <?= format_rupiah($adminFee) ?></p>
                </div>
            </div>
            <span class="text-xs font-bold text-[#003E7E] bg-[#EDF4FC] border border-[#BFDBFE] px-3 py-1.5 rounded-full">
                <?= count($doctors ?? []) ?> Dokter Aktif
            </span>
        </header>

        <!-- Search & Dynamic Specialization Filter (full-width strip, centered controls) -->
        <div class="bg-[#FFFFFF] border-b border-[#E7E2DA]">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 space-y-3">
                <div class="relative">
                    <label for="doctor-search" class="sr-only">Cari nama dokter atau spesialisasi</label>
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search" id="doctor-search" value="<?= esc(service('request')->getGet('q') ?? '') ?>"
                        placeholder="Cari nama dokter atau spesialisasi..."
                        class="w-full min-h-[44px] pl-10 pr-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF] transition-all">
                </div>

                <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-hide" id="spec-filters" role="group" aria-label="Filter spesialisasi dokter">
                    <button type="button" data-spec="all" aria-pressed="true"
                        class="spec-pill flex-shrink-0 min-h-[38px] px-4 py-1.5 bg-[#003E7E] text-[#FFFFFF] rounded-full text-xs font-bold shadow-sm transition-all">
                        Semua
                    </button>
                    <?php foreach ($availableSpecs as $specName): ?>
                        <button type="button" data-spec="<?= esc(strtolower($specName)) ?>" aria-pressed="false"
                            class="spec-pill flex-shrink-0 min-h-[38px] px-4 py-1.5 bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] rounded-full text-xs font-semibold hover:bg-[#EBE7E1] transition-all">
                            <?= esc($specName) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="max-w-5xl mx-auto">

            <!-- Doctor Cards Grid (Signature Clinical Credential Cards) -->
            <div id="doctor-grid" class="p-4 sm:p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                <?php if (!empty($doctors)): ?>
                    <?php foreach ($doctors as $doctor):
                        $isOnline = ($doctor['status'] ?? '') === 'online';
                        $baseFee  = (float) ($doctor['consultation_fee'] ?? 0);
                        $totalFee = $baseFee + $adminFee;
                        $docName  = $doctor['name'] ?? 'Dokter';
                        $initials = mb_strtoupper(mb_substr(preg_replace('/^Dr\.\s*/i', '', $docName), 0, 2));
                    ?>
                        <article class="doctor-card bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] card-hover overflow-hidden flex flex-col <?= !$isOnline ? 'opacity-90' : '' ?>"
                             data-name="<?= esc(strtolower($docName)) ?>"
                             data-spec="<?= esc(strtolower($doctor['specialization'])) ?>">

                            <!-- Top Status & Credential Ribbon -->
                            <div class="px-5 py-3 flex items-center justify-between border-b border-[#E7E2DA] <?= $isOnline ? 'bg-[#EDF4FC]/60' : 'bg-[#F9F8F6]' ?>">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full <?= $isOnline ? 'bg-emerald-600 status-online' : 'bg-[#8C8A84]' ?>" aria-hidden="true"></span>
                                    <span class="text-xs font-bold <?= $isOnline ? 'text-emerald-800' : 'text-[#5C5B57]' ?>">
                                        <?= $isOnline ? 'Online' : 'Offline' ?>
                                    </span>
                                </div>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-[#003E7E] bg-[#FFFFFF] border border-[#BFDBFE] px-2.5 py-0.5 rounded-full">
                                    <svg class="w-3 h-3 text-[#0E6F69]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    STR Terverifikasi
                                </span>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-start gap-3.5 mb-4">
                                    <div class="w-12 h-12 rounded-[16px] <?= $isOnline ? 'bg-[#003E7E] text-white' : 'bg-[#EBE7E1] text-[#4A4A48]' ?> flex items-center justify-center font-extrabold text-sm flex-shrink-0">
                                        <?= esc($initials) ?>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h2 class="font-extrabold text-[#111111] text-[15px] leading-snug"><?= esc($docName) ?></h2>
                                        <p class="text-xs font-bold text-[#0E6F69] mt-0.5"><?= esc($doctor['specialization']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= (int) $doctor['experience_years'] ?> tahun pengalaman</p>
                                    </div>
                                </div>

                                <!-- Practice Schedule -->
                                <div class="bg-[#F9F8F6] p-3.5 rounded-[16px] border border-[#E7E2DA] mb-4 flex-1">
                                    <p class="text-[11px] font-bold text-[#5C5B57] mb-2 uppercase tracking-wider flex items-center gap-1.5">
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
                                                    <span class="font-mono-data text-[11px] font-medium text-[#111111]">
                                                        <?= date('H:i', strtotime($sch['start_time'])) ?>–<?= date('H:i', strtotime($sch['end_time'])) ?> WIB
                                                    </span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php else: ?>
                                        <p class="text-xs text-[#5C5B57] italic">Jadwal praktik belum diatur.</p>
                                    <?php endif; ?>
                                </div>

                                <!-- Transparent Pricing Summary (Finding #2) -->
                                <div class="bg-[#EDF4FC]/70 border border-[#BFDBFE]/80 rounded-[14px] px-3.5 py-2.5 mb-4">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-xs font-semibold text-[#4A4A48]">Total Biaya</span>
                                        <span class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($totalFee) ?></span>
                                    </div>
                                    <p class="text-[11px] text-[#5C5B57] mt-0.5 tabular-nums">
                                        Tarif <?= format_rupiah($baseFee) ?> + biaya admin <?= format_rupiah($adminFee) ?>
                                    </p>
                                </div>

                                <!-- CTA Button -->
                                <?php if ($isOnline): ?>
                                    <button type="button"
                                        onclick="openBookingModal(<?= (int) $doctor['id'] ?>, <?= htmlspecialchars(json_encode($docName), ENT_QUOTES, 'UTF-8') ?>, <?= $baseFee ?>)"
                                        class="w-full min-h-[44px] py-2.5 px-4 bg-[#003E7E] text-[#FFFFFF] rounded-[14px] text-sm font-bold hover:bg-[#002855] transition-colors shadow-sm">
                                        Konsultasi Sekarang
                                    </button>
                                <?php else: ?>
                                    <button type="button" disabled
                                        class="w-full min-h-[44px] py-2.5 px-4 bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6] rounded-[14px] text-sm font-semibold cursor-not-allowed">
                                        Sedang Tidak Tersedia
                                    </button>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>

                    <div id="no-doctor-match" class="hidden col-span-full bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#111111] font-bold text-sm">Dokter dengan kriteria tersebut tidak ditemukan.</p>
                        <p class="text-xs text-[#5C5B57] mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                        <button type="button" onclick="resetDoctorFilter()" class="mt-4 inline-flex items-center justify-center min-h-[40px] px-4 py-2 rounded-[12px] text-xs font-bold text-[#003E7E] bg-[#EDF4FC] hover:bg-[#dbeafe] transition-colors">
                            Tampilkan Semua Dokter
                        </button>
                    </div>
                <?php else: ?>
                    <div class="col-span-full bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#4A4A48] font-medium">Tidak ada dokter terverifikasi yang tersedia saat ini.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<!-- Booking Modal -->
<div id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title"
     class="fixed inset-0 z-[60] hidden flex items-end sm:items-center justify-center bg-[#001A38]/50 backdrop-blur-sm transition-opacity">
    <div class="bg-[#FFFFFF] w-full sm:w-[460px] max-h-[92vh] flex flex-col rounded-t-[28px] sm:rounded-[24px] overflow-hidden transform translate-y-full transition-transform duration-300 shadow-2xl border border-[#D3CEC6]" id="booking-modal-content">
        <!-- Mobile drag indicator -->
        <div class="w-full flex justify-center pt-3 pb-1 sm:hidden" aria-hidden="true">
            <div class="w-12 h-1.5 bg-[#D3CEC6] rounded-full"></div>
        </div>

        <div class="px-6 py-4 border-b border-[#E7E2DA] flex items-center justify-between sticky top-0 bg-[#FFFFFF] z-10">
            <h2 id="booking-modal-title" class="text-lg font-extrabold text-[#111111]">Buat Jadwal Konsultasi</h2>
            <button type="button" onclick="closeBookingModal()" aria-label="Tutup dialog jadwal konsultasi"
                class="w-10 h-10 flex items-center justify-center rounded-full bg-[#F5F1EC] text-[#4A4A48] hover:bg-[#EBE7E1] transition-colors">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 overflow-y-auto flex-1">
            <form action="<?= base_url('patient/book_appointment') ?>" method="POST" class="flex flex-col space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="doctor_id" id="modal-doctor-id" value="">

                <div class="bg-[#F5F1EC] p-3.5 rounded-[16px] flex items-center border border-[#E7E2DA]">
                    <div class="w-11 h-11 bg-[#FFFFFF] rounded-[14px] flex items-center justify-center mr-3 shadow-sm border border-[#E7E2DA]">
                        <svg class="w-5 h-5 text-[#003E7E]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#5C5B57]">Dokter Pilihan</p>
                        <p class="text-sm font-bold text-[#003E7E]" id="modal-doctor-name">-</p>
                    </div>
                </div>

                <div>
                    <label for="family_member_id" class="block text-xs font-bold text-[#111111] mb-1.5">Pasien Konsultasi</label>
                    <select name="family_member_id" id="family_member_id"
                        class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm text-[#111111]">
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
                        <label for="appointment_date" class="block text-xs font-bold text-[#111111] mb-1.5">Tanggal Konsultasi</label>
                        <input type="date" name="appointment_date" id="appointment_date" required min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm text-[#111111]">
                    </div>
                    <div>
                        <label for="time_slot" class="block text-xs font-bold text-[#111111] mb-1.5">Jam Praktik (24 Jam WIB)</label>
                        <select name="time_slot" id="time_slot" required
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm text-[#111111] font-mono-data">
                            <?php foreach ($timeOptions as $slot): ?>
                                <option value="<?= $slot ?>" <?= $slot === '09:00' ? 'selected' : '' ?>><?= $slot ?> WIB</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Quick Time Slot Chips -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <p class="text-xs font-semibold text-[#5C5B57]">Pilihan Jam Cepat (WIB):</p>
                        <p id="booked-slot-hint" class="hidden text-[11px] font-semibold text-amber-800">Slot tercoret sudah terisi</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <?php foreach (['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '19:00', '20:00'] as $slot): ?>
                            <button type="button" data-slot="<?= $slot ?>" onclick="selectTimeChip(this, '<?= $slot ?>')"
                                class="time-chip min-h-[36px] px-3 py-1.5 text-xs font-mono-data font-semibold rounded-[10px] border border-[#D3CEC6] bg-[#F5F1EC] text-[#111111] hover:border-[#003E7E] transition-colors <?= $slot === '09:00' ? 'active' : '' ?>">
                                <?= $slot ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label for="reason" class="block text-xs font-bold text-[#111111] mb-1.5">Keluhan Utama <span class="text-red-600">*</span></label>
                    <textarea name="reason" id="reason" rows="3" required
                        placeholder="Ceritakan secara singkat gejala atau keluhan yang dirasakan..."
                        class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-3 text-sm text-[#111111] resize-none"></textarea>
                </div>

                <!-- Transparent Cost Breakdown (Finding #2) -->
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

                    <button type="submit"
                        class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm flex justify-center items-center">
                        Lanjut ke Pembayaran
                        <svg class="w-4 h-4 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const ADMIN_FEE = <?= (int) $adminFee ?>;
const BOOKED_SLOTS = <?= json_encode($booked_slots ?? [], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
let activeSpec = 'all';

function refreshBookedSlots() {
    const docId = String(document.getElementById('modal-doctor-id')?.value || '');
    const dateVal = String(document.getElementById('appointment_date')?.value || '');
    const taken = (BOOKED_SLOTS[docId] && BOOKED_SLOTS[docId][dateVal]) ? BOOKED_SLOTS[docId][dateVal] : [];
    const takenSet = new Set(taken);

    const select = document.getElementById('time_slot');
    let firstAvailable = null;
    if (select) {
        Array.from(select.options).forEach(opt => {
            const val = opt.value;
            const isTaken = takenSet.has(val);
            opt.disabled = isTaken;
            opt.textContent = isTaken ? `${val} WIB (Sudah Terisi)` : `${val} WIB`;
            if (!isTaken && firstAvailable === null) firstAvailable = val;
        });
        if (takenSet.has(select.value) && firstAvailable !== null) {
            select.value = firstAvailable;
        }
    }

    document.querySelectorAll('.time-chip').forEach(chip => {
        const slot = chip.getAttribute('data-slot') || chip.textContent.trim();
        const isTaken = takenSet.has(slot);
        chip.disabled = isTaken;
        chip.title = isTaken ? 'Slot ini sudah terisi' : `Pilih pukul ${slot} WIB`;
        chip.classList.toggle('opacity-45', isTaken);
        chip.classList.toggle('line-through', isTaken);
        chip.classList.toggle('cursor-not-allowed', isTaken);
        chip.classList.toggle('active', !isTaken && select && select.value === slot);
    });

    const hint = document.getElementById('booked-slot-hint');
    if (hint) hint.classList.toggle('hidden', takenSet.size === 0);
}

function formatRupiahJs(num) {
    return 'Rp' + new Intl.NumberFormat('id-ID').format(num);
}

function filterDoctors() {
    const query = (document.getElementById('doctor-search')?.value || '').toLowerCase().trim();
    const cards = document.querySelectorAll('.doctor-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        const spec = card.getAttribute('data-spec') || '';
        const matchSpec = (activeSpec === 'all') || spec === activeSpec || spec.includes(activeSpec);
        const matchQuery = !query || name.includes(query) || spec.includes(query);

        if (matchSpec && matchQuery) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });

    const noMatch = document.getElementById('no-doctor-match');
    if (noMatch) {
        noMatch.classList.toggle('hidden', visibleCount > 0);
    }
}

function setActivePill(selectedBtn) {
    document.querySelectorAll('.spec-pill').forEach(btn => {
        const isSelected = btn === selectedBtn;
        btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        btn.className = isSelected
            ? 'spec-pill flex-shrink-0 min-h-[38px] px-4 py-1.5 bg-[#003E7E] text-[#FFFFFF] rounded-full text-xs font-bold shadow-sm transition-all'
            : 'spec-pill flex-shrink-0 min-h-[38px] px-4 py-1.5 bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] rounded-full text-xs font-semibold hover:bg-[#EBE7E1] transition-all';
    });
}

function resetDoctorFilter() {
    activeSpec = 'all';
    const search = document.getElementById('doctor-search');
    if (search) search.value = '';
    const allPill = document.querySelector('.spec-pill[data-spec="all"]');
    if (allPill) setActivePill(allPill);
    filterDoctors();
}

function selectTimeChip(btn, time) {
    if (btn.disabled) return;
    const select = document.getElementById('time_slot');
    if (select) select.value = time;
    document.querySelectorAll('.time-chip').forEach(chip => chip.classList.remove('active'));
    btn.classList.add('active');
}

function openBookingModal(doctorId, doctorName, baseFee) {
    document.getElementById('modal-doctor-id').value = doctorId;
    document.getElementById('modal-doctor-name').textContent = doctorName;
    document.getElementById('modal-base-fee').textContent = formatRupiahJs(baseFee);
    document.getElementById('modal-total-fee').textContent = formatRupiahJs(Number(baseFee) + ADMIN_FEE);
    refreshBookedSlots();

    const modal = document.getElementById('booking-modal');
    const content = document.getElementById('booking-modal-content');
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('translate-y-full');
        document.getElementById('appointment_date')?.focus();
    }, 10);
}

function closeBookingModal() {
    const modal = document.getElementById('booking-modal');
    const content = document.getElementById('booking-modal-content');
    content.classList.add('translate-y-full');
    setTimeout(() => {
        modal.classList.add('hidden');
        document.getElementById('reason').value = '';
    }, 260);
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('doctor-search');
    if (searchInput) {
        searchInput.addEventListener('input', filterDoctors);
        if (searchInput.value.trim() !== '') filterDoctors();
    }

    document.querySelectorAll('.spec-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            activeSpec = this.getAttribute('data-spec');
            setActivePill(this);
            filterDoctors();
        });
    });

    const dateInput = document.getElementById('appointment_date');
    if (dateInput) {
        dateInput.addEventListener('change', refreshBookedSlots);
    }

    const timeSelect = document.getElementById('time_slot');
    if (timeSelect) {
        timeSelect.addEventListener('change', function() {
            document.querySelectorAll('.time-chip').forEach(chip => {
                const slot = chip.getAttribute('data-slot') || chip.textContent.trim();
                chip.classList.toggle('active', !chip.disabled && slot === this.value);
            });
        });
    }

    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeBookingModal();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeBookingModal();
        }
    });
});
</script>

<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
