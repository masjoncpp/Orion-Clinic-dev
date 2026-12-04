<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$filters = $filters ?? ['q' => '', 'action' => '', 'role' => '', 'date_from' => '', 'date_to' => ''];
$hasActiveFilter = array_filter($filters) !== [];
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Audit Log Aktivitas</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Mencatat aksi pengubah data (tambah, ubah, hapus) &amp; login</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-5">

            <!-- Filter Bar (Finding #11) -->
            <section class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA]" aria-label="Filter audit log">
                <form action="<?= base_url('admin/logs') ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                    <div class="lg:col-span-3">
                        <label for="log-q" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Cari Kata Kunci</label>
                        <input id="log-q" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Pengguna, detail, alamat IP..."
                            class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3.5 py-2 text-xs text-[#111111] placeholder:text-[#5C5B57]">
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-action" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Jenis Aksi</label>
                        <select id="log-action" name="action" class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs text-[#111111]">
                            <option value="">Semua Aksi</option>
                            <option value="login"  <?= $filters['action'] === 'login' ? 'selected' : '' ?>>Login</option>
                            <option value="create" <?= $filters['action'] === 'create' ? 'selected' : '' ?>>Tambah / Registrasi</option>
                            <option value="update" <?= $filters['action'] === 'update' ? 'selected' : '' ?>>Ubah / Verifikasi</option>
                            <option value="delete" <?= $filters['action'] === 'delete' ? 'selected' : '' ?>>Hapus</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-role" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Peran Pengguna</label>
                        <select id="log-role" name="role" class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs text-[#111111]">
                            <option value="">Semua Peran</option>
                            <option value="admin"   <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="doctor"  <?= $filters['role'] === 'doctor' ? 'selected' : '' ?>>Dokter</option>
                            <option value="farmasi" <?= $filters['role'] === 'farmasi' ? 'selected' : '' ?>>Apoteker</option>
                            <option value="patient" <?= $filters['role'] === 'patient' ? 'selected' : '' ?>>Pasien</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-from" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Dari Tanggal</label>
                        <input id="log-from" type="date" name="date_from" value="<?= esc($filters['date_from']) ?>"
                            class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs text-[#111111]">
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-to" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Sampai Tanggal</label>
                        <input id="log-to" type="date" name="date_to" value="<?= esc($filters['date_to']) ?>"
                            class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs text-[#111111]">
                    </div>
                    <div class="lg:col-span-1 flex gap-2">
                        <button type="submit" class="flex-1 min-h-[42px] bg-[#003E7E] hover:bg-[#002855] text-white px-3 py-2 rounded-[12px] text-xs font-bold transition-colors">
                            Filter
                        </button>
                    </div>
                </form>
                <?php if ($hasActiveFilter): ?>
                    <div class="mt-3 pt-3 border-t border-[#E7E2DA] flex items-center justify-between text-xs">
                        <span class="text-[#5C5B57]">Menampilkan <strong class="text-[#111111]"><?= count($logs) ?></strong> catatan sesuai filter.</span>
                        <a href="<?= base_url('admin/logs') ?>" class="font-bold text-[#003E7E] hover:underline">Reset Filter</a>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Log List (Mobile Cards + Desktop Table) -->
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <!-- Mobile Card View -->
                <div class="md:hidden divide-y divide-[#E7E2DA]">
                    <?php if (empty($logs)): ?>
                        <div class="py-10 px-5 text-center text-sm text-[#5C5B57]">Tidak ada catatan audit log yang sesuai filter.</div>
                    <?php else: ?>
                        <?php foreach ($logs as $log):
                            $act = (string) ($log['action'] ?? '');
                            $actLower = strtolower($act);
                            $badgeCls = 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]';
                            if (str_contains($actLower, 'hapus') || str_contains($actLower, 'delete')) {
                                $badgeCls = 'bg-red-50 text-[#B91C1C] border border-red-200';
                            } elseif (str_contains($actLower, 'tambah') || str_contains($actLower, 'add') || str_contains($actLower, 'registrasi')) {
                                $badgeCls = 'bg-emerald-50 text-emerald-800 border border-emerald-200';
                            } elseif (str_contains($actLower, 'ubah') || str_contains($actLower, 'verifikasi') || str_contains($actLower, 'verify')) {
                                $badgeCls = 'bg-amber-50 text-amber-800 border border-amber-200';
                            }
                        ?>
                            <article class="p-4 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111] truncate"><?= esc($log['user_name'] ?? 'Sistem') ?></p>
                                        <p class="text-xs text-[#5C5B57]"><?= !empty($log['user_role']) ? esc(role_label($log['user_role'])) : 'Sistem' ?> &bull; <span class="font-mono-data"><?= esc($log['ip_address'] ?? '-') ?></span></p>
                                    </div>
                                    <span class="flex-shrink-0 inline-block px-2.5 py-1 rounded-full text-[11px] font-bold <?= $badgeCls ?>">
                                        <?= esc($act) ?>
                                    </span>
                                </div>
                                <p class="text-xs text-[#4A4A48] leading-relaxed"><?= esc($log['details']) ?></p>
                                <p class="font-mono-data text-[11px] text-[#5C5B57]"><?= format_datetime_wib($log['created_at'] ?? null) ?></p>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Desktop Table View -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold w-[170px]">Waktu (WIB)</th>
                                <th class="py-3.5 px-5 font-bold w-[170px]">Pengguna</th>
                                <th class="py-3.5 px-5 font-bold w-[170px]">Aksi</th>
                                <th class="py-3.5 px-5 font-bold">Detail</th>
                                <th class="py-3.5 px-5 font-bold w-[130px]">Alamat IP</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-sm text-[#5C5B57]">Tidak ada catatan audit log yang sesuai filter.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log):
                                    $act = (string) ($log['action'] ?? '');
                                    $actLower = strtolower($act);
                                    $badgeCls = 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]';
                                    if (str_contains($actLower, 'hapus') || str_contains($actLower, 'delete')) {
                                        $badgeCls = 'bg-red-50 text-[#B91C1C] border border-red-200';
                                    } elseif (str_contains($actLower, 'tambah') || str_contains($actLower, 'add') || str_contains($actLower, 'registrasi')) {
                                        $badgeCls = 'bg-emerald-50 text-emerald-800 border border-emerald-200';
                                    } elseif (str_contains($actLower, 'ubah') || str_contains($actLower, 'verifikasi') || str_contains($actLower, 'verify')) {
                                        $badgeCls = 'bg-amber-50 text-amber-800 border border-amber-200';
                                    }
                                ?>
                                    <tr class="hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-5 align-top font-mono-data text-xs font-semibold text-[#111111] whitespace-nowrap">
                                            <?= format_datetime_wib($log['created_at'] ?? null) ?>
                                        </td>
                                        <td class="py-4 px-5 align-top">
                                            <p class="text-xs font-bold text-[#111111]"><?= esc($log['user_name'] ?? 'Sistem') ?></p>
                                            <p class="text-[11px] text-[#5C5B57] mt-0.5"><?= !empty($log['user_role']) ? esc(role_label($log['user_role'])) : 'Sistem' ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-top">
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold <?= $badgeCls ?>">
                                                <?= esc($act) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 align-top text-xs text-[#4A4A48] leading-relaxed">
                                            <?= esc($log['details']) ?>
                                        </td>
                                        <td class="py-4 px-5 align-top font-mono-data text-xs text-[#5C5B57]">
                                            <?= esc($log['ip_address'] ?? '-') ?>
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
