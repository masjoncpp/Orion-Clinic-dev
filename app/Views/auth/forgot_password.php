<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div id="forgot-password-screen" class="flex-1 overflow-y-auto bg-[#F5F1EC] px-4 sm:px-6 py-8 sm:py-12 flex flex-col justify-center">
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
                <h1 class="text-xl sm:text-2xl font-extrabold text-[#111111] tracking-tight mt-2">Pulihkan Kata Sandi</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Masukkan alamat email akun Anda untuk menerima tautan atur ulang kata sandi</p>
            </div>

            <form id="forgot-form" action="<?= site_url('auth/forgot-password') ?>" method="post" class="space-y-4" novalidate>
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div role="status" class="bg-emerald-50 text-emerald-800 p-4 rounded-[16px] text-sm font-medium border border-emerald-200">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="forgot-email-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Email Akun</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                        <input type="email" id="forgot-email-input" name="email" autocomplete="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required
                            <?= !empty($errors['email']) ? 'aria-invalid="true"' : '' ?> aria-describedby="forgot-email-error"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border <?= !empty($errors['email']) ? 'border-[#DC2626]' : 'border-[#D3CEC6]' ?> rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                    <p id="forgot-email-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 <?= !empty($errors['email']) ? '' : 'hidden' ?>">
                        <?= esc($errors['email'] ?? '') ?>
                    </p>
                </div>

                <button id="forgot-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm sm:text-base mt-2">
                    Kirim Tautan Pemulihan
                </button>
            </form>

            <p class="text-center mt-6 text-sm text-[#4A4A48]">
                Sudah ingat kata sandi Anda?
                <a href="<?= site_url('auth/login') ?>" class="inline-flex items-center min-h-[44px] px-1 text-[#003E7E] font-bold hover:underline">Masuk Akun</a>
            </p>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('forgot-form');
    var emailInput = document.getElementById('forgot-email-input');
    var emailErr = document.getElementById('forgot-email-error');
    var submitBtn = document.getElementById('forgot-submit-btn');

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

    if (form) {
        form.addEventListener('submit', function(e) {
            var emailVal = emailInput.value.trim();

            if (!emailVal || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setFieldError(emailInput, emailErr, 'Masukkan alamat email yang valid.');
                e.preventDefault();
                emailInput.focus();
                return;
            }

            setFieldError(emailInput, emailErr, '');

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
