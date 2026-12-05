<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = (array) (session('errors') ?? []); ?>
<div id="register-screen" class="flex-1 overflow-y-auto bg-[#F5F1EC] px-4 sm:px-6 py-8 sm:py-10">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-4">
            <a href="<?= site_url('auth/login') ?>" class="inline-flex items-center min-h-[44px] text-sm font-semibold text-[#4A4A48] hover:text-[#003E7E] transition-colors rounded-[12px] px-1">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Halaman Masuk
            </a>
        </div>

        <div class="bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] orion-card p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto mb-3 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[16px] p-2.5 flex items-center justify-center">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="44" height="36" class="w-11 h-auto object-contain">
                </div>
                <p class="text-sm font-extrabold text-[#003E7E] tracking-tight">Orion Clinic</p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#111111] tracking-tight mt-2">Buat Akun Pasien</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Daftar untuk mulai menggunakan Orion Clinic</p>
            </div>

            <form id="register-form" action="<?= site_url('auth/register') ?>" method="post" class="space-y-4" novalidate>
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200 space-y-1">
                        <p class="font-bold">Periksa kembali data pendaftaran Anda:</p>
                        <?php foreach ($errors as $err): ?>
                            <p>&bull; <?= esc($err) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="fullname-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <input type="text" id="fullname-input" name="name" autocomplete="name" value="<?= esc(old('name')) ?>" required minlength="3" placeholder="Nama lengkap Anda"
                            <?= !empty($errors['name']) ? 'aria-invalid="true"' : '' ?> aria-describedby="name-error"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border <?= !empty($errors['name']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                    <p id="name-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['name']) ? '' : 'hidden' ?>">
                        <?= esc($errors['name'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <label for="reg-email-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Email</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                        <input type="email" id="reg-email-input" name="email" autocomplete="email" value="<?= esc(old('email')) ?>" required placeholder="nama@email.com"
                            <?= !empty($errors['email']) ? 'aria-invalid="true"' : '' ?> aria-describedby="reg-email-error"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border <?= !empty($errors['email']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                    <p id="reg-email-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['email']) ? '' : 'hidden' ?>">
                        <?= esc($errors['email'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <label for="phone-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Nomor Telepon</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <input type="tel" id="phone-input" name="phone" autocomplete="tel" inputmode="numeric" value="<?= esc(old('phone')) ?>" required minlength="10" maxlength="15" placeholder="08xxxxxxxxxx"
                            <?= !empty($errors['phone']) ? 'aria-invalid="true"' : '' ?> aria-describedby="phone-error"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border <?= !empty($errors['phone']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                    <p id="phone-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['phone']) ? '' : 'hidden' ?>">
                        <?= esc($errors['phone'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <label for="reg-password-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" id="reg-password-input" name="password" autocomplete="new-password" required minlength="8" placeholder="Minimal 8 karakter"
                            <?= !empty($errors['password']) ? 'aria-invalid="true"' : '' ?> aria-describedby="password-hint reg-password-error"
                            class="w-full min-h-[48px] pl-12 pr-14 py-3 border <?= !empty($errors['password']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleRegPass('reg-password-input', this)" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-[12px] text-[#5C5B57] hover:text-[#111111] hover:bg-[#EBE7E1]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="password-hint" class="text-xs text-[#5C5B57] mt-1">Minimal 8 karakter; padukan huruf dan angka agar lebih kuat.</p>

                    <div id="strength-wrap" class="mt-2 hidden" aria-live="polite">
                        <div class="grid grid-cols-3 gap-1.5 mb-1" aria-hidden="true">
                            <span id="str-bar-1" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                            <span id="str-bar-2" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                            <span id="str-bar-3" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                        </div>
                        <p id="str-label" class="text-xs font-semibold text-[#5C5B57]"></p>
                    </div>

                    <p id="reg-password-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['password']) ? '' : 'hidden' ?>">
                        <?= esc($errors['password'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <label for="reg-password-confirm-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <input type="password" id="reg-password-confirm-input" name="password_confirm" autocomplete="new-password" required minlength="8" placeholder="Ulangi kata sandi"
                            <?= !empty($errors['password_confirm']) ? 'aria-invalid="true"' : '' ?> aria-describedby="password-match-msg"
                            class="w-full min-h-[48px] pl-12 pr-14 py-3 border <?= !empty($errors['password_confirm']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleRegPass('reg-password-confirm-input', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" aria-pressed="false"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-[12px] text-[#5C5B57] hover:text-[#111111] hover:bg-[#EBE7E1]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="password-match-msg" class="text-xs mt-1.5 <?= !empty($errors['password_confirm']) ? 'font-semibold text-[#B91C1C]' : 'hidden' ?>" aria-live="polite">
                        <?= esc($errors['password_confirm'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <div class="flex items-start gap-3 pt-1">
                        <input type="checkbox" id="terms-checkbox" required
                            aria-describedby="terms-error"
                            class="mt-1 w-5 h-5 accent-[#003E7E] border-[#D3CEC6] rounded flex-shrink-0">
                        <label for="terms-checkbox" class="text-sm text-[#4A4A48] leading-snug min-h-[44px] py-1">
                            Saya menyetujui
                            <button type="button" onclick="orionInfo('Syarat &amp; Ketentuan', 'Layanan konsultasi Orion Clinic beroperasi Senin sampai Jumat, 08.00 sampai 17.00 WIB. Pembayaran konsultasi dan resep diverifikasi oleh Admin klinik sebelum jadwal atau pesanan obat diproses.')" class="text-[#003E7E] font-bold hover:underline">Syarat &amp; Ketentuan</button>
                            serta
                            <button type="button" onclick="orionInfo('Kebijakan Privasi', 'Data identitas, keluhan, dan rekam medis Anda hanya diakses oleh Anda, dokter yang menangani konsultasi, apoteker untuk penyiapan resep, dan admin klinik untuk verifikasi transaksi.')" class="text-[#003E7E] font-bold hover:underline">Kebijakan Privasi</button>
                            Orion Clinic.
                        </label>
                    </div>
                    <p id="terms-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1 hidden"></p>
                </div>

                <button id="register-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm sm:text-base mt-2">
                    Daftar Akun
                </button>
            </form>

            <p class="text-center mt-6 text-sm text-[#4A4A48]">
                Sudah punya akun?
                <a href="<?= site_url('auth/login') ?>" class="inline-flex items-center min-h-[44px] px-1 text-[#003E7E] font-bold hover:underline">Masuk Akun</a>
            </p>
        </div>
    </div>
</div>
<script>
function toggleRegPass(id, btn) {
    var input = document.getElementById(id);
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.classList.toggle('text-[#003E7E]', isHidden);
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('register-form');
    var nameInput = document.getElementById('fullname-input');
    var emailInput = document.getElementById('reg-email-input');
    var phoneInput = document.getElementById('phone-input');
    var passInput = document.getElementById('reg-password-input');
    var confirmInput = document.getElementById('reg-password-confirm-input');
    var termsInput = document.getElementById('terms-checkbox');
    var matchMsg = document.getElementById('password-match-msg');
    var submitBtn = document.getElementById('register-submit-btn');

    var strengthWrap = document.getElementById('strength-wrap');
    var bars = [
        document.getElementById('str-bar-1'),
        document.getElementById('str-bar-2'),
        document.getElementById('str-bar-3')
    ];
    var strLabel = document.getElementById('str-label');

    function setFieldError(input, errId, msg) {
        var errEl = document.getElementById(errId);
        if (!input || !errEl) return;
        if (msg) {
            errEl.textContent = msg;
            errEl.classList.remove('hidden');
            input.setAttribute('aria-invalid', 'true');
            input.classList.add('border-[#DC2626]');
        } else {
            errEl.textContent = '';
            errEl.classList.add('hidden');
            input.removeAttribute('aria-invalid');
            input.classList.remove('border-[#DC2626]');
        }
    }

    function updateStrength() {
        var val = passInput.value;
        if (!val) {
            strengthWrap.classList.add('hidden');
            return;
        }
        strengthWrap.classList.remove('hidden');
        var score = 0;
        if (val.length >= 8) score++;
        if (/[A-Za-z]/.test(val) && /\d/.test(val)) score++;
        if (val.length >= 12 || /[^A-Za-z0-9]/.test(val)) score++;

        bars.forEach(function(bar) { bar.className = 'h-1.5 rounded-full bg-[#E7E2DA]'; });
        if (score <= 1) {
            bars[0].className = 'h-1.5 rounded-full bg-[#DC2626]';
            strLabel.textContent = 'Kekuatan kata sandi: Lemah (gunakan minimal 8 karakter dengan huruf dan angka)';
            strLabel.className = 'text-xs font-semibold text-[#B91C1C]';
        } else if (score === 2) {
            bars[0].className = 'h-1.5 rounded-full bg-[#D97706]';
            bars[1].className = 'h-1.5 rounded-full bg-[#D97706]';
            strLabel.textContent = 'Kekuatan kata sandi: Sedang';
            strLabel.className = 'text-xs font-semibold text-[#92400E]';
        } else {
            bars.forEach(function(bar) { bar.className = 'h-1.5 rounded-full bg-[#16A34A]'; });
            strLabel.textContent = 'Kekuatan kata sandi: Kuat';
            strLabel.className = 'text-xs font-semibold text-[#166534]';
        }
    }

    function validateMatch() {
        var p = passInput.value;
        var c = confirmInput.value;
        if (!c) {
            matchMsg.classList.add('hidden');
            confirmInput.setCustomValidity('');
            confirmInput.removeAttribute('aria-invalid');
            confirmInput.classList.remove('border-[#DC2626]');
            return;
        }
        matchMsg.classList.remove('hidden');
        if (p === c) {
            matchMsg.textContent = 'Konfirmasi kata sandi cocok.';
            matchMsg.className = 'text-xs mt-1.5 font-semibold text-emerald-800';
            confirmInput.setCustomValidity('');
            confirmInput.removeAttribute('aria-invalid');
            confirmInput.classList.remove('border-[#DC2626]');
        } else {
            matchMsg.textContent = 'Konfirmasi kata sandi tidak cocok dengan Kata Sandi.';
            matchMsg.className = 'text-xs mt-1.5 font-semibold text-[#B91C1C]';
            confirmInput.setCustomValidity('Konfirmasi kata sandi tidak cocok.');
            confirmInput.setAttribute('aria-invalid', 'true');
            confirmInput.classList.add('border-[#DC2626]');
        }
    }

    if (passInput && confirmInput) {
        passInput.addEventListener('input', function() {
            updateStrength();
            validateMatch();
        });
        confirmInput.addEventListener('input', validateMatch);
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            var valid = true;
            if (nameInput.value.trim().length < 3) {
                setFieldError(nameInput, 'name-error', 'Kolom Nama Lengkap minimal 3 karakter.');
                valid = false;
            } else {
                setFieldError(nameInput, 'name-error', '');
            }

            var emailVal = emailInput.value.trim();
            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setFieldError(emailInput, 'reg-email-error', 'Masukkan alamat Email yang valid. Contoh: nama@email.com.');
                valid = false;
            } else {
                setFieldError(emailInput, 'reg-email-error', '');
            }

            var digits = phoneInput.value.replace(/\D/g, '');
            if (digits.length < 10 || digits.length > 15) {
                setFieldError(phoneInput, 'phone-error', 'Nomor Telepon harus terdiri dari 10 sampai 15 digit angka.');
                valid = false;
            } else {
                setFieldError(phoneInput, 'phone-error', '');
            }

            if (passInput.value.length < 8) {
                setFieldError(passInput, 'reg-password-error', 'Kata Sandi minimal 8 karakter.');
                valid = false;
            } else {
                setFieldError(passInput, 'reg-password-error', '');
            }

            if (confirmInput.value !== passInput.value || confirmInput.value.length < 8) {
                validateMatch();
                if (!confirmInput.value) {
                    matchMsg.textContent = 'Kolom Konfirmasi Kata Sandi wajib diisi.';
                    matchMsg.className = 'text-xs mt-1.5 font-semibold text-[#B91C1C]';
                    matchMsg.classList.remove('hidden');
                    confirmInput.setAttribute('aria-invalid', 'true');
                    confirmInput.classList.add('border-[#DC2626]');
                }
                valid = false;
            }

            if (!termsInput.checked) {
                setFieldError(termsInput, 'terms-error', 'Centang persetujuan Syarat & Ketentuan untuk melanjutkan pendaftaran.');
                valid = false;
            } else {
                setFieldError(termsInput, 'terms-error', '');
            }

            if (!valid) {
                e.preventDefault();
                var firstInvalid = form.querySelector('[aria-invalid="true"]');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mendaftarkan...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
