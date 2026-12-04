<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Kelola Spesialisasi</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Daftar kategori spesialisasi dokter di klinik</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-4xl mx-auto space-y-6">

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111111] mb-4">Tambah Spesialisasi Baru</h2>
                <form action="<?= base_url('admin/specializations/add') ?>" method="POST" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    <?= csrf_field() ?>
                    <div class="flex-1">
                        <label for="spec-name" class="block text-xs font-bold text-[#111111] mb-1.5">Nama Spesialisasi</label>
                        <input type="text" name="name" id="spec-name" required placeholder="Contoh: Spesialis Kandungan (Sp.OG)"
                            class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                    </div>
                    <button type="submit" class="min-h-[44px] btn-primary px-6 py-2.5 rounded-[14px] text-sm font-bold flex-shrink-0">
                        Simpan
                    </button>
                </form>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold w-16">No</th>
                                <th class="py-3.5 px-5 font-bold">Nama Spesialisasi</th>
                                <th class="py-3.5 px-5 font-bold">Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php $i = 1; foreach ($specializations as $spec): ?>
                                <tr class="hover:bg-[#F9F8F6] transition-colors">
                                    <td class="py-4 px-5 font-mono-data text-sm font-bold text-[#5C5B57]"><?= $i++ ?></td>
                                    <td class="py-4 px-5 text-sm font-bold text-[#111111]"><?= esc($spec['name']) ?></td>
                                    <td class="py-4 px-5 font-mono-data text-xs text-[#5C5B57]"><?= format_tanggal_id($spec['created_at'] ?? null) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
