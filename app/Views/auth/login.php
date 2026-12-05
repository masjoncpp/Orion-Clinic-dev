<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="login-screen" class="flex-1 overflow-y-auto bg-[#F5F1EC] px-4 sm:px-6 py-8 sm:py-12 flex flex-col justify-center">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-4">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center min-h-[44px] text-sm font-semibold text-[#4A4A48] hover:text-[#003E7E] transition-colors rounded-[12px] px-1">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <div class="bg-[#FFFFFF] rounded-[24px] border border-[#E7E2DA] orion-card p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto mb-3 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[16px] p-2.5 flex items-center justify-center">
                    <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="44" height="36" class="w-11 h-auto object-contain">
                </div>
                <p class="text-sm font-extrabold text-[#003E7E] tracking-tight">Orion Clinic</p>
                <h1 id="login-title" class="text-xl sm:text-2xl font-extrabold text-[#111111] tracking-tight mt-2">Selamat Datang Kembali</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Masuk ke akun Orion Clinic Anda</p>
            </div>

            <form id="login-form" action="<?= site_url('auth/login') ?>" method="post" class="space-y-4" novalidate>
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
                    <label for="email-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Email</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                        <input type="email" id="email-input" name="email" autocomplete="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required
                            aria-describedby="email-error"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                    <p id="email-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 hidden"></p>
                </div>

                <div>
                    <label for="password-input" class="block text-sm font-semibold text-[#111111] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" id="password-input" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required
                            aria-describedby="password-error"
                            class="w-full min-h-[48px] pl-12 pr-14 py-3 border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="togglePass('password-input', this)" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false"
                            class="absolute right-1 top-1/2 -translate-y-1/2 w-11 h-11 flex items-center justify-center rounded-[12px] text-[#5C5B57] hover:text-[#111111] hover:bg-[#EBE7E1] transition-colors">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <p id="password-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-1.5 hidden"></p>
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="orionInfo('Bantuan Pemulihan Kata Sandi', 'Fitur atur ulang kata sandi mandiri belum aktif. Silakan kirim permintaan pemulihan akun dari email terdaftar Anda ke <strong>admin@orionclinic.id</strong> pada jam operasional klinik (Senin–Jumat, 08.00–17.00 WIB).')"
                        class="text-sm text-[#003E7E] font-bold hover:underline min-h-[44px] inline-flex items-center px-1 rounded-[12px]">
                        Lupa kata sandi?
                    </button>
                </div>

                <button id="login-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm sm:text-base">
                    Masuk Akun
                </button>
            </form>

            <p class="text-center mt-6 text-sm text-[#4A4A48]">
                Belum punya akun?
                <a href="<?= site_url('auth/register') ?>" class="inline-flex items-center min-h-[44px] px-1 text-[#003E7E] font-bold hover:underline">Daftar Akun</a>
            </p>
        </div>
    </div>
</div>
<script>
function togglePass(id, btn) {
    var input = document.getElementById(id);
    if (!input) return;
    var isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.classList.toggle('text-[#003E7E]', isHidden);
}

document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('login-form');
    var emailInput = document.getElementById('email-input');
    var passInput = document.getElementById('password-input');
    var emailErr = document.getElementById('email-error');
    var passErr = document.getElementById('password-error');
    var submitBtn = document.getElementById('login-submit-btn');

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
            var valid = true;
            var emailVal = emailInput.value.trim();
            if (!emailVal) {
                setFieldError(emailInput, emailErr, 'Kolom Email wajib diisi dengan alamat email terdaftar Anda.');
                valid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                setFieldError(emailInput, emailErr, 'Format Email belum sesuai. Contoh: nama@email.com.');
                valid = false;
            } else {
                setFieldError(emailInput, emailErr, '');
            }

            if (!passInput.value) {
                setFieldError(passInput, passErr, 'Kolom Kata Sandi wajib diisi.');
                valid = false;
            } else {
                setFieldError(passInput, passErr, '');
            }

            if (!valid) {
                e.preventDefault();
                var firstInvalid = form.querySelector('[aria-invalid="true"]');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Memproses...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
