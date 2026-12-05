<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$hours24 = [];
for ($h = 8; $h <= 17; $h++) {
    $hours24[] = sprintf('%02d:00', $h);
    if ($h < 17) {
        $hours24[] = sprintf('%02d:30', $h);
    }
}
?>
<div id="schedule-screen" class="flex flex-col h-full bg-[#F5F1EC] relative">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('doctor/profile') ?>" aria-label="Kembali ke Profil Dokter"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div>
                <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Atur Jadwal Praktik</h1>
                <p class="text-xs text-[#5C5B57] hidden sm:block">Jam operasional klinik Senin–Jumat, 08:00–17:00 WIB (format 24 jam)</p>
            </div>
        </header>

        <div class="p-4 sm:p-6 max-w-2xl mx-auto">
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <div class="bg-[#FFFFFF] rounded-[24px] p-5 md:p-7 orion-card">
                <form id="doctor-schedule-form" action="<?= base_url('doctor/updateSchedule') ?>" method="POST" novalidate>
                    <?= csrf_field() ?>
                    <div class="space-y-3.5">
                        <?php foreach ($days as $day):
                            $isActive = isset($scheduleMap[$day]);
                            $start = $isActive ? date('H:i', strtotime($scheduleMap[$day]['start_time'])) : '08:00';
                            $end = $isActive ? date('H:i', strtotime($scheduleMap[$day]['end_time'])) : '16:00';
                            $startOptions = in_array($start, $hours24, true) ? $hours24 : array_merge([$start], $hours24);
                            $endOptions   = in_array($end, $hours24, true) ? $hours24 : array_merge([$end], $hours24);
                        ?>
                        <div class="p-4 rounded-[16px] <?= $isActive ? 'bg-[#F9F8F6] border border-[#D3CEC6]' : 'bg-[#FFFFFF] border border-[#E7E2DA]' ?> transition-colors schedule-row" data-day="<?= esc($day) ?>">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="sm:w-1/3">
                                    <label for="toggle-<?= esc($day) ?>" class="inline-flex items-center gap-3.5 min-h-[44px] cursor-pointer">
                                        <span class="relative inline-flex items-center flex-shrink-0">
                                            <input type="checkbox" role="switch" aria-checked="<?= $isActive ? 'true' : 'false' ?>" id="toggle-<?= esc($day) ?>" name="active_days[]" value="<?= esc($day) ?>"
                                                class="sr-only peer day-toggle" <?= $isActive ? 'checked' : '' ?>>
                                            <span class="w-11 h-6 bg-[#8C8A84] rounded-full peer peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] peer-focus-visible:ring-offset-2 peer-checked:bg-[#003E7E] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></span>
                                        </span>
                                        <span class="font-bold text-sm <?= $isActive ? 'text-[#111111]' : 'text-[#5C5B57]' ?> day-label">
                                            <?= esc($day) ?>
                                        </span>
                                    </label>
                                </div>

                                <div class="flex items-center gap-2 sm:w-2/3 time-inputs <?= $isActive ? '' : 'opacity-60' ?>">
                                    <div class="flex-1">
                                        <label for="start-<?= esc($day) ?>" class="sr-only">Jam mulai hari <?= esc($day) ?></label>
                                        <select id="start-<?= esc($day) ?>" name="start_time[<?= esc($day) ?>]" <?= $isActive ? 'required' : 'disabled' ?>
                                            class="start-select w-full min-h-[44px] bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-sm text-[#111111] font-mono-data font-semibold">
                                            <?php foreach ($startOptions as $opt): ?>
                                                <option value="<?= esc($opt) ?>" <?= $opt === $start ? 'selected' : '' ?>><?= esc($opt) ?> WIB</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <span class="text-[#5C5B57] font-bold text-sm" aria-hidden="true">&ndash;</span>
                                    <div class="flex-1">
                                        <label for="end-<?= esc($day) ?>" class="sr-only">Jam selesai hari <?= esc($day) ?></label>
                                        <select id="end-<?= esc($day) ?>" name="end_time[<?= esc($day) ?>]" <?= $isActive ? 'required' : 'disabled' ?>
                                            class="end-select w-full min-h-[44px] bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-sm text-[#111111] font-mono-data font-semibold">
                                            <?php foreach ($endOptions as $opt): ?>
                                                <option value="<?= esc($opt) ?>" <?= $opt === $end ? 'selected' : '' ?>><?= esc($opt) ?> WIB</option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <p class="row-error hidden text-xs font-semibold text-[#B91C1C] mt-2" role="alert"></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-7">
                        <button id="save-schedule-btn" type="submit" class="w-full min-h-[48px] btn-primary px-8 py-3 rounded-[16px] font-bold text-sm flex items-center justify-center">
                            Simpan Jadwal Praktik
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-5 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[24px] p-5 flex items-start gap-3.5">
                <div class="w-10 h-10 bg-[#FFFFFF] text-[#003E7E] rounded-full flex items-center justify-center flex-shrink-0 border border-[#BFDBFE]">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-[#003E7E] text-sm mb-1">Informasi Penjadwalan</h2>
                    <p class="text-xs sm:text-sm text-[#4A4A48] leading-relaxed">
                        Jadwal yang Anda aktifkan ditampilkan pada kartu dokter di halaman pasien. Pasien hanya dapat memesan di dalam hari dan jam praktik WIB yang aktif.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.day-toggle').forEach(function(toggle) {
        toggle.addEventListener('change', function() {
            var row = this.closest('.schedule-row');
            var timeInputs = row.querySelector('.time-inputs');
            var label = row.querySelector('.day-label');
            var selects = timeInputs.querySelectorAll('select');
            var errEl = row.querySelector('.row-error');

            this.setAttribute('aria-checked', this.checked ? 'true' : 'false');

            if (this.checked) {
                row.classList.add('bg-[#F9F8F6]', 'border-[#D3CEC6]');
                row.classList.remove('bg-[#FFFFFF]', 'border-[#E7E2DA]');
                timeInputs.classList.remove('opacity-60');
                label.classList.add('text-[#111111]');
                label.classList.remove('text-[#5C5B57]');
                selects.forEach(function(s) {
                    s.disabled = false;
                    s.setAttribute('required', 'required');
                });
            } else {
                row.classList.remove('bg-[#F9F8F6]', 'border-[#D3CEC6]');
                row.classList.add('bg-[#FFFFFF]', 'border-[#E7E2DA]');
                timeInputs.classList.add('opacity-60');
                label.classList.remove('text-[#111111]');
                label.classList.add('text-[#5C5B57]');
                selects.forEach(function(s) {
                    s.disabled = true;
                    s.removeAttribute('required');
                });
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
            }
        });
    });

    var form = document.getElementById('doctor-schedule-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            var valid = true;
            var firstBadSelect = null;
            document.querySelectorAll('.schedule-row').forEach(function(row) {
                var toggle = row.querySelector('.day-toggle');
                var errEl = row.querySelector('.row-error');
                var startSel = row.querySelector('.start-select');
                var endSel = row.querySelector('.end-select');
                if (!toggle || !toggle.checked) {
                    if (errEl) errEl.classList.add('hidden');
                    return;
                }
                if (startSel.value >= endSel.value) {
                    valid = false;
                    if (errEl) {
                        errEl.textContent = 'Jam selesai hari ' + row.getAttribute('data-day') + ' harus lebih akhir daripada jam mulai.';
                        errEl.classList.remove('hidden');
                    }
                    if (!firstBadSelect) firstBadSelect = endSel;
                } else if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
            });

            if (!valid) {
                e.preventDefault();
                if (firstBadSelect) firstBadSelect.focus();
                return;
            }
            var btn = document.getElementById('save-schedule-btn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }
        });
    }
});
</script>

<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
