<?php $navRole = session()->get('role') ?? 'patient'; ?>
<nav id="bottom-nav" aria-label="Navigasi seluler"
     class="fixed bottom-0 left-0 right-0 bg-[#FFFFFF]/95 backdrop-blur-md border-t border-[#D3CEC6] px-1.5 py-1.5 flex justify-around items-center md:hidden z-50 shadow-[0_-4px_20px_rgba(0,0,0,0.05)]">

    <?php if ($navRole === 'doctor'): ?>

        <a href="<?= base_url('doctor') ?>"
            class="nav-item flex flex-col items-center justify-center px-2.5 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Beranda</span>
        </a>

        <a href="<?= base_url('doctor/consultation') ?>"
            class="nav-item flex flex-col items-center justify-center px-2.5 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('appointments', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Jadwal</span>
        </a>

        <a href="<?= base_url('doctor/patients') ?>"
            class="nav-item flex flex-col items-center justify-center px-2.5 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('patient', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Pasien</span>
        </a>

        <a href="<?= base_url('doctor/profile') ?>"
            class="nav-item flex flex-col items-center justify-center px-2.5 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('profile', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Profil</span>
        </a>

    <?php elseif ($navRole === 'admin'): ?>

        <a href="<?= base_url('admin') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Beranda</span>
        </a>

        <a href="<?= base_url('admin/doctors') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('doctor', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Dokter</span>
        </a>

        <a href="<?= base_url('admin/patients') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('patient', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Pasien</span>
        </a>

        <a href="<?= base_url('admin/transactions') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('receipt', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Keuangan</span>
        </a>

        <a href="<?= base_url('admin/logs') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('medical_records', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Log</span>
        </a>

    <?php elseif ($navRole === 'farmasi'): ?>

        <a href="<?= base_url('pharmacy') ?>"
            class="nav-item flex flex-col items-center justify-center px-4 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('prescription', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Antrean Resep</span>
        </a>

        <a href="<?= base_url('logout') ?>"
            class="nav-item flex flex-col items-center justify-center px-4 py-1.5 text-[#B91C1C] transition-all rounded-[12px]">
            <?= icon('logout', 20, 'w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-semibold">Keluar Akun</span>
        </a>

    <?php else: ?>

        <a href="<?= base_url('patient') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('dashboard', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Beranda</span>
        </a>

        <a href="<?= base_url('patient/consultation') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('appointments', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Konsultasi</span>
        </a>

        <a href="<?= base_url('patient/prescription') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('prescription', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Resep</span>
        </a>

        <a href="<?= base_url('patient/history') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('medical_records', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Riwayat</span>
        </a>

        <a href="<?= base_url('patient/profile') ?>"
            class="nav-item flex flex-col items-center justify-center px-2 py-1.5 text-[#5C5B57] hover:text-[#111111] transition-all rounded-[12px]">
            <?= icon('profile', 20, 'icon-nav w-5 h-5') ?>
            <span class="text-[11px] mt-0.5 font-medium">Profil</span>
        </a>

    <?php endif; ?>
</nav>
