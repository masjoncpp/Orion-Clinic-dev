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
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Kelola Dokter</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57]">Pendaftaran akun &amp; verifikasi kredensial dokter</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <!-- Form Tambah Dokter (Findings #3 & #12) -->
            <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111111] mb-4">Tambah Akun Dokter Baru</h2>
                <form action="<?= base_url('admin/doctors/add') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
                        <div>
                            <label for="doc-name" class="block text-xs font-bold text-[#111111] mb-1.5">Nama Lengkap</label>
                            <input type="text" id="doc-name" name="name" value="<?= esc(old('name')) ?>" required minlength="3" placeholder="Dr. Budi Santoso"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-email" class="block text-xs font-bold text-[#111111] mb-1.5">Email</label>
                            <input type="email" id="doc-email" name="email" value="<?= esc(old('email')) ?>" required placeholder="budi@clinic.com"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-phone" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor Telepon</label>
                            <input type="tel" id="doc-phone" name="phone" inputmode="numeric" value="<?= esc(old('phone')) ?>" required minlength="10" maxlength="15" placeholder="081234567890"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-password" class="block text-xs font-bold text-[#111111] mb-1.5">Kata Sandi</label>
                            <input type="password" id="doc-password" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                            <p class="text-[11px] text-[#5C5B57] mt-1">Minimal 8 karakter.</p>
                        </div>
                        <div>
                            <label for="doc-spec" class="block text-xs font-bold text-[#111111] mb-1.5">Spesialisasi</label>
                            <select id="doc-spec" name="specialization" required
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="">-- Pilih Spesialisasi --</option>
                                <?php foreach ($specializations as $spec): ?>
                                    <option value="<?= esc($spec['name']) ?>" <?= old('specialization') === $spec['name'] ? 'selected' : '' ?>><?= esc($spec['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="doc-exp" class="block text-xs font-bold text-[#111111] mb-1.5">Pengalaman (Tahun)</label>
                            <input type="number" id="doc-exp" name="experience_years" value="<?= esc(old('experience_years')) ?>" required placeholder="Contoh: 5" min="0"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-fee" class="block text-xs font-bold text-[#111111] mb-1.5">Tarif Konsultasi (Rp)</label>
                            <input type="number" id="doc-fee" name="consultation_fee" value="<?= esc(old('consultation_fee')) ?>" required placeholder="Contoh: 50000" min="0"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-str" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor STR</label>
                            <input type="text" id="doc-str" name="str_number" value="<?= esc(old('str_number')) ?>" required placeholder="Nomor STR valid"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-sip" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor SIP</label>
                            <input type="text" id="doc-sip" name="sip_number" value="<?= esc(old('sip_number')) ?>" required placeholder="Nomor SIP valid"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="min-h-[46px] btn-primary px-7 py-2.5 rounded-[14px] text-sm font-bold">
                            Buat Akun Dokter
                        </button>
                    </div>
                </form>
            </section>

            <!-- Tabel Dokter -->
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <h2 class="font-extrabold text-[#111111] text-base">Daftar Dokter Terdaftar (<?= count($doctors) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-doctor-search" class="sr-only">Cari nama, spesialisasi, atau STR dokter</label>
                        <input id="admin-doctor-search" type="search" placeholder="Cari nama, spesialisasi, STR..."
                            class="w-full min-h-[42px] pl-9 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-xs text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[840px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                <th class="py-3.5 px-5 font-bold">Nama / Kontak</th>
                                <th class="py-3.5 px-5 font-bold">Spesialisasi</th>
                                <th class="py-3.5 px-5 font-bold">STR / SIP</th>
                                <th class="py-3.5 px-5 font-bold">Tarif</th>
                                <th class="py-3.5 px-5 font-bold text-center">Verifikasi</th>
                                <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E7E2DA]">
                            <?php foreach ($doctors as $doctor): ?>
                                <tr class="admin-doctor-row hover:bg-[#F9F8F6] transition-colors">
                                    <td class="py-4 px-5 align-middle">
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($doctor['name']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($doctor['email']) ?><?= !empty($doctor['phone']) ? ' &bull; ' . esc($doctor['phone']) : '' ?></p>
                                    </td>
                                    <td class="py-4 px-5 align-middle text-sm font-medium text-[#111111]">
                                        <?= esc($doctor['specialization']) ?>
                                    </td>
                                    <td class="py-4 px-5 align-middle font-mono-data text-xs text-[#4A4A48]">
                                        <p><strong class="text-[#111111]">STR:</strong> <?= esc($doctor['str_number'] ?? '-') ?></p>
                                        <p><strong class="text-[#111111]">SIP:</strong> <?= esc($doctor['sip_number'] ?? '-') ?></p>
                                    </td>
                                    <td class="py-4 px-5 align-middle font-mono-data text-sm font-bold text-[#003E7E]">
                                        <?= format_rupiah($doctor['consultation_fee'] ?? 0) ?>
                                    </td>
                                    <td class="py-4 px-5 align-middle text-center">
                                        <?php if (!empty($doctor['is_verified'])): ?>
                                            <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full">Terverifikasi</span>
                                        <?php else: ?>
                                            <span class="bg-red-50 text-red-700 border border-red-200 text-xs font-bold px-3 py-1 rounded-full">Belum Verifikasi</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-5 align-middle text-right">
                                        <!-- Finding #5: Dialog konfirmasi sebelum Cabut Verifikasi / Verifikasi -->
                                        <form action="<?= base_url('admin/doctors/verify') ?>" method="POST" class="inline-block form-status">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="doctor_id" value="<?= (int) $doctor['id'] ?>">
                                            <?php if (!empty($doctor['is_verified'])): ?>
                                                <button type="button" data-action="revoke" data-name="<?= esc($doctor['name']) ?>"
                                                    class="btn-update-status min-h-[38px] text-[#B91C1C] bg-red-50 border border-red-200 hover:bg-[#DC2626] hover:text-white text-xs font-bold px-3.5 py-1.5 rounded-[10px] transition-colors">
                                                    Cabut Verifikasi
                                                </button>
                                            <?php else: ?>
                                                <button type="button" data-action="verify" data-name="<?= esc($doctor['name']) ?>"
                                                    class="btn-update-status min-h-[38px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white px-4 py-1.5 rounded-[10px] text-xs font-bold transition-colors">
                                                    Verifikasi
                                                </button>
                                            <?php endif; ?>
                                        </form>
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
    document.querySelectorAll('.btn-update-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = this.closest('.form-status');
            const isRevoke = this.getAttribute('data-action') === 'revoke';
            const docName = this.getAttribute('data-name') || 'Dokter ini';
            orionConfirm({
                title: isRevoke ? 'Cabut Verifikasi Dokter?' : 'Verifikasi Dokter?',
                text: isRevoke
                    ? `Status verifikasi ${docName} akan dicabut sehingga dokter tidak muncul di daftar pencarian pasien.`
                    : `Konfirmasi verifikasi STR/SIP untuk ${docName} agar aktif menerima pasien?`,
                confirmText: isRevoke ? 'Ya, Cabut Verifikasi' : 'Ya, Verifikasi',
                cancelText: 'Batal',
                danger: isRevoke
            }, function() {
                if (form) form.submit();
            });
        });
    });

    const searchInput = document.getElementById('admin-doctor-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.admin-doctor-row').forEach(row => {
                row.classList.toggle('hidden', q && !row.textContent.toLowerCase().includes(q));
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
