<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$selectedGender = (string) old('gender', $patient['gender'] ?? '');
$selectedBlood  = (string) old('blood_type', $patient['blood_type'] ?? '');
?>
<div id="edit-profile-screen" class="flex flex-col h-full bg-[#F5F1EC] w-full">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('patient/profile') ?>" aria-label="Kembali ke Profil"
            class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111]">Edit Profil &amp; Info Medis</h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 mx-auto w-full max-w-2xl">
        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-4 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 orion-card">
            <form id="edit-profile-form" action="<?= base_url('patient/profile/update') ?>" method="POST" class="space-y-5" novalidate>
                <?= csrf_field() ?>

                <div>
                    <h2 class="font-bold text-[#111111] text-base mb-4">Informasi Akun Dasar</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="prof-name" class="block text-sm font-semibold text-[#111111] mb-1.5">Nama Lengkap</label>
                            <input type="text" id="prof-name" name="name" autocomplete="name" value="<?= esc(old('name', $user['name'] ?? '')) ?>" required minlength="3"
                                aria-describedby="prof-name-err"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                            <p id="prof-name-err" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1 hidden"></p>
                        </div>
                        <div>
                            <label for="prof-email" class="block text-sm font-semibold text-[#111111] mb-1.5">Email</label>
                            <input type="email" id="prof-email" name="email" autocomplete="email" value="<?= esc(old('email', $user['email'] ?? '')) ?>" required
                                aria-describedby="prof-email-err"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                            <p id="prof-email-err" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1 hidden"></p>
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-phone" class="block text-sm font-semibold text-[#111111] mb-1.5">Nomor Telepon Pribadi</label>
                            <input type="tel" id="prof-phone" name="phone" autocomplete="tel" inputmode="numeric" minlength="10" maxlength="15" value="<?= esc(old('phone', $user['phone'] ?? '')) ?>" placeholder="08xxxxxxxxxx" required
                                aria-describedby="prof-phone-err"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                            <p id="prof-phone-err" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1 hidden"></p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E7E2DA]">
                    <h2 class="font-bold text-[#111111] text-base mb-4">Informasi Medis Dasar</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="prof-dob" class="block text-sm font-semibold text-[#111111] mb-1.5">Tanggal Lahir</label>
                            <input type="date" id="prof-dob" name="date_of_birth" max="<?= date('Y-m-d') ?>" value="<?= esc(old('date_of_birth', $patient['date_of_birth'] ?? '')) ?>"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="prof-gender" class="block text-sm font-semibold text-[#111111] mb-1.5">Jenis Kelamin</label>
                            <select id="prof-gender" name="gender" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="" <?= $selectedGender === '' ? 'selected' : '' ?>>Pilih Jenis Kelamin</option>
                                <option value="male" <?= $selectedGender === 'male' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="female" <?= $selectedGender === 'female' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="prof-blood" class="block text-sm font-semibold text-[#111111] mb-1.5">Golongan Darah</label>
                            <select id="prof-blood" name="blood_type" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="">Pilih Golongan Darah</option>
                                <option value="A" <?= $selectedBlood === 'A' ? 'selected' : '' ?>>A</option>
                                <option value="B" <?= $selectedBlood === 'B' ? 'selected' : '' ?>>B</option>
                                <option value="AB" <?= $selectedBlood === 'AB' ? 'selected' : '' ?>>AB</option>
                                <option value="O" <?= $selectedBlood === 'O' ? 'selected' : '' ?>>O</option>
                            </select>
                        </div>
                        <div>
                            <label for="prof-em-phone" class="block text-sm font-semibold text-[#111111] mb-1.5">Telepon Darurat</label>
                            <input type="tel" id="prof-em-phone" name="emergency_contact_phone" inputmode="numeric" maxlength="15" value="<?= esc(old('emergency_contact_phone', $patient['emergency_contact_phone'] ?? '')) ?>" placeholder="08xxxxxxxxxx"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-em-name" class="block text-sm font-semibold text-[#111111] mb-1.5">Nama Kontak Darurat</label>
                            <input type="text" id="prof-em-name" name="emergency_contact" value="<?= esc(old('emergency_contact', $patient['emergency_contact'] ?? '')) ?>" placeholder="Nama kerabat yang dapat dihubungi"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-address" class="block text-sm font-semibold text-[#111111] mb-1.5">Alamat Lengkap</label>
                            <textarea id="prof-address" name="address" rows="2" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm"><?= esc(old('address', $patient['address'] ?? '')) ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-allergies" class="block text-sm font-semibold text-[#111111] mb-1.5">Riwayat Alergi (Opsional)</label>
                            <textarea id="prof-allergies" name="allergies" rows="2" placeholder="Sebutkan jika ada (misal: Penisilin, kacang)" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm"><?= esc(old('allergies', $patient['allergies'] ?? '')) ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-conditions" class="block text-sm font-semibold text-[#111111] mb-1.5">Penyakit Bawaan (Opsional)</label>
                            <textarea id="prof-conditions" name="pre_existing_conditions" rows="2" placeholder="Sebutkan jika ada (misal: Asma, diabetes)" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm"><?= esc(old('pre_existing_conditions', $patient['pre_existing_conditions'] ?? '')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button id="edit-profile-submit" type="submit" class="w-full min-h-[48px] btn-primary px-6 py-3 rounded-[16px] text-sm font-bold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('edit-profile-form');
    var nameEl = document.getElementById('prof-name');
    var emailEl = document.getElementById('prof-email');
    var phoneEl = document.getElementById('prof-phone');
    var submitBtn = document.getElementById('edit-profile-submit');

    function setErr(input, errId, msg) {
        var el = document.getElementById(errId);
        if (!input || !el) return;
        if (msg) {
            el.textContent = msg;
            el.classList.remove('hidden');
            input.setAttribute('aria-invalid', 'true');
            input.classList.add('border-[#DC2626]');
        } else {
            el.textContent = '';
            el.classList.add('hidden');
            input.removeAttribute('aria-invalid');
            input.classList.remove('border-[#DC2626]');
        }
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            var valid = true;
            if (nameEl.value.trim().length < 3) {
                setErr(nameEl, 'prof-name-err', 'Kolom Nama Lengkap minimal 3 karakter.');
                valid = false;
            } else {
                setErr(nameEl, 'prof-name-err', '');
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim())) {
                setErr(emailEl, 'prof-email-err', 'Format Email belum valid.');
                valid = false;
            } else {
                setErr(emailEl, 'prof-email-err', '');
            }

            var digits = phoneEl.value.replace(/\D/g, '');
            if (digits.length < 10 || digits.length > 15) {
                setErr(phoneEl, 'prof-phone-err', 'Nomor Telepon harus terdiri dari 10 sampai 15 digit.');
                valid = false;
            } else {
                setErr(phoneEl, 'prof-phone-err', '');
            }

            if (!valid) {
                e.preventDefault();
                var first = form.querySelector('[aria-invalid="true"]');
                if (first) first.focus();
                return;
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
