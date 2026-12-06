<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$adminName = session()->get('name') ?? 'Administrator';
$initial = mb_strtoupper(mb_substr($adminName, 0, 1));
$flashError = session()->getFlashdata('error');
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="min-w-0">
            <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Dashboard Admin</h1>
            <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Ringkasan operasional Orion Clinic</p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="flex items-center gap-2.5 md:border-r md:border-[#E7E2DA] md:pr-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-[#111111]"><?= esc($adminName) ?></p>
                    <p class="text-xs text-[#5C5B57]">Admin</p>
                </div>
                <div class="w-10 h-10 bg-[#EDF4FC] border border-[#BFDBFE] rounded-full flex items-center justify-center text-[#003E7E] font-extrabold text-sm" aria-hidden="true">
                    <?= esc($initial) ?>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="inline-flex items-center min-h-[44px] text-[#B91C1C] hover:bg-red-100 font-bold text-xs bg-red-50 border border-red-200/80 px-4 py-2 rounded-[12px] transition-colors">
                Keluar Akun
            </a>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">
            <?php if (!empty($flashError)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <section aria-labelledby="ops-today-heading" class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 id="ops-today-heading" class="text-base sm:text-lg font-extrabold text-[#111111]">Antrean Operasional Hari Ini</h2>
                    <span class="font-mono-data text-xs font-semibold text-[#5C5B57]"><?= format_tanggal_id(date('Y-m-d')) ?></span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="<?= base_url('admin/patients') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA] card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Janji Hari Ini</p>
                            <p id="kpi-today-appointments" class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= (int) ($todayAppointmentsCount ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Jadwal aktif tanggal ini</p>
                        </div>
                        <div class="w-11 h-11 bg-[#E8F7F6] rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('appointments', 22) ?>
                        </div>
                    </a>

                    <a href="<?= base_url('admin/transactions?status=waiting_verification') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border <?= !empty($pendingPaymentsCount) ? 'border-[#BFDBFE]' : 'border-[#E7E2DA]' ?> card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Menunggu Verifikasi Bayar</p>
                            <p id="kpi-pending-payments" class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#003E7E] leading-tight"><?= (int) ($pendingPaymentsCount ?? 0) ?></p>
                            <p class="text-xs text-[#003E7E] font-semibold mt-1">Tinjau transaksi masuk</p>
                        </div>
                        <div class="w-11 h-11 bg-[#EDF4FC] rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('receipt', 22) ?>
                        </div>
                    </a>

                    <a href="<?= base_url('admin/doctors?verified=0') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border <?= !empty($unverifiedDoctorsCount) ? 'border-amber-200' : 'border-[#E7E2DA]' ?> card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Dokter Menunggu Verifikasi</p>
                            <p id="kpi-unverified-doctors" class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-amber-800 leading-tight"><?= (int) ($unverifiedDoctorsCount ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Periksa STR dan SIP</p>
                        </div>
                        <div class="w-11 h-11 bg-amber-50 rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('doctor', 22) ?>
                        </div>
                    </a>
                </div>
            </section>

            <section aria-label="Ringkasan statistik utama">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="<?= base_url('admin/transactions') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA] card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Total Pendapatan</p>
                            <p class="font-mono-data text-xl sm:text-2xl font-extrabold text-[#003E7E] truncate"><?= format_rupiah($totalRevenue ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Lihat laporan keuangan</p>
                        </div>
                        <div class="w-11 h-11 bg-[#EDF4FC] rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('receipt', 22) ?>
                        </div>
                    </a>

                    <a href="<?= base_url('admin/patients') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA] card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Total Pasien</p>
                            <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalPatients ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Buka daftar pasien</p>
                        </div>
                        <div class="w-11 h-11 bg-emerald-50 rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('patient', 22) ?>
                        </div>
                    </a>

                    <a href="<?= base_url('admin/doctors') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA] card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Total Dokter</p>
                            <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalDoctors ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Kelola kredensial</p>
                        </div>
                        <div class="w-11 h-11 bg-amber-50 rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('doctor', 22) ?>
                        </div>
                    </a>

                    <a href="<?= base_url('admin/transactions') ?>"
                        class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA] card-hover flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[#5C5B57] text-xs font-bold mb-1">Konsultasi Selesai</p>
                            <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalAppointments ?? 0) ?></p>
                            <p class="text-xs text-[#5C5B57] mt-1">Tinjau transaksi terkait</p>
                        </div>
                        <div class="w-11 h-11 bg-[#E8F7F6] rounded-[14px] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <?= icon('success', 22) ?>
                        </div>
                    </a>
                </div>
            </section>

            <section aria-label="Pintasan manajemen lain" class="md:hidden">
                <div class="grid grid-cols-3 gap-2.5">
                    <a href="<?= base_url('admin/specializations') ?>" class="bg-[#FFFFFF] px-3 py-3 rounded-[16px] border border-[#E7E2DA] flex items-center justify-center text-center min-h-[48px] text-xs font-bold text-[#003E7E] hover:bg-[#F9F8F6] transition-colors">
                        Spesialisasi
                    </a>
                    <a href="<?= base_url('admin/users') ?>" class="bg-[#FFFFFF] px-3 py-3 rounded-[16px] border border-[#E7E2DA] flex items-center justify-center text-center min-h-[48px] text-xs font-bold text-[#003E7E] hover:bg-[#F9F8F6] transition-colors">
                        Semua Akun
                    </a>
                    <a href="<?= base_url('admin/logs') ?>" class="bg-[#FFFFFF] px-3 py-3 rounded-[16px] border border-[#E7E2DA] flex items-center justify-center text-center min-h-[48px] text-xs font-bold text-[#003E7E] hover:bg-[#F9F8F6] transition-colors">
                        Audit Log
                    </a>
                </div>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-wrap justify-between items-center gap-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#111111]">Transaksi Terbaru</h2>
                    <a href="<?= base_url('admin/transactions') ?>" class="inline-flex items-center min-h-[44px] px-3 rounded-[12px] text-xs sm:text-sm font-bold text-[#003E7E] hover:bg-[#EDF4FC] transition-colors">
                        Lihat Semua
                    </a>
                </div>

                <?php if (empty($recentTransactions)): ?>
                    <div class="py-12 px-5 text-center space-y-3">
                        <p class="text-sm font-bold text-[#111111]">Belum ada transaksi tercatat</p>
                        <p class="text-xs text-[#5C5B57] max-w-sm mx-auto">Transaksi pembayaran konsultasi dan tebus resep pasien akan muncul otomatis di sini.</p>
                        <a href="<?= base_url('admin/transactions') ?>" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                            Buka Laporan Keuangan
                        </a>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($recentTransactions as $tx):
                            $statusMeta = payment_status_meta((string) ($tx['status'] ?? 'pending'));
                            $totalTx = (float) ($tx['amount'] ?? 0);
                        ?>
                            <article class="p-4 space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111] truncate"><?= esc($tx['patient_name'] ?? 'Pasien') ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc(tx_type_label($tx['type'] ?? '')) ?></p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap flex-shrink-0 <?= $statusMeta['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc($statusMeta['label']) ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2 pt-1 border-t border-[#F0ECE6]">
                                    <span class="font-mono-data text-xs text-[#5C5B57]"><?= format_datetime_wib($tx['created_at'] ?? null) ?></span>
                                    <span class="font-mono-data text-sm font-extrabold text-[#003E7E]"><?= format_rupiah($totalTx) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[620px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold">Waktu (WIB)</th>
                                    <th class="py-3.5 px-5 font-bold">Pasien</th>
                                    <th class="py-3.5 px-5 font-bold">Tipe</th>
                                    <th class="py-3.5 px-5 font-bold">Total</th>
                                    <th class="py-3.5 px-5 font-bold text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($recentTransactions as $tx):
                                    $statusMeta = payment_status_meta((string) ($tx['status'] ?? 'pending'));
                                    $totalTx = (float) ($tx['amount'] ?? 0);
                                ?>
                                    <tr class="hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-5 font-mono-data text-xs text-[#5C5B57] whitespace-nowrap">
                                            <?= format_datetime_wib($tx['created_at'] ?? null) ?>
                                        </td>
                                        <td class="py-4 px-5 text-sm font-bold text-[#111111]"><?= esc($tx['patient_name'] ?? 'Pasien') ?></td>
                                        <td class="py-4 px-5 text-sm text-[#4A4A48]"><?= esc(tx_type_label($tx['type'] ?? '')) ?></td>
                                        <td class="py-4 px-5 font-mono-data text-sm font-bold text-[#003E7E]"><?= format_rupiah($totalTx) ?></td>
                                        <td class="py-4 px-5 text-center">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap <?= $statusMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc($statusMeta['label']) ?>
                                            </span>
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
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
