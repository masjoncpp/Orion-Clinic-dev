<?php
$navRole = session()->get('role') ?? 'patient';

$drawerItems = match ($navRole) {
    'admin' => [
        ['label' => 'Dashboard', 'url' => base_url('admin'), 'icon' => 'dashboard'],
        ['label' => 'Kelola Dokter', 'url' => base_url('admin/doctors'), 'icon' => 'doctor'],
        ['label' => 'Kelola Pasien', 'url' => base_url('admin/patients'), 'icon' => 'patient'],
        ['label' => 'Spesialisasi', 'url' => base_url('admin/specializations'), 'icon' => 'medical_records'],
        ['label' => 'Semua Akun', 'url' => base_url('admin/users'), 'icon' => 'profile'],
        ['label' => 'Keuangan', 'url' => base_url('admin/transactions'), 'icon' => 'receipt'],
        ['label' => 'Audit Log', 'url' => base_url('admin/logs'), 'icon' => 'appointments'],
    ],
    'doctor' => [
        ['label' => 'Dashboard', 'url' => base_url('doctor'), 'icon' => 'dashboard'],
        ['label' => 'Atur Jadwal', 'url' => base_url('doctor/schedules'), 'icon' => 'appointments'],
        ['label' => 'Jadwal Konsultasi', 'url' => base_url('doctor/consultation'), 'icon' => 'medical_records'],
        ['label' => 'Data Pasien', 'url' => base_url('doctor/patients'), 'icon' => 'patient'],
        ['label' => 'Chat Pasien', 'url' => base_url('doctor/chat'), 'icon' => 'chat'],
        ['label' => 'Profil Dokter', 'url' => base_url('doctor/profile'), 'icon' => 'profile'],
    ],
    'farmasi' => [
        ['label' => 'Antrean Resep', 'url' => base_url('pharmacy'), 'icon' => 'prescription'],
    ],
    default => [
        ['label' => 'Beranda', 'url' => base_url('patient'), 'icon' => 'dashboard'],
        ['label' => 'Konsultasi Dokter', 'url' => base_url('patient/consultation'), 'icon' => 'appointments'],
        ['label' => 'Resep & Obat', 'url' => base_url('patient/prescription'), 'icon' => 'prescription'],
        ['label' => 'Kebugaran', 'url' => base_url('patient/wellness'), 'icon' => 'wellness'],
        ['label' => 'Riwayat Kesehatan', 'url' => base_url('patient/history'), 'icon' => 'medical_records'],
        ['label' => 'Riwayat Pembayaran', 'url' => base_url('patient/payments'), 'icon' => 'receipt'],
        ['label' => 'Profil Saya', 'url' => base_url('patient/profile'), 'icon' => 'profile'],
    ],
};
$drawerTitle = match ($navRole) {
    'admin'   => 'Menu Admin',
    'doctor'  => 'Menu Dokter',
    'farmasi' => 'Menu Farmasi',
    default   => 'Menu Pasien',
};
?>
<nav id="bottom-nav" aria-label="Navigasi seluler"
     class="fixed bottom-0 left-0 right-0 bg-[#FFFFFF] border-t border-[#D3CEC6] px-1.5 pt-1.5 pb-safe-bottom flex justify-around items-center md:hidden z-50 shadow-[0_-2px_12px_rgba(0,0,0,0.04)]">

    <?php if ($navRole === 'doctor'): ?>

        <a href="<?= base_url('doctor') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Dashboard</span>
        </a>

        <a href="<?= base_url('doctor/consultation') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('appointments', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Konsultasi</span>
        </a>

        <a href="<?= base_url('doctor/patients') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('patient', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Pasien</span>
        </a>

        <a href="<?= base_url('doctor/chat') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('chat', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Chat</span>
        </a>

        <button id="mobile-drawer-trigger" type="button" onclick="openMobileRoleDrawer()" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobile-role-drawer"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span class="text-[11px] mt-0.5 font-medium">Menu</span>
        </button>

    <?php elseif ($navRole === 'admin'): ?>

        <a href="<?= base_url('admin') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Dashboard</span>
        </a>

        <a href="<?= base_url('admin/doctors') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('doctor', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Dokter</span>
        </a>

        <a href="<?= base_url('admin/transactions') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('receipt', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Keuangan</span>
        </a>

        <button id="mobile-drawer-trigger" type="button" onclick="openMobileRoleDrawer()" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobile-role-drawer"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#003E7E] hover:bg-[#EDF4FC] transition-colors rounded-[12px]">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span class="text-[11px] mt-0.5 font-bold">Menu Admin</span>
        </button>

    <?php elseif ($navRole === 'farmasi'): ?>

        <a href="<?= base_url('pharmacy') ?>"
            class="nav-item flex flex-col items-center justify-center px-4 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('prescription', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Antrean Resep</span>
        </a>

        <button id="mobile-drawer-trigger" type="button" onclick="openMobileRoleDrawer()" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobile-role-drawer"
            class="nav-item flex flex-col items-center justify-center px-4 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span class="text-[11px] mt-0.5 font-medium">Menu</span>
        </button>

    <?php else: ?>

        <a href="<?= base_url('patient') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Beranda</span>
        </a>

        <a href="<?= base_url('patient/consultation') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('appointments', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Konsultasi</span>
        </a>

        <a href="<?= base_url('patient/prescription') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('prescription', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Resep</span>
        </a>

        <a href="<?= base_url('patient/history') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <?= icon('medical_records', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Riwayat</span>
        </a>

        <button id="mobile-drawer-trigger" type="button" onclick="openMobileRoleDrawer()" aria-haspopup="dialog" aria-expanded="false" aria-controls="mobile-role-drawer"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-colors rounded-[12px]">
            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span class="text-[11px] mt-0.5 font-medium">Menu</span>
        </button>

    <?php endif; ?>
