<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$errors    = $errors ?? (session()->getFlashdata('errors') ?? []);
$formError = $formError ?? session()->getFlashdata('error');
?>
<div id="reset-password-screen" class="flex-1 overflow-y-auto bg-[#F5F1EC] px-4 sm:px-6 py-8 sm:py-12 flex flex-col justify-center">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-4">
            <a href="<?= site_url('auth/login') ?>" class="inline-flex items-center min-h-[44px] text-sm font-semibold text-[#4A4A48] hover:text-[#003E7E] transition-colors rounded-[12px] px-1">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Masuk Akun
            </a>
        </div>

        <div class="bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] orion-card p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto mb-3 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[16px] p-2.5 flex items-center justify-center">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="44" height="36" class="w-11 h-auto object-contain">
                </div>
                <p class="text-sm font-extrabold text-[#003E7E] tracking-tight">Orion Clinic</p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#111111] tracking-tight mt-2">Buat Kata Sandi Baru</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Masukkan kata sandi baru minimal 8 karakter untuk mengamankan akun Anda</p>
            </div>

            <form id="reset-form" action="<?= site_url('auth/reset-password') ?>" method="post" class="space-y-4" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= esc($token ?? '') ?>">

                <?php if (session()->getFlashdata('success')): ?>
                    <div role="status" class="bg-emerald-50 text-emerald-800 p-4 rounded-[16px] text-sm font-medium border border-emerald-200">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($formError)): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                        <?= esc($formError) ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="reset-password-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Kata Sandi Baru</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" id="reset-password-input" name="password" autocomplete="new-password" required minlength="8" placeholder="Minimal 8 karakter"
                            <?= !empty($errors['password']) ? 'aria-invalid="true"' : '' ?> aria-describedby="reset-password-hint reset-password-error"
                            class="w-full min-h-[48px] pl-12 pr-14 py-3 border <?= !empty($errors['password']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleResetPass('reset-password-input', this)" aria-label="Tampilkan atau sembunyikan kata sandi baru" aria-pressed="false"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-[12px] text-[#5C5B57] hover:text-[#111111] hover:bg-[#EBE7E1]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="reset-password-hint" class="text-xs text-[#5C5B57] mt-1">Minimal 8 karakter; padukan huruf dan angka agar lebih kuat.</p>

                    <div id="reset-strength-wrap" class="mt-2 hidden" aria-live="polite">
                        <div class="grid grid-cols-3 gap-1.5 mb-1" aria-hidden="true">
                            <span id="reset-str-1" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                            <span id="reset-str-2" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                            <span id="reset-str-3" class="h-1.5 rounded-full bg-[#E7E2DA]"></span>
                        </div>
                        <p id="reset-str-label" class="text-xs font-semibold text-[#5C5B57]"></p>
                    </div>

                    <p id="reset-password-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['password']) ? '' : 'hidden' ?>">
                        <?= esc($errors['password'] ?? '') ?>
                    </p>
                </div>

                <div>
                    <label for="reset-password-confirm-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <input type="password" id="reset-password-confirm-input" name="password_confirm" autocomplete="new-password" required minlength="8" placeholder="Ulangi kata sandi baru"
                            <?= !empty($errors['password_confirm']) ? 'aria-invalid="true"' : '' ?> aria-describedby="reset-match-msg"
                            class="w-full min-h-[48px] pl-12 pr-14 py-3 border <?= !empty($errors['password_confirm']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleResetPass('reset-password-confirm-input', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" aria-pressed="false"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-[12px] text-[#5C5B57] hover:text-[#111111] hover:bg-[#EBE7E1]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="reset-match-msg" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['password_confirm']) ? '' : 'hidden' ?>">
                        <?= esc($errors['password_confirm'] ?? '') ?>
                    </p>
                </div>

                <button id="reset-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm sm:text-base mt-2">
                    Simpan Kata Sandi Baru
                </button>
            </form>
        </div>
    </div>
</div>
<script>
function toggleResetPass(id, btn) {
    var input = document.getElementById(id);
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.classList.toggle('text-[#003E7E]', isHidden);
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('reset-form');
    var passInput = document.getElementById('reset-password-input');
    var confirmInput = document.getElementById('reset-password-confirm-input');
    var passErr = document.getElementById('reset-password-error');
    var matchMsg = document.getElementById('reset-match-msg');
    var submitBtn = document.getElementById('reset-submit-btn');
    var strWrap = document.getElementById('reset-strength-wrap');
    var strBars = [document.getElementById('reset-str-1'), document.getElementById('reset-str-2'), document.getElementById('reset-str-3')];
    var strLabel = document.getElementById('reset-str-label');

    function setFieldError(input, errEl, msg) {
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

    if (passInput && strWrap) {
        passInput.addEventListener('input', function() {
            var val = passInput.value;
            if (!val) {
                strWrap.classList.add('hidden');
                return;
            }
            strWrap.classList.remove('hidden');
            var score = 1;
            if (val.length >= 8 && (/[a-zA-Z]/.test(val) && /[0-9]/.test(val))) score = 2;
            if (val.length >= 10 && /[a-z]/.test(val) && /[A-Z]/.test(val) && /[0-9]/.test(val)) score = 3;
            var colors = ['bg-[#DC2626]', 'bg-amber-600', 'bg-emerald-600'];
            var labels = ['Lemah', 'Cukup kuat', 'Kuat'];
            strBars.forEach(function(bar, idx) {
                bar.className = 'h-1.5 rounded-full ' + (idx < score ? colors[score - 1] : 'bg-[#E7E2DA]');
            });
            strLabel.textContent = 'Kekuatan kata sandi: ' + labels[score - 1];
        });
    }

    if (form) {
        form.addEventListener('submit', function(e) {
            var valid = true;
            if (passInput.value.length < 8) {
                setFieldError(passInput, passErr, 'Kata sandi baru minimal 8 karakter.');
                valid = false;
            } else {
                setFieldError(passInput, passErr, '');
            }

            if (!confirmInput.value) {
                setFieldError(confirmInput, matchMsg, 'Konfirmasi kata sandi wajib diisi.');
                valid = false;
            } else if (confirmInput.value !== passInput.value) {
                setFieldError(confirmInput, matchMsg, 'Konfirmasi kata sandi tidak cocok dengan kata sandi baru.');
                valid = false;
            } else {
                setFieldError(confirmInput, matchMsg, '');
            }

            if (!valid) {
                e.preventDefault();
                var firstInvalid = form.querySelector('[aria-invalid="true"]');
                if (firstInvalid) firstInvalid.focus();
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
