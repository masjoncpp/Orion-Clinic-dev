<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="register-screen" class="flex flex-col h-full bg-[#FFFFFF] md:flex-row overflow-hidden">
    <!-- Desktop Brand Panel -->
    <div class="hidden md:flex md:w-1/2 bg-[#003E7E] items-center justify-center p-12 text-white text-center relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.18] rounded-full blur-3xl"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.12) 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
        </div>
        <div class="relative z-10 max-w-sm">
            <img src="<?= base_url('assets/logoorion.png') ?>" alt="Orion Clinic" class="w-28 h-28 mx-auto mb-7 bg-[#FFFFFF] p-4 rounded-[24px] shadow-xl shadow-black/15 object-contain">
            <h2 class="text-3xl font-extrabold tracking-tight mb-3">Buat Akun Pasien</h2>
            <p class="text-base text-[#D9E7F6] leading-relaxed">Akses konsultasi dokter terverifikasi, rekam medis digital, dan layanan farmasi dalam satu akun.</p>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="flex-1 overflow-y-auto px-5 sm:px-8 py-8 bg-[#FFFFFF]">
        <div class="mx-auto w-full max-w-md">
            <a href="<?= site_url('auth/login') ?>" class="inline-flex items-center min-h-[40px] text-xs font-semibold text-[#5C5B57] hover:text-[#003E7E] mb-4 transition-colors">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Halaman Masuk
            </a>

            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-[#111111] tracking-tight">Buat Akun Baru</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Daftar gratis untuk mulai menggunakan Orion Clinic</p>
            </div>

            <form id="register-form" action="<?= site_url('auth/register') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[14px] text-sm font-medium border border-red-200">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php $errors = session('errors'); ?>
                <?php if (!empty($errors)): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[14px] text-sm font-medium border border-red-200 space-y-1">
                        <?php foreach ((array) $errors as $err): ?>
                            <p>&bull; <?= esc($err) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="fullname-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <input type="text" id="fullname-input" name="name" autocomplete="name" value="<?= esc(old('name')) ?>" required minlength="3" placeholder="Nama lengkap Anda"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                </div>

                <div>
                    <label for="reg-email-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-1.5">Email</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                        <input type="email" id="reg-email-input" name="email" autocomplete="email" value="<?= esc(old('email')) ?>" required placeholder="nama@email.com"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                </div>

                <div>
                    <label for="phone-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-1.5">Nomor Telepon</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <input type="tel" id="phone-input" name="phone" autocomplete="tel" inputmode="numeric" value="<?= esc(old('phone')) ?>" required minlength="10" maxlength="15" placeholder="08xxxxxxxxxx"
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                </div>

                <!-- Finding #3: Kata Sandi minimal 8 karakter -->
                <div>
                    <label for="reg-password-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" id="reg-password-input" name="password" autocomplete="new-password" required minlength="8" placeholder="Minimal 8 karakter"
                            aria-describedby="password-hint"
                            class="w-full min-h-[48px] pl-12 pr-12 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleRegPass('reg-password-input', this)" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-[10px] text-[#5C5B57] hover:text-[#111111]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="password-hint" class="text-xs text-[#5C5B57] mt-1">Gunakan minimal 8 karakter untuk keamanan akun Anda.</p>
                </div>

                <!-- Finding #4: Konfirmasi Kata Sandi -->
                <div>
                    <label for="reg-password-confirm-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <input type="password" id="reg-password-confirm-input" name="password_confirm" autocomplete="new-password" required minlength="8" placeholder="Ulangi kata sandi"
                            aria-describedby="password-match-msg"
                            class="w-full min-h-[48px] pl-12 pr-12 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="toggleRegPass('reg-password-confirm-input', this)" aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi" aria-pressed="false"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-[10px] text-[#5C5B57] hover:text-[#111111]">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <p id="password-match-msg" class="text-xs mt-1 hidden" aria-live="polite"></p>
                </div>

                <div class="flex items-start gap-3 pt-1">
                    <input type="checkbox" id="terms-checkbox" required
                        class="mt-0.5 w-5 h-5 accent-[#003E7E] border-[#D3CEC6] rounded cursor-pointer flex-shrink-0">
                    <label for="terms-checkbox" class="text-sm text-[#4A4A48] leading-snug cursor-pointer">
                        Saya menyetujui <span class="text-[#003E7E] font-semibold">Syarat &amp; Ketentuan</span> serta <span class="text-[#003E7E] font-semibold">Kebijakan Privasi</span> Orion Clinic.
                    </label>
                </div>

                <button type="submit" class="w-full min-h-[50px] btn-primary rounded-[16px] font-bold text-sm sm:text-base mt-2">
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-center mt-6 text-sm text-[#4A4A48]">
                Sudah punya akun?
                <a href="<?= site_url('auth/login') ?>" class="text-[#003E7E] font-bold hover:underline ml-1">Masuk</a>
            </p>
        </div>
    </div>
</div>
<script>
function toggleRegPass(id, btn) {
    const input = document.getElementById(id);
    if (!input) return;
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.classList.toggle('text-[#003E7E]', isHidden);
}

document.addEventListener('DOMContentLoaded', function() {
    const passInput = document.getElementById('reg-password-input');
    const confirmInput = document.getElementById('reg-password-confirm-input');
    const matchMsg = document.getElementById('password-match-msg');

    function validateMatch() {
        const p = passInput.value;
        const c = confirmInput.value;
        if (!c) {
            matchMsg.classList.add('hidden');
            confirmInput.setCustomValidity('');
            return;
        }
        matchMsg.classList.remove('hidden');
        if (p === c) {
            matchMsg.textContent = 'Kata sandi cocok.';
            matchMsg.className = 'text-xs mt-1 font-semibold text-emerald-700';
            confirmInput.setCustomValidity('');
        } else {
            matchMsg.textContent = 'Konfirmasi kata sandi tidak cocok.';
            matchMsg.className = 'text-xs mt-1 font-semibold text-red-700';
            confirmInput.setCustomValidity('Konfirmasi kata sandi tidak cocok.');
        }
    }

    if (passInput && confirmInput) {
        passInput.addEventListener('input', validateMatch);
        confirmInput.addEventListener('input', validateMatch);
    }
});
</script>
<?= $this->endSection() ?>
