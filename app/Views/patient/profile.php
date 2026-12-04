<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="profile-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Profile Header -->
        <div class="bg-[#003E7E] relative overflow-hidden px-4 sm:px-6 pt-7 pb-16 md:pb-20">
            <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.16] rounded-full blur-3xl"></div>
                <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.12) 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
            </div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <h1 class="text-base font-bold text-[#D9E7F6] mb-4">Profil Saya</h1>
                <div class="flex items-center">
                    <div class="relative mr-4 flex-shrink-0">
                        <img src="<?= base_url('assets/profile.png') ?>" alt="Foto profil"
                            class="w-16 h-16 rounded-[20px] object-cover border-2 border-white/30">
                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-400 rounded-full border-2 border-[#003E7E]" aria-hidden="true"></span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-lg sm:text-xl font-extrabold text-white truncate"><?= esc(session()->get('name') ?? 'Pengguna') ?></h2>
                        <p class="text-[#D9E7F6] text-xs sm:text-sm mt-0.5 truncate"><?= esc(session()->get('email') ?? '-') ?></p>
                        <p class="font-mono-data text-[#D9E7F6] text-xs mt-0.5"><?= esc(session()->get('phone') ?? '-') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-4 sm:px-6 max-w-2xl mx-auto">

            <!-- Family Members -->
            <section class="-mt-10 mb-5 relative z-10" aria-labelledby="family-heading">
                <div class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm">
                    <div class="flex items-center justify-between mb-3.5">
                        <h2 id="family-heading" class="font-extrabold text-[#111111] text-sm sm:text-base">Anggota Keluarga</h2>
                        <button type="button" onclick="openAddFamilyModal()"
                            class="min-h-[38px] text-xs text-[#003E7E] font-bold bg-[#EDF4FC] border border-[#BFDBFE] px-3.5 py-1.5 rounded-[12px] hover:bg-[#dbeafe] transition-colors">
                            + Tambah
                        </button>
                    </div>
                    <div class="space-y-2.5">
                        <?php if (empty($family_members)): ?>
                            <div class="p-4 text-center border border-dashed border-[#D3CEC6] rounded-[16px]">
                                <p class="text-xs text-[#5C5B57]">Belum ada anggota keluarga yang didaftarkan.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($family_members as $member):
                                $age = !empty($member['date_of_birth'])
                                    ? date_diff(date_create($member['date_of_birth']), date_create('today'))->y . ' tahun'
                                    : 'Usia belum diisi';
                            ?>
                            <div class="flex items-center p-3.5 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px]">
                                <div class="w-10 h-10 <?= ($member['gender'] ?? '') === 'female' ? 'bg-pink-50 text-pink-700' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-[14px] flex items-center justify-center mr-3 flex-shrink-0 font-bold text-xs">
                                    <?= esc(mb_strtoupper(mb_substr($member['name'] ?? 'K', 0, 1))) ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-[#111111] text-sm truncate"><?= esc($member['name']) ?></h3>
                                    <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($member['relation']) ?> &bull; <?= esc($age) ?></p>
                                </div>
                                <!-- Finding #5: Dialog konfirmasi sebelum hapus anggota keluarga -->
                                <form action="<?= base_url('patient/family/delete/' . (int) $member['id']) ?>" method="POST" class="form-del-family">
                                    <?= csrf_field() ?>
                                    <button type="button"
                                        data-member-name="<?= esc($member['name']) ?>"
                                        aria-label="Hapus anggota keluarga <?= esc($member['name']) ?>"
                                        onclick="confirmDeleteFamily(this)"
                                        class="w-10 h-10 text-[#B91C1C] hover:bg-red-50 rounded-full transition-colors flex items-center justify-center">
                                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Menu Items -->
            <div class="bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] shadow-sm overflow-hidden mb-5 divide-y divide-[#E7E2DA]">
                <a href="<?= base_url('patient/edit_profile') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[14px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Edit Profil &amp; Info Medis</span>
                    <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="<?= base_url('patient/payments') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-[#E8F7F6] text-[#0E6F69] rounded-[14px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Riwayat Pembayaran</span>
                    <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="<?= base_url('patient/notifications') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-purple-50 text-purple-700 rounded-[14px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Notifikasi</span>
                    <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <button type="button" onclick="showFaqModal()" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-amber-50 text-amber-800 rounded-[14px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Bantuan &amp; FAQ</span>
                    <svg class="w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            <!-- Keluar Akun (Finding #6) -->
            <div class="bg-[#FFFFFF] rounded-[24px] border border-red-200/80 overflow-hidden mb-6 shadow-sm">
                <a href="<?= base_url('logout') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-red-50 transition-colors">
                    <div class="w-10 h-10 bg-red-50 text-[#B91C1C] rounded-[14px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#B91C1C] text-sm">Keluar Akun</span>
                </a>
            </div>

            <p class="text-center text-xs text-[#5C5B57] mb-4">Orion Clinic v1.0.0</p>
        </div>
    </div>
</div>

<!-- Modal Tambah Keluarga -->
<div id="add-family-modal" role="dialog" aria-modal="true" aria-labelledby="add-family-title"
     class="fixed inset-0 z-50 hidden flex items-end sm:items-center justify-center">
    <div id="add-family-backdrop" aria-hidden="true" class="absolute inset-0 bg-[#001A38]/50 backdrop-blur-sm"></div>
    <div class="relative w-full sm:w-[460px] bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] p-6 slide-up-fast max-h-[90vh] overflow-y-auto shadow-2xl border border-[#D3CEC6]">
        <div class="w-12 h-1.5 bg-[#D3CEC6] rounded-full mx-auto mb-4 sm:hidden" aria-hidden="true"></div>
        <div class="flex items-center justify-between mb-4">
            <h2 id="add-family-title" class="font-extrabold text-lg text-[#111111]">Tambah Anggota Keluarga</h2>
            <button type="button" onclick="closeAddFamilyModal()" aria-label="Tutup dialog tambah keluarga"
                class="w-10 h-10 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] flex items-center justify-center text-[#4A4A48]">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="<?= base_url('patient/family/add') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="fam-name" class="block text-xs font-bold text-[#111111] mb-1.5">Nama Lengkap</label>
                <input type="text" id="fam-name" name="name" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="fam-relation" class="block text-xs font-bold text-[#111111] mb-1.5">Hubungan</label>
                <select id="fam-relation" name="relation" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm">
                    <option value="Suami">Suami</option>
                    <option value="Istri">Istri</option>
                    <option value="Anak">Anak</option>
                    <option value="Orang Tua">Orang Tua</option>
                    <option value="Saudara">Saudara</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="fam-dob" class="block text-xs font-bold text-[#111111] mb-1.5">Tanggal Lahir</label>
                    <input type="date" id="fam-dob" name="date_of_birth" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="fam-gender" class="block text-xs font-bold text-[#111111] mb-1.5">Jenis Kelamin</label>
                    <select id="fam-gender" name="gender" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm">
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-blood" class="block text-xs font-bold text-[#111111] mb-1.5">Golongan Darah</label>
                    <select id="fam-blood" name="blood_type" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-3.5 py-2.5 text-sm">
                        <option value="">-- Pilih --</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-allergies" class="block text-xs font-bold text-[#111111] mb-1.5">Riwayat Alergi (Opsional)</label>
                    <textarea id="fam-allergies" name="allergies" rows="2" placeholder="Contoh: Kacang, Penisilin" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-conditions" class="block text-xs font-bold text-[#111111] mb-1.5">Penyakit Bawaan (Opsional)</label>
                    <textarea id="fam-conditions" name="pre_existing_conditions" rows="2" placeholder="Contoh: Asma, Diabetes" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm"></textarea>
                </div>
            </div>
            <button type="submit" class="w-full min-h-[48px] btn-primary rounded-[14px] font-bold text-sm mt-2">
                Simpan Anggota Keluarga
            </button>
        </form>
    </div>
</div>

<script>
function openAddFamilyModal() {
    document.getElementById('add-family-modal').classList.remove('hidden');
    document.getElementById('fam-name')?.focus();
}
function closeAddFamilyModal() {
    document.getElementById('add-family-modal').classList.add('hidden');
}
function confirmDeleteFamily(btn) {
    const memberName = btn.getAttribute('data-member-name') || 'anggota keluarga ini';
    orionConfirm({
        title: 'Hapus Anggota Keluarga?',
        text: `Data "${memberName}" akan dihapus secara permanen dari daftar anggota keluarga Anda.`,
        confirmText: 'Ya, Hapus',
        cancelText: 'Batal',
        danger: true
    }, function() {
        btn.closest('form').submit();
    });
}
function showFaqModal() {
    orionInfo('Bantuan & FAQ', `
        <div class="space-y-3 text-xs text-[#4A4A48]">
            <div class="p-3.5 bg-[#F5F1EC] rounded-[14px] border border-[#D3CEC6]">
                <strong class="text-[#111111] block mb-1">Bagaimana cara memulai konsultasi?</strong>
                Buka menu <b>Konsultasi Dokter</b>, pilih dokter yang sedang Online, tentukan tanggal &amp; jam praktik (WIB), lalu selesaikan pembayaran.
            </div>
            <div class="p-3.5 bg-[#F5F1EC] rounded-[14px] border border-[#D3CEC6]">
                <strong class="text-[#111111] block mb-1">Bagaimana cara menebus resep obat?</strong>
                Buka menu <b>Resep &amp; Obat</b>, klik <b>Tebus Obat</b>, lalu selesaikan pembayaran agar pesanan langsung masuk antrean Farmasi klinik.
            </div>
            <div class="p-3.5 bg-[#F5F1EC] rounded-[14px] border border-[#D3CEC6]">
                <strong class="text-[#111111] block mb-1">Butuh bantuan lebih lanjut?</strong>
                Hubungi Layanan Pelanggan Orion Clinic di <b>(021) 555-0123</b> atau email <b>support@orionclinic.id</b>.
            </div>
        </div>
    `);
}
document.getElementById('add-family-backdrop')?.addEventListener('click', closeAddFamilyModal);
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAddFamilyModal();
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
