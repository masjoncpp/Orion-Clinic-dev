<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$adminName = session()->get('name') ?? 'Administrator';
$initial = mb_strtoupper(mb_substr($adminName, 0, 1));
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <!-- Header -->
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
                <div class="w-10 h-10 bg-[#EDF4FC] border border-[#BFDBFE] rounded-full flex items-center justify-center text-[#003E7E] font-extrabold text-sm">
                    <?= esc($initial) ?>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="inline-flex items-center min-h-[40px] text-[#B91C1C] hover:bg-red-100 font-bold text-xs bg-red-50 border border-red-200/80 px-3.5 py-2 rounded-[12px] transition-colors">
                Keluar Akun
            </a>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#FFFFFF] rounded-[20px] p-5 shadow-sm border border-[#E7E2DA] flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[#5C5B57] text-xs font-bold uppercase tracking-wider mb-1">Total Pendapatan</p>
                        <p class="font-mono-data text-xl sm:text-2xl font-extrabold text-[#003E7E] truncate"><?= format_rupiah($totalRevenue ?? 0) ?></p>
                    </div>
                    <div class="w-11 h-11 bg-[#EDF4FC] rounded-[14px] flex items-center justify-center flex-shrink-0">
                        <?= icon('receipt', 22) ?>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-5 shadow-sm border border-[#E7E2DA] flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[#5C5B57] text-xs font-bold uppercase tracking-wider mb-1">Total Pasien</p>
                        <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalPatients ?? 0) ?></p>
                    </div>
                    <div class="w-11 h-11 bg-emerald-50 rounded-[14px] flex items-center justify-center flex-shrink-0">
                        <?= icon('patient', 22) ?>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-5 shadow-sm border border-[#E7E2DA] flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[#5C5B57] text-xs font-bold uppercase tracking-wider mb-1">Total Dokter</p>
                        <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalDoctors ?? 0) ?></p>
                    </div>
                    <div class="w-11 h-11 bg-amber-50 rounded-[14px] flex items-center justify-center flex-shrink-0">
                        <?= icon('doctor', 22) ?>
                    </div>
                </div>

                <div class="bg-[#FFFFFF] rounded-[20px] p-5 shadow-sm border border-[#E7E2DA] flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[#5C5B57] text-xs font-bold uppercase tracking-wider mb-1">Konsultasi Selesai</p>
                        <p class="font-mono-data text-2xl font-extrabold text-[#111111]"><?= (int) ($totalAppointments ?? 0) ?></p>
                    </div>
                    <div class="w-11 h-11 bg-[#E8F7F6] rounded-[14px] flex items-center justify-center flex-shrink-0">
                        <?= icon('success', 22) ?>
                    </div>
                </div>
            </div>

            <!-- Mobile Quick Menu Links -->
            <div class="md:hidden grid grid-cols-3 gap-2.5">
                <a href="<?= base_url('admin/doctors') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Kelola Dokter</span>
                </a>
                <a href="<?= base_url('admin/patients') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Kelola Pasien</span>
                </a>
                <a href="<?= base_url('admin/specializations') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Spesialisasi</span>
                </a>
                <a href="<?= base_url('admin/transactions') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Keuangan</span>
                </a>
                <a href="<?= base_url('admin/users') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Semua Akun</span>
                </a>
                <a href="<?= base_url('admin/logs') ?>" class="bg-[#FFFFFF] p-3.5 rounded-[16px] border border-[#E7E2DA] flex flex-col items-center justify-center text-center min-h-[76px] hover:bg-[#F9F8F6]">
                    <span class="text-xs font-bold text-[#003E7E]">Audit Log</span>
                </a>
            </div>

            <!-- Recent Transactions -->
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex justify-between items-center">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#111111]">Transaksi Terbaru</h2>
                    <a href="<?= base_url('admin/transactions') ?>" class="text-xs sm:text-sm font-bold text-[#003E7E] hover:underline">Lihat Semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[620px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold">Waktu (WIB)</th>
                                <th class="py-3.5 px-5 font-bold">Pasien</th>
                                <th class="py-3.5 px-5 font-bold">Tipe</th>
                                <th class="py-3.5 px-5 font-bold">Total</th>
                                <th class="py-3.5 px-5 font-bold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php if (empty($recentTransactions)): ?>
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-sm text-[#5C5B57]">Belum ada transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentTransactions as $tx):
                                    $statusMeta = payment_status_meta($tx['status'] ?? 'pending');
                                    // Blocker #4: Membaca langsung total tersimpan pada payments.amount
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
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
