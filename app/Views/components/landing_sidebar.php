<!-- Skip link -->
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>

<!-- ===== DESKTOP TOP NAVBAR ===== -->
<header class="hidden md:block fixed top-0 left-0 right-0 z-40 bg-[#F5F1EC]/95 backdrop-blur-md border-b border-[#D3CEC6] transition-all">
    <div class="max-w-7xl mx-auto px-7 h-[68px] flex items-center justify-between">

        <!-- Brand Logo -->
        <a href="<?= base_url('/') ?>" class="flex items-center space-x-2.5 group rounded-[12px]">
            <div class="w-10 h-10 bg-[#FFFFFF] rounded-[12px] p-1.5 flex items-center justify-center border border-[#D3CEC6] shadow-sm group-hover:scale-105 transition-transform">
                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-[16px] font-extrabold text-[#003E7E] tracking-tight block leading-none">Orion Clinic</span>
                <span class="text-[11px] font-bold text-[#0E6F69] tracking-widest uppercase mt-0.5 block">Telemedisin</span>
            </div>
        </a>

        <!-- Nav Links -->
        <nav aria-label="Navigasi utama" class="flex items-center gap-1">
            <a href="<?= base_url('/#hero') ?>"       class="sidebar-link px-3.5 py-2 text-[#111111] font-medium text-[14px] hover:text-[#003E7E] rounded-[10px]">Beranda</a>
            <a href="<?= base_url('/#dokter') ?>"     class="sidebar-link px-3.5 py-2 text-[#111111] font-medium text-[14px] hover:text-[#003E7E] rounded-[10px]">Dokter Kami</a>
            <a href="<?= base_url('/#layanan') ?>"    class="sidebar-link px-3.5 py-2 text-[#111111] font-medium text-[14px] hover:text-[#003E7E] rounded-[10px]">Layanan</a>
            <a href="<?= base_url('/#cara-kerja') ?>" class="sidebar-link px-3.5 py-2 text-[#111111] font-medium text-[14px] hover:text-[#003E7E] rounded-[10px]">Cara Kerja</a>
            <a href="<?= base_url('/#ringkasan') ?>"  class="sidebar-link px-3.5 py-2 text-[#111111] font-medium text-[14px] hover:text-[#003E7E] rounded-[10px]">Data Klinik</a>
            <a href="<?= base_url('mitra-dokter') ?>"  class="sidebar-link px-3.5 py-2 text-[#003E7E] font-bold text-[14px] rounded-[10px]">Gabung Dokter</a>
        </nav>

        <!-- Auth Buttons -->
        <div class="flex items-center gap-2.5">
            <a href="<?= base_url('auth/login') ?>"
               class="px-4 py-2.5 rounded-[12px] bg-[#FFFFFF] text-[#111111] font-semibold text-[14px] border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-all">
                Masuk
            </a>
            <a href="<?= base_url('register') ?>"
               class="px-4 py-2.5 rounded-[12px] bg-[#003E7E] text-[#FFFFFF] font-semibold text-[14px] hover:bg-[#002855] shadow-sm transition-all">
                Daftar Sekarang
            </a>
        </div>
    </div>
</header>

<!-- ===== MOBILE TOPBAR ===== -->
<header class="md:hidden fixed top-0 left-0 right-0 z-50 bg-[#F5F1EC]/95 backdrop-blur-md border-b border-[#D3CEC6] px-4 flex items-center justify-between h-[60px]">
    <a href="<?= base_url('/') ?>" class="flex items-center space-x-2">
        <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-8 h-8 object-contain">
        <span class="text-[16px] font-extrabold text-[#003E7E]">Orion Clinic</span>
    </a>
    <div class="flex items-center space-x-2">
        <a href="<?= base_url('auth/login') ?>" class="text-[#111111] font-semibold text-[13px] px-3.5 py-2 rounded-[10px] bg-[#FFFFFF] border border-[#D3CEC6] min-h-[40px] inline-flex items-center">Masuk</a>
        <button id="burger-btn" type="button" onclick="toggleMobileMenu()" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu"
            class="w-11 h-11 flex items-center justify-center rounded-[12px] text-[#111111] hover:bg-[#EBE7E1] transition-colors">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>

<!-- ===== MOBILE MENU OVERLAY ===== -->
<div id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu navigasi seluler" class="md:hidden fixed inset-0 z-50 hidden">
    <div id="mobile-menu-backdrop" aria-hidden="true" class="absolute inset-0 bg-[#001A38]/45 backdrop-blur-[2px]"></div>
    <div class="mobile-panel absolute top-0 right-0 bottom-0 w-72 bg-[#F5F1EC] flex flex-col shadow-2xl border-l border-[#D3CEC6]">
        <div class="px-5 py-4 border-b border-[#D3CEC6] flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-8 h-8 object-contain">
                <span class="font-extrabold text-[#003E7E]">Orion Clinic</span>
            </div>
            <button type="button" onclick="toggleMobileMenu()" aria-label="Tutup menu navigasi"
                class="w-11 h-11 flex items-center justify-center rounded-[12px] text-[#4A4A48] hover:text-[#111111] hover:bg-[#EBE7E1]">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav aria-label="Navigasi seluler" class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            <a href="<?= base_url('/#hero') ?>"       onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Beranda</a>
            <a href="<?= base_url('/#dokter') ?>"     onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Dokter Kami</a>
            <a href="<?= base_url('/#layanan') ?>"    onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Layanan</a>
            <a href="<?= base_url('/#cara-kerja') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Cara Kerja</a>
            <a href="<?= base_url('/#ringkasan') ?>"  onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Data Klinik</a>
            <a href="<?= base_url('mitra-dokter') ?>"  onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#003E7E] rounded-[12px] hover:bg-[#EBE7E1] font-bold text-[15px]">Gabung Dokter</a>
        </nav>
        <div class="px-4 py-4 border-t border-[#D3CEC6] space-y-2.5">
            <a href="<?= base_url('auth/login') ?>"  class="flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-[14px] bg-[#FFFFFF] text-[#111111] border border-[#D3CEC6] font-semibold text-[14px]">Masuk</a>
            <a href="<?= base_url('register') ?>"    class="flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-[14px] bg-[#003E7E] text-[#FFFFFF] font-semibold text-[14px]">Daftar Sekarang</a>
        </div>
    </div>
</div>
<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const burger = document.getElementById('burger-btn');
    if (!menu) return;
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        setTimeout(() => menu.classList.add('open'), 10);
        if (burger) burger.setAttribute('aria-expanded', 'true');
    } else {
        menu.classList.remove('open');
        setTimeout(() => menu.classList.add('hidden'), 260);
        if (burger) burger.setAttribute('aria-expanded', 'false');
    }
}
document.getElementById('mobile-menu-backdrop')?.addEventListener('click', toggleMobileMenu);
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const menu = document.getElementById('mobile-menu');
        if (menu && !menu.classList.contains('hidden')) toggleMobileMenu();
    }
});
</script>
