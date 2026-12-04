<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="login-screen" class="flex flex-col h-full bg-[#FFFFFF] md:flex-row overflow-hidden">
    <!-- Desktop Brand Panel -->
    <div class="hidden md:flex md:w-1/2 bg-[#003E7E] items-center justify-center p-12 text-white text-center relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-white opacity-[0.04] rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#1BA098] opacity-[0.18] rounded-full blur-3xl"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255,255,255,0.12) 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>
        </div>
        <div class="relative z-10 max-w-sm">
            <img src="<?= base_url('assets/logoorion.png') ?>" alt="Orion Clinic" class="w-28 h-28 mx-auto mb-7 bg-[#FFFFFF] p-4 rounded-[24px] shadow-xl shadow-black/15 object-contain">
            <h2 class="text-3xl font-extrabold tracking-tight mb-3">Orion Clinic</h2>
            <p class="text-base text-[#D9E7F6] leading-relaxed">Layanan konsultasi medis, rekam kesehatan digital, dan farmasi terpadu untuk keluarga.</p>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="flex-1 overflow-y-auto px-5 sm:px-8 py-8 flex flex-col justify-center bg-[#FFFFFF]">
        <div class="mx-auto w-full max-w-md">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center min-h-[40px] text-xs font-semibold text-[#5C5B57] hover:text-[#003E7E] mb-6 transition-colors">
                <svg class="w-4 h-4 mr-1.5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Beranda
            </a>

            <div class="text-center md:text-left mb-7">
                <img src="<?= base_url('assets/logoorion.png') ?>" alt="Orion Clinic" class="mx-auto md:mx-0 mb-4 w-16 h-16 object-contain md:hidden">
                <h1 id="login-title" class="text-2xl font-extrabold text-[#111111] tracking-tight">Selamat Datang Kembali</h1>
                <p class="text-[#5C5B57] text-sm mt-1">Masuk ke akun Orion Clinic Anda</p>
            </div>

            <form action="<?= site_url('auth/login') ?>" method="post" class="space-y-4">
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div role="status" class="bg-emerald-50 text-emerald-800 p-4 rounded-[14px] text-sm font-medium border border-emerald-200">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[14px] text-sm font-medium border border-red-200">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="email-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-2">Email</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                        </svg>
                        <input type="email" id="email-input" name="email" autocomplete="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required
                            class="w-full min-h-[48px] pl-12 pr-4 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                    </div>
                </div>

                <div>
                    <label for="password-input" class="block text-xs font-bold uppercase tracking-wider text-[#4A4A48] mb-2">Kata Sandi</label>
                    <div class="relative">
                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input type="password" id="password-input" name="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required
                            class="w-full min-h-[48px] pl-12 pr-12 py-3 border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57] bg-[#F9F8F6] focus:bg-[#FFFFFF] transition-colors">
                        <button type="button" onclick="togglePass('password-input', this)" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-10 h-10 flex items-center justify-center rounded-[10px] text-[#5C5B57] hover:text-[#111111] transition-colors">
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="orionInfo('Lupa Kata Sandi?', 'Silakan hubungi layanan pelanggan Orion Clinic di <strong>support@orionclinic.id</strong> atau WhatsApp Admin untuk bantuan pemulihan akun Anda.')"
                        class="text-xs text-[#003E7E] font-bold hover:underline min-h-[36px] px-1">
                        Lupa kata sandi?
                    </button>
                </div>

                <button type="submit" class="w-full min-h-[50px] btn-primary rounded-[16px] font-bold text-sm sm:text-base">
                    Masuk Sekarang
                </button>
            </form>

            <p class="text-center mt-7 text-sm text-[#4A4A48]">
                Belum punya akun?
                <a href="<?= site_url('auth/register') ?>" class="text-[#003E7E] font-bold hover:underline ml-1">Daftar Gratis</a>
            </p>
        </div>
    </div>
</div>
<script>
function togglePass(id, btn) {
    const input = document.getElementById(id);
    if (!input) return;
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
    btn.classList.toggle('text-[#003E7E]', isHidden);
}
</script>
<?= $this->endSection() ?>
