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
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Kelola Spesialisasi</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Daftar kategori spesialisasi dokter di klinik</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">
            <?php if (!empty($flashError)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111111] mb-4">Tambah Spesialisasi Baru</h2>
                <form action="<?= base_url('admin/specializations/add') ?>" method="POST" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    <?= csrf_field() ?>
                    <div class="flex-1">
                        <label for="spec-name" class="block text-xs font-bold text-[#111111] mb-1.5">Nama Spesialisasi</label>
                        <input type="text" name="name" id="spec-name" value="<?= esc(old('name')) ?>" required placeholder="Contoh: Spesialis Kandungan (Sp.OG)"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                    </div>
                    <button type="submit" class="w-full sm:w-auto min-h-[44px] btn-primary px-6 py-2.5 rounded-[12px] text-sm font-bold flex-shrink-0">
                        Simpan
                    </button>
                </form>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-extrabold text-[#111111] text-base">Daftar Spesialisasi (<?= count($specializations) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-spec-search" class="sr-only">Cari nama spesialisasi</label>
                        <input id="admin-spec-search" type="search" placeholder="Cari spesialisasi..."
                            class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>

                <?php if (empty($specializations)): ?>
                    <div class="py-12 px-5 text-center space-y-2">
                        <p class="text-sm font-bold text-[#111111]">Belum ada spesialisasi terdaftar</p>
                        <p class="text-xs text-[#5C5B57]">Tambahkan kategori spesialisasi pertama melalui formulir di atas.</p>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php $m = 1; foreach ($specializations as $spec): ?>
                            <article class="admin-spec-item p-4 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#111111]"><?= esc($spec['name']) ?></p>
                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5">Dibuat: <?= format_tanggal_id($spec['created_at'] ?? null) ?></p>
                                </div>
                                <span class="font-mono-data text-xs font-bold text-[#5C5B57] bg-[#F9F8F6] border border-[#E7E2DA] px-2.5 py-1 rounded-full flex-shrink-0">#<?= $m++ ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold w-16">No</th>
                                    <th class="py-3.5 px-5 font-bold">Nama Spesialisasi</th>
                                    <th class="py-3.5 px-5 font-bold">Tanggal Dibuat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php $i = 1; foreach ($specializations as $spec): ?>
                                    <tr class="admin-spec-item hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-5 font-mono-data text-sm font-bold text-[#5C5B57]"><?= $i++ ?></td>
                                        <td class="py-4 px-5 text-sm font-bold text-[#111111]"><?= esc($spec['name']) ?></td>
                                        <td class="py-4 px-5 font-mono-data text-xs text-[#5C5B57]"><?= format_tanggal_id($spec['created_at'] ?? null) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="admin-spec-empty" class="hidden py-10 px-5 text-center space-y-3 border-t border-[#E7E2DA]">
                        <p class="text-sm font-bold text-[#111111]">Tidak ada spesialisasi yang cocok dengan pencarian</p>
                        <button type="button" id="admin-spec-reset" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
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
    const searchInput = document.getElementById('admin-spec-search');
    const items = document.querySelectorAll('.admin-spec-item');
    const emptyEl = document.getElementById('admin-spec-empty');
    const resetBtn = document.getElementById('admin-spec-reset');

    function filterSpecs() {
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

    if (searchInput) searchInput.addEventListener('input', filterSpecs);
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
            filterSpecs();
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
