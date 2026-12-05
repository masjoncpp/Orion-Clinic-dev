<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="patient-history-screen" class="flex flex-col h-full bg-[#F5F1EC] w-full">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('doctor/patients') ?>" aria-label="Kembali ke Daftar Pasien"
            class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Riwayat Medis Pasien</h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 mx-auto w-full max-w-2xl">
        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card mb-6" aria-labelledby="patient-info-heading">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 <?= ($patient['gender'] ?? '') === 'female' ? 'bg-[#E8F7F6] text-[#0E6F69]' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-full flex items-center justify-center mr-4 text-lg font-extrabold flex-shrink-0" aria-hidden="true">
                    <?= esc(mb_strtoupper(mb_substr($patient['name'] ?? 'P', 0, 1))) ?>
                </div>
                <div class="min-w-0">
                    <h2 id="patient-info-heading" class="text-lg font-extrabold text-[#111111] truncate"><?= esc($patient['name']) ?></h2>
                    <p class="text-sm text-[#4A4A48]">
                        <?= esc(gender_label($patient['gender'] ?? '')) ?><?= !empty($patient['date_of_birth']) ? ', ' . date_diff(date_create($patient['date_of_birth']), date_create('today'))->y . ' Tahun' : '' ?>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-[#E7E2DA]">
                <div class="min-w-0">
                    <p class="text-xs text-[#5C5B57] mb-0.5">Email</p>
                    <p class="text-sm font-semibold text-[#111111] break-words"><?= esc($patient['email'] ?: '-') ?></p>
                </div>
                <div>
                    <p class="text-xs text-[#5C5B57] mb-0.5">Nomor Telepon</p>
                    <p class="font-mono-data text-sm font-semibold text-[#111111]"><?= esc($patient['phone'] ?: '-') ?></p>
                </div>
                <?php if (!empty($patient['allergies'])): ?>
                <div class="sm:col-span-2">
                    <p class="text-xs font-bold text-[#B91C1C] mb-1">Riwayat Alergi</p>
                    <p class="text-sm font-semibold text-[#B91C1C] bg-red-50 border border-red-200 p-3 rounded-[12px] break-words"><?= esc($patient['allergies']) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($patient['pre_existing_conditions'])): ?>
                <div class="sm:col-span-2">
                    <p class="text-xs font-bold text-[#5C5B57] mb-1">Kondisi Medis Sebelumnya</p>
                    <p class="text-sm font-medium text-[#111111] bg-[#F9F8F6] border border-[#E7E2DA] p-3 rounded-[12px] break-words"><?= esc($patient['pre_existing_conditions']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <section aria-labelledby="patient-visits-heading">
            <h2 id="patient-visits-heading" class="font-bold text-[#111111] text-base sm:text-lg mb-3.5 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-emerald-600 rounded-full" aria-hidden="true"></span>
                Riwayat Kunjungan Selesai
            </h2>

            <?php if (empty($history)): ?>
                <div class="bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                    <p class="text-[#111111] font-bold text-sm">Belum ada riwayat konsultasi medis yang selesai bersama Anda.</p>
                    <a href="<?= base_url('doctor/consultation') ?>" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white font-bold text-sm transition-colors">
                        Lihat Jadwal Konsultasi
                    </a>
                </div>
            <?php else: ?>
                <div class="space-y-4">
                    <?php foreach ($history as $h):
                        $hasVitals = !empty($h['blood_pressure']) || !empty($h['weight']) || !empty($h['height']);
                        $hasSummary = !empty($h['medical_summary']);
                    ?>
                        <article class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover">
                            <div class="flex flex-wrap justify-between items-start gap-2 mb-3">
                                <div>
                                    <p class="text-sm font-bold text-[#111111]"><?= format_tanggal_id($h['appointment_date']) ?></p>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_waktu_wib($h['time_slot']) ?></p>
                                </div>
                                <?= statusBadge($h['status'] ?? 'completed') ?>
                            </div>

                            <div class="bg-[#F9F8F6] p-3.5 rounded-[16px] border border-[#E7E2DA] mb-4 space-y-2.5">
                                <div>
                                    <p class="text-xs text-[#5C5B57] mb-1">Keluhan Utama:</p>
                                    <p class="text-sm font-medium text-[#111111] break-words"><?= esc($h['reason']) ?></p>
                                </div>
                                <?php if (!empty($h['diagnosis'])): ?>
                                    <div>
                                        <p class="text-xs text-[#5C5B57] mb-1">Diagnosis:</p>
                                        <p class="text-sm font-bold text-[#003E7E] break-words"><?= esc($h['diagnosis']) ?></p>
                                    </div>
                                <?php endif; ?>
                                <?php if ($hasVitals || $hasSummary): ?>
                                    <div class="pt-2.5 border-t border-[#E7E2DA] space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2 text-xs font-mono-data text-[#111111]">
                                            <span class="font-sans font-bold text-[#0E6F69]">Rekam Medis:</span>
                                            <?php if (!empty($h['blood_pressure'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2.5 py-0.5 rounded-[12px]">TD <?= esc($h['blood_pressure']) ?> mmHg</span>
                                            <?php endif; ?>
                                            <?php if (!empty($h['weight'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2.5 py-0.5 rounded-[12px]">BB <?= esc($h['weight']) ?> kg</span>
                                            <?php endif; ?>
                                            <?php if (!empty($h['height'])): ?>
                                                <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2.5 py-0.5 rounded-[12px]">TB <?= esc($h['height']) ?> cm</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($hasSummary): ?>
                                            <p class="text-xs text-[#4A4A48] leading-relaxed break-words"><?= esc($h['medical_summary']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <a href="<?= base_url('doctor/historyDetail?id=' . (int) $h['id']) ?>"
                                class="inline-flex items-center justify-center min-h-[44px] text-sm w-full bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] rounded-[12px] font-bold hover:bg-[#dbeafe] transition-colors">
                                Lihat Detail Konsultasi
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
