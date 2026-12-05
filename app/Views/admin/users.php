<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$flashError = session()->getFlashdata('error');
$roleCounts = [
    'all' => count($users),
    'admin' => 0,
    'doctor' => 0,
    'farmasi' => 0,
    'patient' => 0,
];
foreach ($users as $uItem) {
    $r = (string) ($uItem['role'] ?? '');
    if (isset($roleCounts[$r])) {
        $roleCounts[$r]++;
    }
}
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Semua Akun Pengguna</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Daftar seluruh akun aktif pada sistem</p>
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

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="font-extrabold text-[#111111] text-base">Seluruh Pengguna (<?= count($users) ?>)</h2>
                        <div class="relative w-full sm:w-72">
                            <label for="admin-user-search" class="sr-only">Cari nama, email, atau peran pengguna</label>
                            <input id="admin-user-search" type="search" placeholder="Cari nama, email, atau peran..."
                                class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                            <svg class="w-4 h-4 text-[#5C5B57] absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter peran pengguna">
                        <button type="button" data-role-filter="all" aria-pressed="true"
                            class="user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors">
                            Semua (<?= $roleCounts['all'] ?>)
                        </button>
                        <button type="button" data-role-filter="admin" aria-pressed="false"
                            class="user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Admin (<?= $roleCounts['admin'] ?>)
                        </button>
                        <button type="button" data-role-filter="doctor" aria-pressed="false"
                            class="user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Dokter (<?= $roleCounts['doctor'] ?>)
                        </button>
                        <button type="button" data-role-filter="farmasi" aria-pressed="false"
                            class="user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Apoteker (<?= $roleCounts['farmasi'] ?>)
                        </button>
                        <button type="button" data-role-filter="patient" aria-pressed="false"
                            class="user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Pasien (<?= $roleCounts['patient'] ?>)
                        </button>
                    </div>
                </div>

                <?php if (empty($users)): ?>
                    <div class="py-12 px-5 text-center space-y-2">
                        <p class="text-sm font-bold text-[#111111]">Belum ada akun pengguna</p>
                        <p class="text-xs text-[#5C5B57]">Daftar akun aktif sistem akan ditampilkan di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($users as $user):
                            $roleVal = (string) ($user['role'] ?? '');
                            $roleMeta = match ($roleVal) {
                                'admin'   => ['class' => 'bg-[#003E7E] text-white border border-[#002855]', 'dot' => 'bg-white'],
                                'doctor'  => ['class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
                                'patient' => ['class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
                                'farmasi' => ['class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
                                default   => ['class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]', 'dot' => 'bg-[#5C5B57]'],
                            };
                        ?>
                            <article class="admin-user-item p-4 space-y-2.5" data-user-role="<?= esc($roleVal) ?>">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($user['name']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5 break-all"><?= esc($user['email']) ?></p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold flex-shrink-0 <?= $roleMeta['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $roleMeta['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc(role_label($roleVal)) ?>
                                    </span>
                                </div>
                                <div class="flex items-center justify-between text-xs text-[#5C5B57] pt-1 border-t border-[#F0ECE6]">
                                    <span class="font-mono-data">ID #<?= (int) $user['id'] ?></span>
                                    <span class="font-mono-data">Terdaftar <?= format_tanggal_id($user['created_at'] ?? null) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[720px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold">Nama / ID</th>
                                    <th class="py-3.5 px-5 font-bold">Email</th>
                                    <th class="py-3.5 px-5 font-bold">Peran</th>
                                    <th class="py-3.5 px-5 font-bold">Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($users as $user):
                                    $roleVal = (string) ($user['role'] ?? '');
                                    $roleMeta = match ($roleVal) {
                                        'admin'   => ['class' => 'bg-[#003E7E] text-white border border-[#002855]', 'dot' => 'bg-white'],
                                        'doctor'  => ['class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
                                        'patient' => ['class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
                                        'farmasi' => ['class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
                                        default   => ['class' => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]', 'dot' => 'bg-[#5C5B57]'],
                                    };
                                ?>
                                    <tr class="admin-user-item hover:bg-[#F9F8F6] transition-colors" data-user-role="<?= esc($roleVal) ?>">
                                        <td class="py-4 px-5 align-middle">
                                            <p class="text-sm font-bold text-[#111111]"><?= esc($user['name']) ?></p>
                                            <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5">ID #<?= (int) $user['id'] ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-sm text-[#4A4A48]">
                                            <?= esc($user['email']) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold <?= $roleMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $roleMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc(role_label($roleVal)) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-mono-data text-xs text-[#5C5B57]">
                                            <?= format_tanggal_id($user['created_at'] ?? null) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="admin-user-empty" class="hidden py-10 px-5 text-center space-y-3 border-t border-[#E7E2DA]">
                        <p class="text-sm font-bold text-[#111111]">Tidak ada akun yang cocok dengan filter</p>
                        <button type="button" id="admin-user-reset" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                            Atur Ulang Pencarian
                        </button>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-user-search');
    const roleButtons = document.querySelectorAll('.user-role-filter-btn');
    const items = document.querySelectorAll('.admin-user-item');
    const emptyEl = document.getElementById('admin-user-empty');
    const resetBtn = document.getElementById('admin-user-reset');
    let activeRole = 'all';

    function updateRoleButtons() {
        roleButtons.forEach(btn => {
            const isActive = btn.getAttribute('data-role-filter') === activeRole;
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            btn.className = isActive
                ? 'user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors'
                : 'user-role-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors';
        });
    }

    function applyUserFilters() {
        const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;
        items.forEach(item => {
            const role = item.getAttribute('data-user-role');
            const matchesRole = activeRole === 'all' || role === activeRole;
            const matchesQuery = !q || item.textContent.toLowerCase().includes(q);
            const show = matchesRole && matchesQuery;
            item.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    roleButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            activeRole = this.getAttribute('data-role-filter') || 'all';
            updateRoleButtons();
            applyUserFilters();
        });
    });

    if (searchInput) searchInput.addEventListener('input', applyUserFilters);
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            activeRole = 'all';
            if (searchInput) searchInput.value = '';
            updateRoleButtons();
            applyUserFilters();
            if (searchInput) searchInput.focus();
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
