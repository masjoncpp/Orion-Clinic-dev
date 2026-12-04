<!-- Desktop Sidebar -->
<aside aria-label="Menu samping" class="hidden md:flex flex-col w-64 bg-[#FFFFFF] border-r border-[#D3CEC6] h-full flex-shrink-0 z-40 shadow-[2px_0_16px_rgba(0,0,0,0.02)]">

    <!-- Logo -->
    <?php
        $userRole = session()->get('role') ?? 'patient';
        $homeRoute = match ($userRole) {
            'admin'   => 'admin',
            'doctor'  => 'doctor',
            'farmasi' => 'pharmacy',
            default   => 'patient',
        };
    ?>
    <a href="<?= base_url($homeRoute) ?>" class="px-6 py-5 flex items-center border-b border-[#E7E2DA] hover:bg-[#F9F8F6] transition-colors">
        <div class="w-11 h-11 bg-[#F5F1EC] rounded-[14px] p-1.5 flex items-center justify-center mr-3 flex-shrink-0 border border-[#D3CEC6]/70">
            <img src="<?= base_url('assets/img/logoorion.png') ?>" alt="Orion Clinic" class="w-full h-full object-contain">
        </div>
        <div>
            <span class="block text-[16px] font-extrabold text-[#003E7E] leading-tight tracking-tight">Orion Clinic</span>
            <span class="block text-[11px] font-semibold text-[#0E6F69]">Layanan Telemedisin</span>
        </div>
    </a>

    <!-- Navigation (Semantic <a> links) -->
    <nav aria-label="Navigasi utama" class="flex-1 overflow-y-auto px-3.5 py-4 space-y-1">

        <?php if ($userRole === 'admin'): ?>
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#5C5B57] px-3 mb-2">Menu Admin</p>

            <a href="<?= base_url('admin') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('dashboard', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Dashboard</span>
            </a>

            <a href="<?= base_url('admin/doctors') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="font-medium text-[14px]">Kelola Dokter</span>
            </a>

            <a href="<?= base_url('admin/patients') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span class="font-medium text-[14px]">Kelola Pasien</span>
            </a>

            <a href="<?= base_url('admin/specializations') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span class="font-medium text-[14px]">Spesialisasi</span>
            </a>

            <a href="<?= base_url('admin/users') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('patient', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Semua Akun</span>
            </a>

            <a href="<?= base_url('admin/transactions') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg>
                <span class="font-medium text-[14px]">Keuangan</span>
            </a>

            <a href="<?= base_url('admin/logs') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span class="font-medium text-[14px]">Audit Log</span>
            </a>

        <?php elseif ($userRole === 'farmasi'): ?>

            <p class="text-[11px] font-bold uppercase tracking-wider text-[#5C5B57] px-3 mb-2">Menu Farmasi</p>

            <a href="<?= base_url('pharmacy') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('prescription', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Antrean Resep</span>
            </a>

        <?php elseif ($userRole === 'doctor'): ?>

            <p class="text-[11px] font-bold uppercase tracking-wider text-[#5C5B57] px-3 mb-2">Menu Dokter</p>

            <a href="<?= base_url('doctor') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('dashboard', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Dashboard</span>
            </a>

            <a href="<?= base_url('doctor/schedules') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="font-medium text-[14px]">Atur Jadwal</span>
            </a>

            <a href="<?= base_url('doctor/consultation') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('appointments', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Jadwal Konsultasi</span>
            </a>

            <a href="<?= base_url('doctor/patients') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('patient', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Data Pasien</span>
            </a>

            <a href="<?= base_url('doctor/chat') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('chat', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Chat Pasien</span>
            </a>

            <a href="<?= base_url('doctor/profile') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="font-medium text-[14px]">Profil Dokter</span>
            </a>

        <?php else: ?>

            <p class="text-[11px] font-bold uppercase tracking-wider text-[#5C5B57] px-3 mb-2">Menu Utama</p>

            <a href="<?= base_url('patient') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('dashboard', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Beranda</span>
            </a>

            <a href="<?= base_url('patient/consultation') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('appointments', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Konsultasi Dokter</span>
            </a>

            <a href="<?= base_url('patient/prescription') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('prescription', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Resep &amp; Obat</span>
            </a>

            <a href="<?= base_url('patient/wellness') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <?= icon('wellness', 20, 'icon-nav w-5 h-5 flex-shrink-0') ?>
                <span class="font-medium text-[14px]">Wellness</span>
            </a>

            <a href="<?= base_url('patient/history') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                <span class="font-medium text-[14px]">Riwayat Kesehatan</span>
            </a>

            <a href="<?= base_url('patient/payments') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span class="font-medium text-[14px]">Riwayat Pembayaran</span>
            </a>

            <a href="<?= base_url('patient/profile') ?>"
                class="sidebar-nav-btn w-full flex items-center space-x-3 px-3.5 py-2.5 text-[#111111] rounded-[12px] hover:bg-[#F5F1EC] transition-all">
                <svg class="icon-nav w-5 h-5 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span class="font-medium text-[14px]">Profil Saya</span>
            </a>

        <?php endif; ?>
    </nav>

    <!-- User Info & Logout Footer -->
    <div class="p-4 border-t border-[#E7E2DA] bg-[#F9F8F6]">
        <div class="flex items-center mb-3 px-2">
            <div class="w-9 h-9 rounded-full bg-[#003E7E] text-white flex items-center justify-center font-bold text-xs mr-2.5 flex-shrink-0" aria-hidden="true">
                <?= esc(mb_strtoupper(mb_substr(session()->get('name') ?? 'U', 0, 1))) ?>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-[#111111] truncate"><?= esc(session()->get('name') ?? 'Pengguna') ?></p>
                <p class="text-[11px] font-medium text-[#5C5B57] truncate"><?= esc(role_label($userRole)) ?></p>
            </div>
        </div>
        <a href="<?= base_url('logout') ?>"
            class="w-full min-h-[42px] flex items-center justify-center space-x-2 px-3 py-2 text-[#B91C1C] bg-red-50 border border-red-200/70 rounded-[12px] hover:bg-red-100 transition-colors">
            <?= icon('logout', 18, 'w-4 h-4 flex-shrink-0') ?>
            <span class="font-bold text-xs">Keluar Akun</span>
        </a>
    </div>

</aside>
