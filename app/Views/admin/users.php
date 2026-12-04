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
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Semua Akun Pengguna</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Daftar seluruh akun aktif pada sistem</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto">
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-extrabold text-[#111111] text-base">Seluruh Pengguna (<?= count($users) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-user-search" class="sr-only">Cari nama, email, atau peran pengguna</label>
                        <input id="admin-user-search" type="search" placeholder="Cari nama, email, atau peran..."
                            class="w-full min-h-[42px] pl-9 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-xs text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[720px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold">Nama / ID</th>
                                <th class="py-3.5 px-5 font-bold">Email</th>
                                <th class="py-3.5 px-5 font-bold">Peran</th>
                                <th class="py-3.5 px-5 font-bold">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php foreach ($users as $user):
                                $roleClass = match ($user['role'] ?? '') {
                                    'admin'   => 'bg-purple-50 text-purple-800 border border-purple-200',
                                    'doctor'  => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]',
                                    'patient' => 'bg-emerald-50 text-emerald-800 border border-emerald-200',
                                    'farmasi' => 'bg-amber-50 text-amber-800 border border-amber-200',
                                    default   => 'bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]',
                                };
                            ?>
                                <tr class="admin-user-row hover:bg-[#F9F8F6] transition-colors">
                                    <td class="py-4 px-5 align-middle">
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($user['name']) ?></p>
                                        <p class="font-mono-data text-xs text-[#5C5B57] mt-0.5">ID #<?= (int) $user['id'] ?></p>
                                    </td>
                                    <td class="py-4 px-5 align-middle text-sm text-[#4A4A48]">
                                        <?= esc($user['email']) ?>
                                    </td>
                                    <td class="py-4 px-5 align-middle">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $roleClass ?>">
                                            <?= esc(role_label($user['role'] ?? '')) ?>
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
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-user-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.admin-user-row').forEach(row => {
                row.classList.toggle('hidden', q && !row.textContent.toLowerCase().includes(q));
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
