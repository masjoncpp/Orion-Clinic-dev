<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3">
            <a href="<?= esc($back_url ?? base_url('admin/patients')) ?>" aria-label="Kembali"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Detail Pasien</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Profil &amp; Rekam Medis Pasien</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Profil Kiri -->
            <div class="lg:col-span-1 space-y-5">
                <div class="bg-[#FFFFFF] rounded-[24px] p-6 shadow-sm border border-[#E7E2DA] text-center relative overflow-hidden">
                    <div class="absolute inset-x-0 top-0 h-20 bg-[#003E7E]" aria-hidden="true"></div>
                    <div class="w-20 h-20 mx-auto rounded-[20px] bg-[#F5F1EC] flex items-center justify-center border-4 border-[#FFFFFF] relative z-10 mt-5 shadow-sm">
                        <?= icon('patient', 40) ?>
                    </div>
                    <h2 class="text-lg font-extrabold text-[#111111] mt-3"><?= esc($patient['name']) ?></h2>
                    <p class="text-[#5C5B57] text-sm"><?= esc($patient['email']) ?></p>
                    <div class="mt-3.5 inline-flex px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-full border border-emerald-200">
                        Aktif sejak <?= format_bulan_tahun_id($patient['user_created_at'] ?? null) ?>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA]">
                    <h3 class="font-extrabold text-[#111111] text-sm mb-4 border-b border-[#E7E2DA] pb-2">Informasi Dasar</h3>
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

                    <h3 class="font-extrabold text-[#111111] text-sm mb-3 mt-6 border-b border-[#E7E2DA] pb-2">Kontak Darurat</h3>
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
                </div>
            </div>

            <!-- Konten Kanan -->
            <div class="lg:col-span-2 space-y-5">
                <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                    <h2 class="font-extrabold text-[#111111] text-base mb-4">Kondisi Medis Khusus</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-red-50/70 p-4 rounded-[16px] border border-red-200">
                            <p class="text-xs text-[#B91C1C] font-bold uppercase tracking-wider mb-1.5">Riwayat Alergi</p>
                            <p class="text-sm text-[#111111] font-medium leading-relaxed">
                                <?= !empty($patient['allergies']) ? esc($patient['allergies']) : '<span class="text-[#5C5B57] italic font-normal">Tidak ada catatan alergi</span>' ?>
                            </p>
                        </div>
                        <div class="bg-amber-50/70 p-4 rounded-[16px] border border-amber-200">
                            <p class="text-xs text-amber-900 font-bold uppercase tracking-wider mb-1.5">Penyakit Bawaan</p>
                            <p class="text-sm text-[#111111] font-medium leading-relaxed">
                                <?= !empty($patient['pre_existing_conditions']) ? esc($patient['pre_existing_conditions']) : '<span class="text-[#5C5B57] italic font-normal">Tidak ada catatan penyakit bawaan</span>' ?>
                            </p>
                        </div>
                    </div>
                </section>

                <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex justify-between items-center">
                        <h2 class="font-extrabold text-[#111111] text-base">Riwayat Konsultasi</h2>
                        <span class="px-3 py-1 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] rounded-full text-xs font-bold"><?= count($history) ?> Kunjungan</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[600px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] text-[11px] uppercase tracking-wider text-[#5C5B57] border-b border-[#E7E2DA]">
                                    <th class="py-3.5 px-5 font-bold">Tanggal &amp; Jam</th>
                                    <th class="py-3.5 px-5 font-bold">Dokter</th>
                                    <th class="py-3.5 px-5 font-bold">Diagnosis &amp; Tindak Lanjut</th>
                                    <th class="py-3.5 px-5 font-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php if (empty($history)): ?>
                                    <tr>
                                        <td colspan="4" class="py-8 px-5 text-center text-[#5C5B57] text-sm">Belum ada riwayat konsultasi.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($history as $appt): ?>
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
                                                <?php if (!empty($appt['follow_up'])): ?>
                                                    <div class="mt-2 bg-[#EDF4FC] text-[#003E7E] p-2 rounded-[10px] text-xs border border-[#BFDBFE]">
                                                        <strong>Tindak Lanjut:</strong> <?= esc($appt['follow_up']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-5 align-middle">
                                                <?= statusBadge($appt['status'] ?? '') ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>
