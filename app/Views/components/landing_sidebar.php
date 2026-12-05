<?php
$currentUri = trim((string) uri_string(), '/');
$isMitra = in_array($currentUri, ['mitra', 'mitra-dokter'], true);
?>
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>

<header class="fixed top-0 left-0 right-0 z-40 bg-[#F5F1EC]/95 backdrop-blur-md border-b border-[#D3CEC6]">
    <!-- Desktop bar (lg+) -->
    <div class="hidden lg:flex max-w-6xl mx-auto px-6 h-[68px] items-center justify-between gap-4">
        <a href="<?= base_url('/') ?>" class="flex items-center space-x-2.5 group rounded-[12px] py-1">
            <div class="w-10 h-10 bg-[#FFFFFF] rounded-[12px] p-1.5 flex items-center justify-center border border-[#D3CEC6]">
                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="40" height="33" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-[16px] font-extrabold text-[#003E7E] tracking-tight block leading-none">Orion Clinic</span>
                <span class="text-[11px] font-bold text-[#0E6F69] mt-0.5 block">Klinik Telemedisin</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="flex items-center gap-1">
            <a href="<?= base_url('/#hero') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#111111] font-medium text-sm hover:text-[#003E7E] rounded-[12px]" <?= !$isMitra ? 'aria-current="page"' : '' ?>>Beranda</a>
            <a href="<?= base_url('/#dokter') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#111111] font-medium text-sm hover:text-[#003E7E] rounded-[12px]">Dokter Kami</a>
            <a href="<?= base_url('/#layanan') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#111111] font-medium text-sm hover:text-[#003E7E] rounded-[12px]">Layanan</a>
            <a href="<?= base_url('/#cara-kerja') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#111111] font-medium text-sm hover:text-[#003E7E] rounded-[12px]">Cara Kerja</a>
            <a href="<?= base_url('/#ringkasan') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#111111] font-medium text-sm hover:text-[#003E7E] rounded-[12px]">Data Klinik</a>
            <a href="<?= base_url('mitra-dokter') ?>" class="sidebar-link min-h-[44px] inline-flex items-center px-3 text-[#003E7E] font-bold text-sm rounded-[12px]" <?= $isMitra ? 'aria-current="page"' : '' ?>>Gabung Dokter</a>
        </nav>

        <div class="flex items-center gap-2.5">
            <a href="<?= base_url('auth/login') ?>"
               class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-[12px] bg-[#FFFFFF] text-[#111111] font-semibold text-sm border border-[#D3CEC6] hover:bg-[#EBE7E1] transition-colors">
                Masuk
            </a>
            <a href="<?= base_url('register') ?>"
               class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-[12px] bg-[#003E7E] text-[#FFFFFF] font-semibold text-sm hover:bg-[#002855] transition-colors">
                Daftar Pasien
            </a>
        </div>
    </div>

    <!-- Mobile & Tablet bar (< lg) -->
    <div class="flex lg:hidden px-4 h-[60px] items-center justify-between gap-2">
        <a href="<?= base_url('/') ?>" class="flex items-center space-x-2 min-h-[44px] rounded-[12px]">
            <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="32" height="26" class="w-8 h-auto object-contain">
            <span class="text-[16px] font-extrabold text-[#003E7E]">Orion Clinic</span>
        </a>
        <div class="flex items-center gap-2">
            <a href="<?= base_url('auth/login') ?>"
               class="text-[#111111] font-semibold text-sm px-3.5 py-2 rounded-[12px] bg-[#FFFFFF] border border-[#D3CEC6] hover:bg-[#EBE7E1] min-h-[44px] inline-flex items-center">
                Masuk
            </a>
            <button id="burger-btn" type="button" onclick="toggleMobileMenu()" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu"
                class="min-h-[44px] px-3 inline-flex items-center gap-1.5 rounded-[12px] bg-[#FFFFFF] border border-[#D3CEC6] text-[#111111] hover:bg-[#EBE7E1] text-sm font-semibold transition-colors">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile & Tablet Menu Drawer -->
<div id="mobile-menu" role="dialog" aria-modal="true" aria-label="Menu navigasi seluler" class="lg:hidden fixed inset-0 z-50 hidden">
    <div id="mobile-menu-backdrop" aria-hidden="true" class="absolute inset-0 bg-[#001A38]/45"></div>
    <div class="mobile-panel absolute top-0 right-0 bottom-0 w-72 max-w-[85vw] bg-[#F5F1EC] flex flex-col shadow-2xl border-l border-[#D3CEC6]">
        <div class="px-5 py-3.5 border-b border-[#D3CEC6] flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" width="32" height="26" class="w-8 h-auto object-contain">
                <span class="font-extrabold text-[#003E7E]">Orion Clinic</span>
            </div>
            <button id="mobile-menu-close" type="button" onclick="toggleMobileMenu()" aria-label="Tutup menu navigasi"
                class="w-11 h-11 flex items-center justify-center rounded-[12px] text-[#4A4A48] hover:text-[#111111] hover:bg-[#EBE7E1]">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav aria-label="Navigasi seluler" class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
            <a href="<?= base_url('/#hero') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Beranda</a>
            <a href="<?= base_url('/#dokter') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Dokter Kami</a>
            <a href="<?= base_url('/#layanan') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Layanan</a>
            <a href="<?= base_url('/#cara-kerja') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Cara Kerja</a>
            <a href="<?= base_url('/#ringkasan') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#EBE7E1] font-medium text-[15px]">Data Klinik</a>
            <a href="<?= base_url('mitra-dokter') ?>" onclick="toggleMobileMenu()" class="flex items-center min-h-[44px] px-3.5 py-2.5 text-[#003E7E] rounded-[12px] hover:bg-[#EBE7E1] font-bold text-[15px]" <?= $isMitra ? 'aria-current="page"' : '' ?>>Gabung Dokter</a>
        </nav>
        <div class="px-4 py-4 border-t border-[#D3CEC6] space-y-2.5">
            <a href="<?= base_url('auth/login') ?>" class="flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-[16px] bg-[#FFFFFF] text-[#111111] border border-[#D3CEC6] font-semibold text-sm hover:bg-[#EBE7E1]">Masuk</a>
            <a href="<?= base_url('register') ?>" class="flex items-center justify-center w-full min-h-[44px] px-4 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-[#FFFFFF] font-semibold text-sm">Daftar Pasien</a>
        </div>
    </div>
</div>
<script>
function toggleMobileMenu() {
    var menu = document.getElementById('mobile-menu');
    var burger = document.getElementById('burger-btn');
    var closeBtn = document.getElementById('mobile-menu-close');
    if (!menu) return;
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        setTimeout(function() {
            menu.classList.add('open');
            if (closeBtn) closeBtn.focus();
        }, 10);
        if (burger) burger.setAttribute('aria-expanded', 'true');
    } else {
        menu.classList.remove('open');
        document.body.style.overflow = '';
        setTimeout(function() { menu.classList.add('hidden'); }, 220);
        if (burger) {
            burger.setAttribute('aria-expanded', 'false');
            burger.focus();
        }
    }
}
document.getElementById('mobile-menu-backdrop')?.addEventListener('click', toggleMobileMenu);
document.addEventListener('keydown', function(e) {
    var menu = document.getElementById('mobile-menu');
    if (!menu || menu.classList.contains('hidden')) return;
    if (e.key === 'Escape') {
        toggleMobileMenu();
        return;
    }
    if (e.key === 'Tab') {
        var focusables = Array.from(menu.querySelectorAll('a[href], button:not([disabled])')).filter(function(el) {
            return el.offsetParent !== null;
        });
        if (!focusables.length) return;
        var first = focusables[0];
        var last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    }
});
</script>
