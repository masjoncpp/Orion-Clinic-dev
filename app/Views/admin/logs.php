<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$filters = $filters ?? ['q' => '', 'action' => '', 'role' => '', 'date_from' => '', 'date_to' => ''];
$hasActiveFilter = array_filter($filters) !== [];
$flashError = session()->getFlashdata('error');

$actionBadgeMeta = static function (string $act): array {
    $actLower = strtolower($act);
    if (str_contains($actLower, 'hapus') || str_contains($actLower, 'delete')) {
        return ['class' => 'bg-red-50 text-[#B91C1C] border border-red-200', 'dot' => 'bg-[#DC2626]'];
    }
    if (str_contains($actLower, 'tambah') || str_contains($actLower, 'add') || str_contains($actLower, 'registrasi')) {
        return ['class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'];
    }
    if (str_contains($actLower, 'ubah') || str_contains($actLower, 'verifikasi') || str_contains($actLower, 'verify')) {
        return ['class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'];
    }
    return ['class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'];
};
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Audit Log Aktivitas</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Mencatat aksi pengubah data (tambah, ubah, hapus) &amp; masuk akun</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-5">
            <?php if (!empty($flashError)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 shadow-sm border border-[#E7E2DA]" aria-label="Filter audit log">
                <form action="<?= base_url('admin/logs') ?>" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5 items-end">
                    <div class="lg:col-span-3">
                        <label for="log-q" class="block text-xs font-bold text-[#111111] mb-1.5">Cari Kata Kunci</label>
                        <input id="log-q" type="search" name="q" value="<?= esc($filters['q']) ?>" placeholder="Pengguna, detail, alamat IP..."
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2 text-sm text-[#111111] placeholder:text-[#5C5B57]">
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-action" class="block text-xs font-bold text-[#111111] mb-1.5">Jenis Aksi</label>
                        <select id="log-action" name="action" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2 text-sm text-[#111111]">
                            <option value="">Semua Aksi</option>
                            <option value="login"  <?= $filters['action'] === 'login' ? 'selected' : '' ?>>Masuk Akun</option>
                            <option value="create" <?= $filters['action'] === 'create' ? 'selected' : '' ?>>Tambah / Registrasi</option>
                            <option value="update" <?= $filters['action'] === 'update' ? 'selected' : '' ?>>Ubah / Verifikasi</option>
                            <option value="delete" <?= $filters['action'] === 'delete' ? 'selected' : '' ?>>Hapus</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-role" class="block text-xs font-bold text-[#111111] mb-1.5">Peran Pengguna</label>
                        <select id="log-role" name="role" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2 text-sm text-[#111111]">
                            <option value="">Semua Peran</option>
                            <option value="admin"   <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="doctor"  <?= $filters['role'] === 'doctor' ? 'selected' : '' ?>>Dokter</option>
                            <option value="farmasi" <?= $filters['role'] === 'farmasi' ? 'selected' : '' ?>>Apoteker</option>
                            <option value="patient" <?= $filters['role'] === 'patient' ? 'selected' : '' ?>>Pasien</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-from" class="block text-xs font-bold text-[#111111] mb-1.5">Dari Tanggal</label>
                        <input id="log-from" type="date" name="date_from" value="<?= esc($filters['date_from']) ?>"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2 text-sm text-[#111111]">
                    </div>
                    <div class="lg:col-span-2">
                        <label for="log-to" class="block text-xs font-bold text-[#111111] mb-1.5">Sampai Tanggal</label>
                        <input id="log-to" type="date" name="date_to" value="<?= esc($filters['date_to']) ?>"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2 text-sm text-[#111111]">
                    </div>
                    <div class="lg:col-span-1 flex">
                        <button type="submit" class="w-full min-h-[44px] btn-primary px-3 py-2 rounded-[12px] text-xs font-bold">
                            Terapkan
                        </button>
                    </div>
                </form>
                <?php if ($hasActiveFilter): ?>
                    <div class="mt-3 pt-3 border-t border-[#E7E2DA] flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-[#5C5B57]">Menampilkan <strong class="text-[#111111]"><?= count($logs) ?></strong> catatan sesuai filter.</span>
                        <a href="<?= base_url('admin/logs') ?>" class="inline-flex items-center min-h-[44px] px-3 rounded-[12px] font-bold text-[#003E7E] hover:bg-[#EDF4FC] transition-colors">
                            Atur Ulang Filter
                        </a>
                    </div>
                <?php endif; ?>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <?php if (empty($logs)): ?>
                    <div class="py-12 px-5 text-center space-y-3">
                        <p class="text-sm font-bold text-[#111111]">
                            <?= $hasActiveFilter ? 'Tidak ada catatan audit log yang sesuai filter' : 'Belum ada catatan audit log' ?>
                        </p>
                        <p class="text-xs text-[#5C5B57] max-w-sm mx-auto">
                            <?= $hasActiveFilter ? 'Coba ubah rentang tanggal atau atur ulang filter untuk melihat catatan aktivitas lainnya.' : 'Aktivitas penting sistem akan tercatat secara otomatis di halaman ini.' ?>
                        </p>
                        <?php if ($hasActiveFilter): ?>
                            <a href="<?= base_url('admin/logs') ?>" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                                Atur Ulang Filter
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($logs as $log):
                            $act = (string) ($log['action'] ?? '');
                            $badge = $actionBadgeMeta($act);
                        ?>
                            <article class="p-4 space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111] truncate"><?= esc($log['user_name'] ?? 'Sistem') ?></p>
                                        <p class="text-xs text-[#5C5B57]"><?= !empty($log['user_role']) ? esc(role_label($log['user_role'])) : 'Sistem' ?> &bull; <span class="font-mono-data"><?= esc($log['ip_address'] ?? '-') ?></span></p>
                                    </div>
                                    <span class="flex-shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold <?= $badge['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $badge['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc($act) ?>
                                    </span>
                                </div>
                                <p class="text-xs text-[#4A4A48] leading-relaxed"><?= esc($log['details']) ?></p>
                                <p class="font-mono-data text-[11px] text-[#5C5B57]"><?= format_datetime_wib($log['created_at'] ?? null) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[820px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold w-[170px]">Waktu (WIB)</th>
                                    <th class="py-3.5 px-5 font-bold w-[170px]">Pengguna</th>
                                    <th class="py-3.5 px-5 font-bold w-[180px]">Aksi</th>
                                    <th class="py-3.5 px-5 font-bold">Detail</th>
                                    <th class="py-3.5 px-5 font-bold w-[130px]">Alamat IP</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($logs as $log):
                                    $act = (string) ($log['action'] ?? '');
                                    $badge = $actionBadgeMeta($act);
                                ?>
                                    <tr class="hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-5 align-top font-mono-data text-xs font-semibold text-[#111111] whitespace-nowrap">
                                            <?= format_datetime_wib($log['created_at'] ?? null) ?>
                                        </td>
                                        <td class="py-4 px-5 align-top">
                                            <p class="text-xs font-bold text-[#111111]"><?= esc($log['user_name'] ?? 'Sistem') ?></p>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= !empty($log['user_role']) ? esc(role_label($log['user_role'])) : 'Sistem' ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-top">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold <?= $badge['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $badge['dot'] ?>" aria-hidden="true"></span>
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
