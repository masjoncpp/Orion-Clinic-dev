<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="edit-profile-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in w-full">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
        <a href="<?= base_url('patient/profile') ?>" aria-label="Kembali ke Profil"
            class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">Edit Profil &amp; Info Medis</h1>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-20 mx-auto w-full max-w-2xl">
        <div class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 border border-[#E7E2DA] shadow-sm">
            <form action="<?= base_url('patient/profile/update') ?>" method="POST" class="space-y-5">
                <?= csrf_field() ?>

                <div>
                    <h2 class="font-extrabold text-[#111111] text-sm mb-4 flex items-center">
                        <span class="w-2 h-2 bg-[#003E7E] rounded-full mr-2" aria-hidden="true"></span>
                        Informasi Akun Dasar
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="prof-name" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Nama Lengkap</label>
                            <input type="text" id="prof-name" name="name" value="<?= esc($user['name'] ?? '') ?>" required minlength="3"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="prof-email" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Email</label>
                            <input type="email" id="prof-email" name="email" value="<?= esc($user['email'] ?? '') ?>" required
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-phone" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Nomor Telepon Pribadi</label>
                            <input type="tel" id="prof-phone" name="phone" value="<?= esc($user['phone'] ?? '') ?>" placeholder="081234567890" required
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#E7E2DA]">
                    <h2 class="font-extrabold text-[#111111] text-sm mb-4 flex items-center">
                        <span class="w-2 h-2 bg-[#1BA098] rounded-full mr-2" aria-hidden="true"></span>
                        Informasi Medis Dasar
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="prof-dob" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Tanggal Lahir</label>
                            <input type="date" id="prof-dob" name="date_of_birth" value="<?= esc($patient['date_of_birth'] ?? '') ?>"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="prof-gender" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Jenis Kelamin</label>
                            <select id="prof-gender" name="gender" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="male" <?= ($patient['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="female" <?= ($patient['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="prof-blood" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Golongan Darah</label>
                            <select id="prof-blood" name="blood_type" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="">-- Pilih --</option>
                                <option value="A" <?= ($patient['blood_type'] ?? '') === 'A' ? 'selected' : '' ?>>A</option>
                                <option value="B" <?= ($patient['blood_type'] ?? '') === 'B' ? 'selected' : '' ?>>B</option>
                                <option value="AB" <?= ($patient['blood_type'] ?? '') === 'AB' ? 'selected' : '' ?>>AB</option>
                                <option value="O" <?= ($patient['blood_type'] ?? '') === 'O' ? 'selected' : '' ?>>O</option>
                            </select>
                        </div>
                        <div>
                            <label for="prof-em-phone" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Telepon Darurat</label>
                            <input type="tel" id="prof-em-phone" name="emergency_contact_phone" value="<?= esc($patient['emergency_contact_phone'] ?? '') ?>" placeholder="081234567890"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-em-name" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Nama Kontak Darurat</label>
                            <input type="text" id="prof-em-name" name="emergency_contact" value="<?= esc($patient['emergency_contact'] ?? '') ?>" placeholder="Nama kerabat yang dapat dihubungi"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-address" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Alamat Lengkap</label>
                            <textarea id="prof-address" name="address" rows="2" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm"><?= esc($patient['address'] ?? '') ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-allergies" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Riwayat Alergi (Opsional)</label>
                            <textarea id="prof-allergies" name="allergies" rows="2" placeholder="Sebutkan jika ada (misal: Penisilin, kacang)" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm"><?= esc($patient['allergies'] ?? '') ?></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="prof-conditions" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Penyakit Bawaan (Opsional)</label>
                            <textarea id="prof-conditions" name="pre_existing_conditions" rows="2" placeholder="Sebutkan jika ada (misal: Asma, diabetes)" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-[#111111] text-sm"><?= esc($patient['pre_existing_conditions'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full min-h-[48px] btn-primary px-6 py-3.5 rounded-[16px] text-sm font-bold">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
