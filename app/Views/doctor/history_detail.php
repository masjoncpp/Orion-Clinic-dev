<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $statusMeta = appointment_status_meta($appointment['status'] ?? ''); ?>
<div id="history-detail-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in w-full">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between sticky top-0 z-10 no-print">
        <div class="flex items-center">
            <a href="<?= base_url('doctor/consultation') ?>" aria-label="Kembali ke Jadwal Konsultasi"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Detail Riwayat Pasien</h1>
        </div>
        <button type="button" onclick="window.print()" class="min-h-[40px] flex items-center gap-1.5 px-3.5 py-2 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white rounded-[12px] transition-colors text-xs font-bold">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak
        </button>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 mx-auto w-full max-w-4xl print-container">
        <div class="hidden print-only mb-6 pb-4 border-b-2 border-[#003E7E]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-extrabold text-[#003E7E]">ORION CLINIC TELEMEDISIN</h2>
                    <p class="text-xs text-[#4A4A48]">Ringkasan Rekam Medis Pasien &bull; ID #<?= (int) $appointment['id'] ?></p>
                </div>
                <p class="font-mono-data text-xs text-[#5C5B57]"><?= format_datetime_wib(date('Y-m-d H:i:s')) ?></p>
            </div>
        </div>

        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-800 rounded-[16px] flex items-center justify-center mr-3.5 font-extrabold text-lg">
                        <?= esc(mb_strtoupper(mb_substr($appointment['patient_name'], 0, 1))) ?>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-[#111111]"><?= esc($appointment['patient_name']) ?></h2>
                        <p class="text-sm text-[#4A4A48]"><?= esc(gender_label($appointment['gender'] ?? '')) ?></p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-full <?= $statusMeta['class'] ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                    <?= esc($statusMeta['label']) ?>
                </span>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-[#E7E2DA]">
                <div>
                    <p class="text-xs text-[#5C5B57] mb-1">Tanggal Konsultasi</p>
                    <p class="text-sm font-bold text-[#111111]"><?= format_tanggal_id($appointment['appointment_date'], true) ?></p>
                </div>
                <div>
                    <p class="text-xs text-[#5C5B57] mb-1">Waktu</p>
                    <p class="font-mono-data text-sm font-bold text-[#111111]"><?= format_waktu_wib($appointment['time_slot']) ?></p>
                </div>
                <div class="col-span-2">
                    <p class="text-xs text-[#5C5B57] mb-1">Keluhan Awal Pasien</p>
                    <p class="text-sm font-medium text-[#111111]"><?= esc($appointment['reason']) ?></p>
                </div>
            </div>
        </section>

        <?php if ($consultation && !empty($consultation['diagnosis'])): ?>
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4 space-y-4">
            <h3 class="font-extrabold text-[#111111] text-base">Catatan Medis Dokter</h3>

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
                <h4 class="text-xs font-bold text-[#5C5B57] uppercase tracking-wider mb-1.5">Catatan Tambahan</h4>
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
        </section>
        <?php endif; ?>

        <?php if (!empty($prescriptionItems)): ?>
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm mb-4">
            <h3 class="font-extrabold text-[#111111] text-base mb-3.5">Resep Obat yang Diberikan</h3>
            <div class="space-y-2.5">
                <?php foreach ($prescriptionItems as $item): ?>
                <div class="p-3.5 bg-[#F9F8F6] rounded-[14px] border border-[#E7E2DA]">
                    <h4 class="font-bold text-[#111111] text-sm"><?= esc($item['medicine_name']) ?></h4>
                    <p class="text-xs text-[#4A4A48] mt-1"><?= esc($item['dosage']) ?> &bull; <?= esc($item['frequency']) ?> &bull; <?= (int) $item['quantity'] ?> unit</p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <div class="mt-5 no-print">
            <a href="<?= base_url('doctor/chat?id=' . (int) $appointment['id']) ?>"
                class="w-full min-h-[48px] inline-flex items-center justify-center py-3 bg-[#FFFFFF] text-[#111111] border border-[#D3CEC6] rounded-[14px] text-sm font-bold hover:bg-[#EBE7E1] transition-colors">
                Lihat Log Chat Pasien Ini
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
