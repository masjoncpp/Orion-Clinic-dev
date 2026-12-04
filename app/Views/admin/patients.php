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
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Kelola Pasien</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Daftar pasien terdaftar di Orion Clinic</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto">
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-extrabold text-[#111111] text-base">Total Pasien (<?= count($patients) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-patient-search" class="sr-only">Cari nama, email, telepon, atau alamat pasien</label>
                        <input id="admin-patient-search" type="search" placeholder="Cari nama, email, telepon, alamat..."
                            class="w-full min-h-[42px] pl-9 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-xs text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold">Nama Pasien</th>
                                <th class="py-3.5 px-5 font-bold">Tgl Lahir / Gender</th>
                                <th class="py-3.5 px-5 font-bold">Telepon</th>
                                <th class="py-3.5 px-5 font-bold">Alamat</th>
                                <th class="py-3.5 px-5 font-bold">Terdaftar</th>
                                <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php foreach ($patients as $patient): ?>
                                <tr class="admin-patient-row hover:bg-[#F9F8F6] transition-colors">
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
                                            class="inline-flex items-center min-h-[38px] text-[#003E7E] font-bold text-xs border border-[#BFDBFE] bg-[#EDF4FC] px-3.5 py-1.5 rounded-[10px] hover:bg-[#003E7E] hover:text-white transition-colors">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-patient-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.admin-patient-row').forEach(row => {
                row.classList.toggle('hidden', q && !row.textContent.toLowerCase().includes(q));
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
