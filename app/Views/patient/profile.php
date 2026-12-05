<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$displayName  = (string) ($user['name'] ?? session()->get('name') ?? 'Pengguna');
$displayEmail = (string) ($user['email'] ?? session()->get('email') ?? '-');
$displayPhone = (string) ($user['phone'] ?? session()->get('phone') ?? '-');
$userInitials = mb_strtoupper(mb_substr(trim($displayName), 0, 2));
?>
<div id="profile-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <!-- Profile Header -->
        <header class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-14 md:pb-16">
            <div class="max-w-2xl mx-auto">
                <h1 class="text-lg sm:text-[22px] font-extrabold text-white mb-4">Profil Saya</h1>
                <div class="flex items-center">
                    <div class="w-14 h-14 rounded-full bg-white/15 border border-white/25 text-white font-extrabold text-lg flex items-center justify-center mr-4 flex-shrink-0" aria-hidden="true">
                        <?= esc($userInitials ?: 'PS') ?>
                    </div>
                    <div class="min-w-0">
                        <p class="text-base sm:text-lg font-extrabold text-white truncate"><?= esc($displayName) ?></p>
                        <p class="text-[#D9E7F6] text-xs sm:text-sm mt-0.5 truncate"><?= esc($displayEmail) ?></p>
                        <p class="font-mono-data text-[#D9E7F6] text-xs mt-0.5"><?= esc($displayPhone) ?></p>
                    </div>
                </div>
            </div>
        </header>

        <div class="px-4 sm:px-6 max-w-2xl mx-auto">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="mt-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Family Members -->
            <section class="-mt-8 mb-5 relative z-10" aria-labelledby="family-heading">
                <div class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card">
                    <div class="flex items-center justify-between gap-2 mb-3.5">
                        <h2 id="family-heading" class="font-bold text-[#111111] text-base">Anggota Keluarga</h2>
                        <button id="open-add-family-btn" type="button" onclick="openAddFamilyModal(this)"
                            class="min-h-[44px] text-xs text-[#003E7E] font-bold bg-[#EDF4FC] border border-[#BFDBFE] px-4 py-2 rounded-[12px] hover:bg-[#dbeafe] transition-colors">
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
                            <div class="flex items-center p-3.5 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] gap-3">
                                <div class="w-10 h-10 <?= ($member['gender'] ?? '') === 'female' ? 'bg-[#E8F7F6] text-[#0E6F69]' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-full flex items-center justify-center flex-shrink-0 font-bold text-xs" aria-hidden="true">
                                    <?= esc(mb_strtoupper(mb_substr($member['name'] ?? 'K', 0, 1))) ?>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-bold text-[#111111] text-sm truncate"><?= esc($member['name']) ?></h3>
                                    <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($member['relation']) ?> &bull; <?= esc($age) ?></p>
                                </div>
                                <form action="<?= base_url('patient/family/delete/' . (int) $member['id']) ?>" method="POST" class="form-del-family">
                                    <?= csrf_field() ?>
                                    <button type="button"
                                        data-member-name="<?= esc($member['name']) ?>"
                                        aria-label="Hapus anggota keluarga <?= esc($member['name']) ?>"
                                        onclick="confirmDeleteFamily(this)"
                                        class="w-11 h-11 text-[#B91C1C] hover:bg-red-50 rounded-full transition-colors flex items-center justify-center">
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
            <div class="bg-[#FFFFFF] rounded-[24px] orion-card overflow-hidden mb-5 divide-y divide-[#E7E2DA]">
                <a href="<?= base_url('patient/edit_profile') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Edit Profil &amp; Info Medis</span>
                </a>

                <a href="<?= base_url('patient/payments') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-[#E8F7F6] text-[#0E6F69] rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Riwayat Pembayaran</span>
                </a>

                <a href="<?= base_url('patient/notifications') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Notifikasi</span>
                </a>

                <button type="button" onclick="showFaqModal()" class="w-full min-h-[56px] flex items-center p-4 hover:bg-[#F9F8F6] transition-colors">
                    <div class="w-10 h-10 bg-amber-50 text-amber-800 rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#111111] text-sm">Bantuan &amp; FAQ</span>
                </button>
            </div>

            <!-- Keluar Akun -->
            <div class="bg-[#FFFFFF] rounded-[24px] border border-red-200 overflow-hidden mb-6 orion-card">
                <a href="<?= base_url('logout') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-red-50 transition-colors">
                    <div class="w-10 h-10 bg-red-50 text-[#B91C1C] rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#B91C1C] text-sm">Keluar Akun</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Keluarga -->
<div id="add-family-modal" role="dialog" aria-modal="true" aria-labelledby="add-family-title"
     class="fixed inset-0 z-50 hidden flex items-end sm:items-center justify-center">
    <div id="add-family-backdrop" aria-hidden="true" class="absolute inset-0 bg-[#001A38]/55"></div>
    <div class="relative w-full sm:w-[460px] bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] p-6 slide-up-fast max-h-[90vh] overflow-y-auto shadow-2xl border border-[#D3CEC6]">
        <div class="flex items-center justify-between mb-4 gap-2">
            <h2 id="add-family-title" class="font-extrabold text-lg text-[#111111]">Tambah Anggota Keluarga</h2>
            <button type="button" onclick="closeAddFamilyModal()" aria-label="Tutup dialog tambah keluarga"
                class="w-11 h-11 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] flex items-center justify-center text-[#4A4A48] flex-shrink-0">
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="add-family-form" action="<?= base_url('patient/family/add') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="fam-name" class="block text-sm font-semibold text-[#111111] mb-1.5">Nama Lengkap</label>
                <input type="text" id="fam-name" name="name" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm">
            </div>
            <div>
                <label for="fam-relation" class="block text-sm font-semibold text-[#111111] mb-1.5">Hubungan</label>
                <select id="fam-relation" name="relation" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm">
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
                    <label for="fam-dob" class="block text-sm font-semibold text-[#111111] mb-1.5">Tanggal Lahir</label>
                    <input type="date" id="fam-dob" name="date_of_birth" required max="<?= date('Y-m-d') ?>" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="fam-gender" class="block text-sm font-semibold text-[#111111] mb-1.5">Jenis Kelamin</label>
                    <select id="fam-gender" name="gender" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2.5 text-sm">
                        <option value="male">Laki-laki</option>
                        <option value="female">Perempuan</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-blood" class="block text-sm font-semibold text-[#111111] mb-1.5">Golongan Darah</label>
                    <select id="fam-blood" name="blood_type" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3.5 py-2.5 text-sm">
                        <option value="">Pilih Golongan Darah</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="AB">AB</option>
                        <option value="O">O</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-allergies" class="block text-sm font-semibold text-[#111111] mb-1.5">Riwayat Alergi (Opsional)</label>
                    <textarea id="fam-allergies" name="allergies" rows="2" placeholder="Contoh: Kacang, Penisilin" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="fam-conditions" class="block text-sm font-semibold text-[#111111] mb-1.5">Penyakit Bawaan (Opsional)</label>
                    <textarea id="fam-conditions" name="pre_existing_conditions" rows="2" placeholder="Contoh: Asma, Diabetes" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm"></textarea>
                </div>
            </div>
            <button id="add-family-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm mt-2">
                Simpan Anggota Keluarga
            </button>
        </form>
    </div>
</div>

<script>
var lastFamilyTrigger = null;

function openAddFamilyModal(triggerEl) {
    lastFamilyTrigger = triggerEl || document.activeElement;
    document.getElementById('add-family-modal').classList.remove('hidden');
    document.getElementById('fam-name')?.focus();
}

function closeAddFamilyModal() {
    var modal = document.getElementById('add-family-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    if (lastFamilyTrigger && typeof lastFamilyTrigger.focus === 'function') {
        lastFamilyTrigger.focus();
    }
}

function confirmDeleteFamily(btn) {
    var memberName = btn.getAttribute('data-member-name') || 'anggota keluarga ini';
    orionConfirm({
        title: 'Hapus Anggota Keluarga?',
        text: 'Data "' + memberName + '" akan dihapus secara permanen dari daftar anggota keluarga Anda.',
        confirmText: 'Ya, Hapus',
        cancelText: 'Batal',
        danger: true
    }, function() {
        btn.closest('form').submit();
    });
}

function showFaqModal() {
    orionInfo('Bantuan & FAQ',
        '<div class="space-y-3 text-xs text-[#4A4A48]">'
        + '<div class="p-3.5 bg-[#F5F1EC] rounded-[16px] border border-[#D3CEC6]">'
        + '<strong class="text-[#111111] block mb-1">Bagaimana cara memulai konsultasi?</strong>'
        + 'Buka menu <b>Konsultasi Dokter</b>, pilih dokter yang sedang Online, tentukan tanggal dan jam praktik (Senin–Jumat, 08:00–17:00 WIB), lalu kirim konfirmasi pembayaran. Setelah admin memverifikasi pembayaran dan dokter menerima jadwal, ruang chat dibuka.'
        + '</div>'
        + '<div class="p-3.5 bg-[#F5F1EC] rounded-[16px] border border-[#D3CEC6]">'
        + '<strong class="text-[#111111] block mb-1">Bagaimana cara menebus resep obat?</strong>'
        + 'Buka menu <b>Resep &amp; Obat</b>, pilih <b>Tebus Obat</b>, lalu kirim konfirmasi pembayaran. Setelah status berubah dari <b>Menunggu Verifikasi</b> menjadi <b>Lunas</b>, pesanan masuk ke antrean Farmasi klinik.'
        + '</div>'
        + '<div class="p-3.5 bg-[#F5F1EC] rounded-[16px] border border-[#D3CEC6]">'
        + '<strong class="text-[#111111] block mb-1">Butuh bantuan lebih lanjut?</strong>'
        + 'Hubungi Admin Orion Clinic melalui email <b>admin@orionclinic.id</b> pada jam layanan Senin–Jumat, 08:00–17:00 WIB.'
        + '</div>'
        + '</div>'
    );
}

document.getElementById('add-family-form')?.addEventListener('submit', function() {
    var btn = document.getElementById('add-family-submit-btn');
    if (btn) {
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';
    }
});

document.getElementById('add-family-backdrop')?.addEventListener('click', closeAddFamilyModal);
document.addEventListener('keydown', function(e) {
    var modal = document.getElementById('add-family-modal');
    if (modal && !modal.classList.contains('hidden')) {
        if (e.key === 'Escape') {
            closeAddFamilyModal();
        } else if (window.orionTrapFocus) {
            window.orionTrapFocus(modal, e);
        }
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
