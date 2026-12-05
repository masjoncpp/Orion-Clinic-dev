<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$flashError = session()->getFlashdata('error');
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Kelola Pasien</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Daftar pasien terdaftar di Orion Clinic</p>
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
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-extrabold text-[#111111] text-base">Total Pasien (<?= count($patients) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-patient-search" class="sr-only">Cari nama, email, telepon, atau alamat pasien</label>
                        <input id="admin-patient-search" type="search" placeholder="Cari nama, email, telepon, alamat..."
                            class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <?php if (empty($patients)): ?>
                    <div class="py-12 px-5 text-center space-y-2">
                        <p class="text-sm font-bold text-[#111111]">Belum ada pasien terdaftar</p>
                        <p class="text-xs text-[#5C5B57]">Data pasien yang mendaftar di Orion Clinic akan tampil di daftar ini.</p>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($patients as $patient): ?>
                            <article class="admin-patient-item p-4 space-y-3">
                                <div>
                                    <p class="text-sm font-bold text-[#111111]"><?= esc($patient['name']) ?></p>
                                    <p class="text-xs text-[#5C5B57] mt-0.5 break-all"><?= esc($patient['email']) ?></p>
                                </div>
                                <dl class="grid grid-cols-2 gap-2.5 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-3 text-xs">
                                    <div>
                                        <dt class="text-[#5C5B57]">Tanggal Lahir</dt>
                                        <dd class="font-semibold text-[#111111] mt-0.5"><?= format_tanggal_id($patient['date_of_birth'] ?? null) ?></dd>
                                    </div>
                                    <div>
                                        <dt class="text-[#5C5B57]">Jenis Kelamin</dt>
                                        <dd class="font-semibold text-[#111111] mt-0.5"><?= esc(gender_label($patient['gender'] ?? '')) ?></dd>
                                    </div>
                                    <div>
                                        <dt class="text-[#5C5B57]">Telepon</dt>
                                        <dd class="font-mono-data font-semibold text-[#111111] mt-0.5"><?= esc($patient['phone'] ?? '-') ?></dd>
                                    </div>
                                    <div>
                                        <dt class="text-[#5C5B57]">Terdaftar</dt>
                                        <dd class="font-mono-data text-[#4A4A48] mt-0.5"><?= format_tanggal_id($patient['created_at'] ?? null) ?></dd>
                                    </div>
                                    <div class="col-span-2">
                                        <dt class="text-[#5C5B57]">Alamat</dt>
                                        <dd class="text-[#4A4A48] mt-0.5"><?= esc($patient['address'] ?? '-') ?></dd>
                                    </div>
                                </dl>
                                <a href="<?= base_url('admin/patients/detail/' . (int) $patient['id']) ?>"
                                    class="inline-flex items-center justify-center w-full min-h-[44px] text-[#003E7E] font-bold text-xs border border-[#BFDBFE] bg-[#EDF4FC] px-4 py-2 rounded-[12px] hover:bg-[#003E7E] hover:text-white transition-colors">
                                    Lihat Detail
                                </a>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[820px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold">Nama Pasien</th>
                                    <th class="py-3.5 px-5 font-bold">Tanggal Lahir / Jenis Kelamin</th>
                                    <th class="py-3.5 px-5 font-bold">Telepon</th>
                                    <th class="py-3.5 px-5 font-bold">Alamat</th>
                                    <th class="py-3.5 px-5 font-bold">Terdaftar</th>
                                    <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($patients as $patient): ?>
                                    <tr class="admin-patient-item hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-5 align-middle">
                                            <p class="text-sm font-bold text-[#111111]"><?= esc($patient['name']) ?></p>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($patient['email']) ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-middle">
                                            <p class="text-sm text-[#111111]"><?= format_tanggal_id($patient['date_of_birth'] ?? null) ?></p>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc(gender_label($patient['gender'] ?? '')) ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-mono-data text-sm text-[#111111]">
                                            <?= esc($patient['phone'] ?? '-') ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-sm text-[#4A4A48] max-w-xs truncate">
                                            <?= esc($patient['address'] ?? '-') ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-mono-data text-xs text-[#5C5B57]">
                                            <?= format_tanggal_id($patient['created_at'] ?? null) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-right">
                                            <a href="<?= base_url('admin/patients/detail/' . (int) $patient['id']) ?>"
                                                class="inline-flex items-center min-h-[44px] text-[#003E7E] font-bold text-xs border border-[#BFDBFE] bg-[#EDF4FC] px-4 py-2 rounded-[12px] hover:bg-[#003E7E] hover:text-white transition-colors">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="admin-patient-empty" class="hidden py-10 px-5 text-center space-y-3 border-t border-[#E7E2DA]">
                        <p class="text-sm font-bold text-[#111111]">Tidak ada pasien yang cocok dengan pencarian</p>
                        <button type="button" id="admin-patient-reset" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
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
    const searchInput = document.getElementById('admin-patient-search');
    const items = document.querySelectorAll('.admin-patient-item');
    const emptyEl = document.getElementById('admin-patient-empty');
    const resetBtn = document.getElementById('admin-patient-reset');

    function filterPatients() {
        const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;
        items.forEach(item => {
            const show = !q || item.textContent.toLowerCase().includes(q);
            item.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterPatients);
    }
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            filterPatients();
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
