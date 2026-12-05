<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="consultation-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative">
    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('doctor') ?>" aria-label="Kembali ke Dashboard"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center md:hidden flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Jadwal Konsultasi</h1>
        </header>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-7">
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Pending Section -->
            <?php if (!empty($pending_appointments)): ?>
            <section aria-labelledby="pending-heading">
                <h2 id="pending-heading" class="font-bold text-[#111111] text-base sm:text-lg mb-3.5 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-amber-600 rounded-full" aria-hidden="true"></span>
                    Permintaan Menunggu Konfirmasi (<?= count($pending_appointments) ?>)
                </h2>
                <div class="space-y-3.5">
                    <?php foreach ($pending_appointments as $apt):
                        $schedText = format_tanggal_id($apt['appointment_date']) . ' pukul ' . format_waktu_wib($apt['time_slot']);
                    ?>
                        <article class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 border border-amber-200 flex flex-col md:flex-row md:items-center justify-between gap-4 orion-card">
                            <div class="flex items-start sm:items-center min-w-0">
                                <div class="w-11 h-11 bg-amber-50 text-amber-800 rounded-full flex items-center justify-center mr-3.5 font-extrabold flex-shrink-0" aria-hidden="true">
                                    <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-[#111111] text-[15px]"><?= esc($apt['patient_name']) ?></h3>
                                    <p class="text-xs sm:text-sm text-[#4A4A48] mt-1 break-words"><strong class="text-[#111111]">Keluhan:</strong> <?= esc($apt['reason']) ?></p>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-1"><?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 w-full md:w-auto flex-shrink-0">
                                <form action="<?= base_url('doctor/reject_appointment') ?>" method="POST" class="form-reject flex-1 md:flex-initial">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="appointment_id" value="<?= (int) $apt['id'] ?>">
                                    <button type="button" data-patient="<?= esc($apt['patient_name']) ?>" data-schedule="<?= esc($schedText) ?>"
                                        class="btn-reject w-full min-h-[44px] bg-red-50 text-[#B91C1C] border border-red-200 text-sm px-4 py-2 rounded-[12px] font-bold hover:bg-red-100 transition-colors">
                                        Tolak
                                    </button>
                                </form>
                                <form action="<?= base_url('doctor/accept_appointment') ?>" method="POST" class="form-accept flex-1 md:flex-initial">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="appointment_id" value="<?= (int) $apt['id'] ?>">
                                    <button type="button" data-patient="<?= esc($apt['patient_name']) ?>" data-schedule="<?= esc($schedText) ?>"
                                        class="btn-accept w-full min-h-[44px] bg-[#003E7E] text-[#FFFFFF] text-sm px-5 py-2 rounded-[12px] font-bold hover:bg-[#002855] transition-colors">
                                        Terima
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Active / Today Section -->
            <section aria-labelledby="today-heading">
                <h2 id="today-heading" class="font-bold text-[#111111] text-base sm:text-lg mb-3.5 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-[#003E7E] rounded-full" aria-hidden="true"></span>
                    Jadwal Aktif &amp; Hari Ini
                </h2>
                <?php if (empty($today_appointments)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#111111] font-bold text-sm">Tidak ada jadwal aktif hari ini.</p>
                        <p class="text-[#5C5B57] text-xs mt-1">Pastikan jadwal praktik mingguan Anda sudah aktif agar pasien dapat memesan.</p>
                        <a href="<?= base_url('doctor/schedules') ?>" class="mt-3 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[16px] bg-[#EDF4FC] text-[#003E7E] text-xs font-bold hover:bg-[#dbeafe]">
                            Atur Jadwal Praktik
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-3.5">
                        <?php foreach ($today_appointments as $apt): ?>
                            <article class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-hover">
                                <div class="flex items-start sm:items-center min-w-0">
                                    <div class="w-11 h-11 bg-[#EDF4FC] text-[#003E7E] rounded-full flex items-center justify-center mr-3.5 font-extrabold flex-shrink-0" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-bold text-[#111111] text-[15px]"><?= esc($apt['patient_name']) ?></h3>
                                            <?= statusBadge($apt['status'] ?? '') ?>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#4A4A48] mt-1 break-words"><?= esc($apt['reason']) ?></p>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-1"><?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?></p>
                                    </div>
                                </div>
                                <?php if ($apt['status'] === 'confirmed'): ?>
                                    <a href="<?= base_url('doctor/chat?id=' . (int) $apt['id']) ?>"
                                        class="inline-flex items-center justify-center min-h-[44px] bg-[#003E7E] text-[#FFFFFF] text-sm px-5 py-2.5 rounded-[16px] font-bold hover:bg-[#002855] transition-colors flex-shrink-0">
                                        Masuk Chat
                                    </a>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Upcoming Section -->
            <section aria-labelledby="upcoming-sec-heading">
                <h2 id="upcoming-sec-heading" class="font-bold text-[#111111] text-base sm:text-lg mb-3.5 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-[#0E6F69] rounded-full" aria-hidden="true"></span>
                    Jadwal Mendatang
                </h2>
                <?php if (empty($upcoming_appointments)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#5C5B57] text-sm">Belum ada jadwal konsultasi untuk hari mendatang.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($upcoming_appointments as $apt): ?>
                            <article class="bg-[#FFFFFF] rounded-[24px] p-4 border border-[#E7E2DA] flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center min-w-0">
                                    <div class="w-11 h-11 bg-[#E8F7F6] text-[#0E6F69] rounded-full flex items-center justify-center mr-3 font-extrabold flex-shrink-0" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-bold text-[#111111] text-[15px] truncate"><?= esc($apt['patient_name']) ?></h3>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?></p>
                                    </div>
                                </div>
                                <?= statusBadge($apt['status'] ?? '') ?>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Completed Section -->
            <section aria-labelledby="completed-heading">
                <h2 id="completed-heading" class="font-bold text-[#111111] text-base sm:text-lg mb-3.5 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-emerald-600 rounded-full" aria-hidden="true"></span>
                    Selesai
                </h2>
                <?php if (empty($completed_appointments)): ?>
                    <div class="bg-[#FFFFFF] rounded-[24px] p-6 text-center border border-dashed border-[#D3CEC6]">
                        <p class="text-[#5C5B57] text-sm">Belum ada riwayat konsultasi selesai.</p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($completed_appointments as $apt): ?>
                            <a href="<?= base_url('doctor/historyDetail?id=' . (int) $apt['id']) ?>"
                                class="bg-[#FFFFFF] rounded-[24px] p-4 border border-[#E7E2DA] flex items-center justify-between gap-3 card-hover">
                                <div class="flex items-center min-w-0">
                                    <div class="w-11 h-11 bg-emerald-50 text-emerald-800 rounded-full flex items-center justify-center mr-3 font-extrabold flex-shrink-0" aria-hidden="true">
                                        <?= esc(mb_strtoupper(mb_substr($apt['patient_name'], 0, 1))) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-bold text-[#111111] text-[15px] truncate"><?= esc($apt['patient_name']) ?></h3>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_tanggal_id($apt['appointment_date']) ?> &bull; <?= format_waktu_wib($apt['time_slot']) ?></p>
                                    </div>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-[#003E7E] flex-shrink-0">Lihat Detail</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>
<?= $this->include('components/bottom_nav') ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-reject').forEach(function(button) {
        button.addEventListener('click', function() {
            var patientName = this.getAttribute('data-patient') || 'pasien ini';
            var schedule = this.getAttribute('data-schedule') || '';
            var form = this.closest('form');
            orionConfirm({
                title: 'Tolak Permintaan Konsultasi?',
                text: 'Permintaan konsultasi dari ' + patientName + (schedule ? ' pada ' + schedule : '') + ' akan dibatalkan dan pasien menerima notifikasi.',
                confirmText: 'Ya, Tolak',
                cancelText: 'Batal',
                danger: true
            }, function() {
                if (form) form.submit();
            });
        });
    });

    document.querySelectorAll('.btn-accept').forEach(function(button) {
        button.addEventListener('click', function() {
            var patientName = this.getAttribute('data-patient') || 'pasien ini';
            var schedule = this.getAttribute('data-schedule') || '';
            var form = this.closest('form');
            orionConfirm({
                title: 'Terima Permintaan Konsultasi?',
                text: 'Jadwal konsultasi bersama ' + patientName + (schedule ? ' pada ' + schedule : '') + ' akan dikonfirmasi dan ruang chat segera dibuka.',
                confirmText: 'Ya, Terima',
                cancelText: 'Batal',
                danger: false
            }, function() {
                if (form) form.submit();
            });
        });
    });
});
</script>
<?= $this->endSection() ?>
