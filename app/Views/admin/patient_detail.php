<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$flashError = session()->getFlashdata('error');
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= esc($back_url ?? base_url('admin/patients')) ?>" aria-label="Kembali ke daftar pasien"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Detail Pasien</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Profil &amp; Rekam Medis Pasien</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20">
        <div class="max-w-6xl mx-auto space-y-5">
            <?php if (!empty($flashError)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-1 space-y-5">
                    <section class="bg-[#FFFFFF] rounded-[24px] p-6 shadow-sm border border-[#E7E2DA] text-center relative overflow-hidden">
                        <div class="absolute inset-x-0 top-0 h-20 bg-[#003E7E]" aria-hidden="true"></div>
                        <div class="w-20 h-20 mx-auto rounded-full bg-[#EDF4FC] flex items-center justify-center border-4 border-[#FFFFFF] relative z-10 mt-5 shadow-sm" aria-hidden="true">
                            <?= icon('patient', 36) ?>
                        </div>
                        <h2 class="text-lg font-extrabold text-[#111111] mt-3"><?= esc($patient['name']) ?></h2>
                        <p class="text-[#5C5B57] text-sm break-all"><?= esc($patient['email']) ?></p>
                        <div class="mt-3.5 inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                            Aktif sejak <?= format_bulan_tahun_id($patient['user_created_at'] ?? null) ?>
                        </div>
                    </section>

                    <section class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA]">
                        <h2 class="font-extrabold text-[#111111] text-sm mb-4 border-b border-[#E7E2DA] pb-2">Informasi Dasar</h2>
                        <dl class="space-y-3.5 text-sm">
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Tanggal Lahir</dt>
                                <dd class="font-bold text-[#111111] mt-0.5"><?= format_tanggal_id($patient['date_of_birth'] ?? null, true) ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Jenis Kelamin</dt>
                                <dd class="font-bold text-[#111111] mt-0.5"><?= esc(gender_label($patient['gender'] ?? '')) ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Golongan Darah</dt>
                                <dd class="font-bold text-[#B91C1C] mt-0.5"><?= esc($patient['blood_type'] ?: 'Belum diisi') ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Nomor Telepon</dt>
                                <dd class="font-mono-data font-bold text-[#111111] mt-0.5"><?= esc($patient['phone'] ?: '-') ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Alamat</dt>
                                <dd class="font-semibold text-[#111111] mt-0.5"><?= esc($patient['address'] ?: '-') ?></dd>
                            </div>
                        </dl>

                        <h2 class="font-extrabold text-[#111111] text-sm mb-3 mt-6 border-b border-[#E7E2DA] pb-2">Kontak Darurat</h2>
                        <dl class="space-y-3 text-sm">
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Nama Kontak Darurat</dt>
                                <dd class="font-bold text-[#111111] mt-0.5"><?= esc($patient['emergency_contact'] ?: '-') ?></dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#5C5B57]">Telepon Darurat</dt>
                                <dd class="font-mono-data font-bold text-[#111111] mt-0.5"><?= esc($patient['emergency_contact_phone'] ?: '-') ?></dd>
                            </div>
                        </dl>
                    </section>
                </div>

                <div class="lg:col-span-2 space-y-5">
                    <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                        <h2 class="font-extrabold text-[#111111] text-base mb-4">Kondisi Medis Khusus</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-red-50/70 p-4 rounded-[16px] border border-red-200">
                                <p class="text-xs text-[#B91C1C] font-bold mb-1.5">Riwayat Alergi</p>
                                <p class="text-sm text-[#111111] font-medium leading-relaxed">
                                    <?= !empty($patient['allergies']) ? esc($patient['allergies']) : '<span class="text-[#5C5B57] italic font-normal">Tidak ada catatan alergi</span>' ?>
                                </p>
                            </div>
                            <div class="bg-amber-50/70 p-4 rounded-[16px] border border-amber-200">
                                <p class="text-xs text-amber-900 font-bold mb-1.5">Penyakit Bawaan</p>
                                <p class="text-sm text-[#111111] font-medium leading-relaxed">
                                    <?= !empty($patient['pre_existing_conditions']) ? esc($patient['pre_existing_conditions']) : '<span class="text-[#5C5B57] italic font-normal">Tidak ada catatan penyakit bawaan</span>' ?>
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-wrap justify-between items-center gap-2">
                            <h2 class="font-extrabold text-[#111111] text-base">Riwayat Konsultasi</h2>
                            <span class="px-3 py-1 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] rounded-full text-xs font-bold"><?= count($history) ?> Kunjungan</span>
                        </div>

                        <?php if (empty($history)): ?>
                            <div class="py-10 px-5 text-center space-y-1.5">
                                <p class="text-sm font-bold text-[#111111]">Belum ada riwayat konsultasi</p>
                                <p class="text-xs text-[#5C5B57]">Catatan kunjungan dan diagnosis dokter akan tampil di sini setelah pasien berkonsultasi.</p>
                            </div>
                        <?php else: ?>
                            <div class="block md:hidden divide-y divide-[#E7E2DA]">
                                <?php foreach ($history as $appt):
                                    $hasVitals = !empty($appt['blood_pressure']) || !empty($appt['weight']) || !empty($appt['height']);
                                    $hasSummary = !empty($appt['medical_summary']);
                                ?>
                                    <article class="p-4 space-y-2.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-[#111111]"><?= esc($appt['doctor_name']) ?></p>
                                                <p class="text-xs font-semibold text-[#0E6F69]"><?= esc($appt['specialization']) ?></p>
                                            </div>
                                            <?= statusBadge($appt['status'] ?? '') ?>
                                        </div>
                                        <p class="text-xs text-[#5C5B57]">
                                            <?= format_tanggal_id($appt['appointment_date']) ?> &bull; <span class="font-mono-data"><?= format_waktu_wib($appt['time_slot']) ?></span>
                                        </p>
                                        <div class="bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-3 text-xs space-y-1.5">
                                            <p class="text-[#5C5B57] font-bold">Diagnosis</p>
                                            <p class="text-[#111111] font-semibold">
                                                <?= !empty($appt['diagnosis']) ? esc($appt['diagnosis']) : '<span class="text-[#5C5B57] italic font-normal">Belum ada catatan diagnosis</span>' ?>
                                            </p>
                                            <?php if ($hasVitals || $hasSummary): ?>
                                                <div class="pt-2 border-t border-[#E7E2DA] space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-1.5 font-mono-data text-[11px] text-[#111111]">
                                                        <span class="font-sans font-bold text-[#0E6F69]">Rekam Medis:</span>
                                                        <?php if (!empty($appt['blood_pressure'])): ?>
                                                            <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">TD <?= esc($appt['blood_pressure']) ?> mmHg</span>
                                                        <?php endif; ?>
                                                        <?php if (!empty($appt['weight'])): ?>
                                                            <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">BB <?= esc($appt['weight']) ?> kg</span>
                                                        <?php endif; ?>
                                                        <?php if (!empty($appt['height'])): ?>
                                                            <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">TB <?= esc($appt['height']) ?> cm</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if ($hasSummary): ?>
                                                        <p class="text-xs text-[#4A4A48] leading-relaxed break-words"><?= esc($appt['medical_summary']) ?></p>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($appt['follow_up'])): ?>
                                                <div class="mt-2 bg-[#EDF4FC] text-[#003E7E] p-2.5 rounded-[12px] text-xs border border-[#BFDBFE]">
                                                    <strong>Tindak Lanjut:</strong> <?= esc($appt['follow_up']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>

                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-left border-collapse min-w-[600px]">
                                    <thead>
                                        <tr class="bg-[#F9F8F6] text-xs text-[#5C5B57] border-b border-[#E7E2DA]">
                                            <th class="py-3.5 px-5 font-bold">Tanggal &amp; Jam</th>
                                            <th class="py-3.5 px-5 font-bold">Dokter</th>
                                            <th class="py-3.5 px-5 font-bold">Diagnosis &amp; Tindak Lanjut</th>
                                            <th class="py-3.5 px-5 font-bold">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E7E2DA]">
                                        <?php foreach ($history as $appt):
                                            $hasVitals = !empty($appt['blood_pressure']) || !empty($appt['weight']) || !empty($appt['height']);
                                            $hasSummary = !empty($appt['medical_summary']);
                                        ?>
                                            <tr class="hover:bg-[#F9F8F6] transition-colors">
                                                <td class="py-4 px-5 align-middle">
                                                    <p class="text-sm font-bold text-[#111111]"><?= format_tanggal_id($appt['appointment_date']) ?></p>
                                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5"><?= format_waktu_wib($appt['time_slot']) ?></p>
                                                </td>
                                                <td class="py-4 px-5 align-middle">
                                                    <p class="text-sm font-bold text-[#111111]"><?= esc($appt['doctor_name']) ?></p>
                                                    <p class="text-xs font-semibold text-[#0E6F69]"><?= esc($appt['specialization']) ?></p>
                                                </td>
                                                <td class="py-4 px-5 align-middle text-sm text-[#111111]">
                                                    <p class="font-semibold"><?= !empty($appt['diagnosis']) ? esc($appt['diagnosis']) : '<span class="text-[#5C5B57] italic font-normal">-</span>' ?></p>
                                                    <?php if ($hasVitals || $hasSummary): ?>
                                                        <div class="mt-2 p-2.5 bg-[#F9F8F6] rounded-[12px] border border-[#E7E2DA] space-y-1">
                                                            <div class="flex flex-wrap items-center gap-1.5 font-mono-data text-[11px] text-[#111111]">
                                                                <span class="font-sans font-bold text-[#0E6F69]">Rekam Medis:</span>
                                                                <?php if (!empty($appt['blood_pressure'])): ?>
                                                                    <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">TD <?= esc($appt['blood_pressure']) ?> mmHg</span>
                                                                <?php endif; ?>
                                                                <?php if (!empty($appt['weight'])): ?>
                                                                    <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">BB <?= esc($appt['weight']) ?> kg</span>
                                                                <?php endif; ?>
                                                                <?php if (!empty($appt['height'])): ?>
                                                                    <span class="bg-[#FFFFFF] border border-[#E7E2DA] px-2 py-0.5 rounded-[10px]">TB <?= esc($appt['height']) ?> cm</span>
                                                                <?php endif; ?>
                                                            </div>
                                                            <?php if ($hasSummary): ?>
                                                                <p class="text-xs text-[#4A4A48] leading-relaxed break-words"><?= esc($appt['medical_summary']) ?></p>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($appt['follow_up'])): ?>
                                                        <div class="mt-2 bg-[#EDF4FC] text-[#003E7E] p-2.5 rounded-[12px] text-xs border border-[#BFDBFE]">
                                                            <strong>Tindak Lanjut:</strong> <?= esc($appt['follow_up']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-4 px-5 align-middle">
                                                    <?= statusBadge($appt['status'] ?? '') ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