</nav>

<!-- Accessible Mobile Drawer matching Desktop Sidebar order & labels -->
<div id="mobile-role-drawer" role="dialog" aria-modal="true" aria-labelledby="mobile-role-drawer-title"
     class="fixed inset-0 z-[90] hidden md:hidden flex items-end bg-[#001A38]/55">
    <div class="bg-[#FFFFFF] w-full rounded-t-[28px] border-t border-[#D3CEC6] max-h-[85vh] flex flex-col shadow-2xl slide-up-fast">
        <div class="px-5 py-4 border-b border-[#E7E2DA] flex items-center justify-between">
            <div>
                <h2 id="mobile-role-drawer-title" class="text-base font-extrabold text-[#111111]"><?= esc($drawerTitle) ?></h2>
                <p class="text-xs text-[#5C5B57]"><?= esc(session()->get('name') ?? 'Pengguna') ?> &bull; <?= esc(role_label($navRole)) ?></p>
            </div>
            <button id="mobile-drawer-close" type="button" onclick="closeMobileRoleDrawer()" aria-label="Tutup menu"
                class="w-11 h-11 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#4A4A48] flex items-center justify-center">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav aria-label="Daftar menu lengkap" class="flex-1 overflow-y-auto px-4 py-3 space-y-1">
            <?php foreach ($drawerItems as $item): ?>
                <a href="<?= esc($item['url']) ?>"
                    class="sidebar-nav-btn w-full min-h-[44px] flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-colors">
                    <?= icon($item['icon'], 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                    <span class="font-semibold text-sm"><?= esc($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="px-4 py-4 border-t border-[#E7E2DA] bg-[#F9F8F6] pb-safe-bottom">
            <a href="<?= base_url('logout') ?>"
                class="w-full min-h-[44px] flex items-center justify-center space-x-2 px-4 py-2.5 text-[#B91C1C] bg-red-50 border border-red-200 rounded-[16px] hover:bg-red-100 transition-colors font-bold text-sm">
                <?= icon('logout', 18, 'w-4 h-4 flex-shrink-0') ?>
                <span>Keluar Akun</span>
            </a>
        </div>
    </div>
</div>

<script>
(function() {
    var drawer = document.getElementById('mobile-role-drawer');
    var trigger = document.getElementById('mobile-drawer-trigger');
    var closeBtn = document.getElementById('mobile-drawer-close');

    window.openMobileRoleDrawer = function() {
        if (!drawer) return;
        drawer.classList.remove('hidden');
        if (trigger) trigger.setAttribute('aria-expanded', 'true');
        if (closeBtn) closeBtn.focus();
    };

    window.closeMobileRoleDrawer = function() {
        if (!drawer || drawer.classList.contains('hidden')) return;
        drawer.classList.add('hidden');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus();
        }
    };

    if (drawer) {
        drawer.addEventListener('click', function(e) {
            if (e.target === drawer) window.closeMobileRoleDrawer();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (drawer && !drawer.classList.contains('hidden')) {
            if (e.key === 'Escape') {
                window.closeMobileRoleDrawer();
            } else if (window.orionTrapFocus) {
                window.orionTrapFocus(drawer, e);
            }
        }
    });
})();
</script>
