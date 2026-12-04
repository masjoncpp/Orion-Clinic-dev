<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="patient-history-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in w-full">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('doctor/patients') ?>" aria-label="Kembali ke Daftar Pasien"
            class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Riwayat Medis Pasien</h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 mx-auto w-full max-w-4xl">
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-6">
            <div class="flex items-center mb-4">
                <div class="w-14 h-14 <?= ($patient['gender'] ?? '') === 'female' ? 'bg-pink-50 text-pink-700' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-[18px] flex items-center justify-center mr-4 text-lg font-extrabold flex-shrink-0">
                    <?= esc(mb_strtoupper(mb_substr($patient['name'] ?? 'P', 0, 1))) ?>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-[#111111]"><?= esc($patient['name']) ?></h2>
                    <p class="text-sm text-[#4A4A48]">
                        <?= esc(gender_label($patient['gender'] ?? '')) ?><?= !empty($patient['date_of_birth']) ? ', ' . date_diff(date_create($patient['date_of_birth']), date_create('today'))->y . ' Tahun' : '' ?>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-[#E7E2DA]">
                <div>
                    <p class="text-xs text-[#5C5B57] mb-0.5">Email</p>
                    <p class="text-sm font-semibold text-[#111111]"><?= esc($patient['email']) ?></p>
                </div>
                <div>
                    <p class="text-xs text-[#5C5B57] mb-0.5">Nomor Telepon</p>
                    <p class="font-mono-data text-sm font-semibold text-[#111111]"><?= esc($patient['phone']) ?></p>
                </div>
                <?php if (!empty($patient['allergies'])): ?>
                <div class="sm:col-span-2">
                    <p class="text-xs font-bold text-[#B91C1C] mb-1">Riwayat Alergi</p>
                    <p class="text-sm font-semibold text-[#B91C1C] bg-red-50 border border-red-200 p-3 rounded-[12px]"><?= esc($patient['allergies']) ?></p>
                </div>
                <?php endif; ?>
                <?php if (!empty($patient['pre_existing_conditions'])): ?>
                <div class="sm:col-span-2">
                    <p class="text-xs font-bold text-[#5C5B57] mb-1">Kondisi Medis Sebelumnya</p>
                    <p class="text-sm font-medium text-[#111111] bg-[#F9F8F6] border border-[#E7E2DA] p-3 rounded-[12px]"><?= esc($patient['pre_existing_conditions']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <h3 class="font-extrabold text-[#111111] text-base mb-3.5 flex items-center gap-2">
            <span class="w-2.5 h-2.5 bg-emerald-600 rounded-full" aria-hidden="true"></span>
            Riwayat Kunjungan Selesai
        </h3>

        <?php if (empty($history)): ?>
            <div class="bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                <p class="text-[#5C5B57] text-sm">Belum ada riwayat konsultasi medis yang selesai bersama Anda.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($history as $h): ?>
                    <article class="bg-[#FFFFFF] rounded-[20px] p-5 border border-[#E7E2DA] shadow-sm card-hover">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <p class="text-sm font-bold text-[#111111]"><?= format_tanggal_id($h['appointment_date']) ?></p>
                                <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_waktu_wib($h['time_slot']) ?></p>
                            </div>
                            <span class="text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-full">Selesai</span>
                        </div>

                        <div class="bg-[#F9F8F6] p-3.5 rounded-[14px] border border-[#E7E2DA] mb-4">
                            <p class="text-xs text-[#5C5B57] mb-1">Keluhan Utama:</p>
                            <p class="text-sm font-medium text-[#111111]"><?= esc($h['reason']) ?></p>
                            <?php if (!empty($h['diagnosis'])): ?>
                                <p class="text-xs text-[#5C5B57] mt-3 mb-1">Diagnosis:</p>
                                <p class="text-sm font-bold text-[#003E7E]"><?= esc($h['diagnosis']) ?></p>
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
    </div>
</div>
<?= $this->endSection() ?>
