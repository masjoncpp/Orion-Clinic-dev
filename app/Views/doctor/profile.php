<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$docName = (string) ($user['name'] ?? session()->get('name') ?? 'Dokter');
$docEmail = (string) ($user['email'] ?? session()->get('email') ?? '-');
$docPhone = (string) ($user['phone'] ?? session()->get('phone') ?? '-');
$cleanName = preg_replace('/^Dr\.\s*/i', '', $docName);
$parts = preg_split('/\s+/', trim($cleanName));
$initials = mb_strtoupper(mb_substr($parts[0] ?? 'D', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
$isOnline = ($doctor['status'] ?? '') === 'online';
$baseFee = (float) ($doctor['consultation_fee'] ?? 0);
$totalPatientFee = $baseFee + ORION_ADMIN_FEE;
?>
<div id="profile-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative">
    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">

        <header class="bg-[#003E7E] px-4 sm:px-6 pt-8 pb-14">
            <div class="flex flex-col items-center text-center max-w-2xl mx-auto">
                <div class="w-16 h-16 bg-white/15 rounded-full flex items-center justify-center border border-white/25 text-white font-extrabold text-xl mb-3" aria-hidden="true">
                    <?= esc($initials) ?>
                </div>
                <h1 class="text-white font-extrabold text-xl sm:text-[22px]"><?= esc($docName) ?></h1>
                <p class="text-[#D9E7F6] text-xs sm:text-sm mt-1">Peran: <?= esc(role_label($role ?? 'doctor')) ?> &bull; Orion Clinic</p>
            </div>
        </header>

        <div class="max-w-2xl mx-auto px-4 sm:px-6 -mt-8 space-y-4 relative z-10">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Informasi Profesional -->
            <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4 border-b border-[#E7E2DA] pb-3">
                    <h2 class="font-bold text-[#111111] text-base">Informasi Profesional</h2>
                    <?php if (!empty($doctor['is_verified'])): ?>
                        <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                            Terverifikasi
                        </span>
                    <?php else: ?>
                        <span class="bg-red-50 text-[#B91C1C] border border-red-200 text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]" aria-hidden="true"></span>
                            Belum Verifikasi
                        </span>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="min-w-0">
                        <p class="text-xs text-[#5C5B57] font-semibold mb-1">Spesialisasi</p>
                        <p class="text-sm font-bold text-[#111111]"><?= esc($doctor['specialization'] ?? '-') ?></p>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-[#5C5B57] font-semibold mb-1">Pengalaman</p>
                        <p class="text-sm font-bold text-[#111111]"><?= (int) ($doctor['experience_years'] ?? 0) ?> Tahun</p>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-[#5C5B57] font-semibold mb-1">No. STR</p>
                        <p class="font-mono-data text-sm font-bold text-[#111111] break-words"><?= esc($doctor['str_number'] ?? '-') ?></p>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-[#5C5B57] font-semibold mb-1">No. SIP</p>
                        <p class="font-mono-data text-sm font-bold text-[#111111] break-words"><?= esc($doctor['sip_number'] ?? '-') ?></p>
                    </div>
                    <div class="sm:col-span-2 pt-3 border-t border-[#E7E2DA]">
                        <p class="text-xs text-[#5C5B57] font-semibold mb-1">Tarif Konsultasi</p>
                        <p class="font-mono-data text-base font-extrabold text-[#003E7E]">
                            <?= format_rupiah($baseFee) ?>
                            <span class="text-xs font-medium text-[#5C5B57] font-sans block sm:inline sm:ml-1">
                                (Total ke pasien: <strong class="font-mono-data text-[#111111]"><?= format_rupiah($totalPatientFee) ?></strong> termasuk admin <?= format_rupiah(ORION_ADMIN_FEE) ?>)
                            </span>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Informasi Kontak -->
            <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card">
                <h2 class="font-bold text-[#111111] text-base mb-4 border-b border-[#E7E2DA] pb-3">Informasi Kontak</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-[#5C5B57] mr-3 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="font-mono-data text-[#111111] font-medium"><?= esc($docPhone) ?></span>
                    </div>
                    <div class="flex items-center min-w-0">
                        <svg class="w-5 h-5 text-[#5C5B57] mr-3 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-[#111111] font-medium break-words"><?= esc($docEmail) ?></span>
                    </div>
                </div>
            </section>

            <!-- Pengaturan Praktik -->
            <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card">
                <h2 class="font-bold text-[#111111] text-base mb-4 border-b border-[#E7E2DA] pb-3">Pengaturan Praktik</h2>
                <div class="divide-y divide-[#E7E2DA]">
                    <form id="doctor-status-form" action="<?= base_url('doctor/profile/toggle-status') ?>" method="POST" class="py-2">
                        <?= csrf_field() ?>
                        <label for="doctor-online-switch" class="min-h-[52px] flex items-center justify-between gap-3 cursor-pointer">
                            <span class="flex items-center gap-3 min-w-0">
                                <span class="w-3 h-3 rounded-full flex-shrink-0 <?= $isOnline ? 'bg-emerald-600' : 'bg-[#8C8A84]' ?>" aria-hidden="true"></span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-bold text-[#111111]">
                                        Status Ketersediaan: <?= $isOnline ? 'Online' : 'Offline' ?>
                                    </span>
                                    <span class="block text-xs text-[#5C5B57]">Aktifkan agar pasien dapat membuat jadwal konsultasi</span>
                                </span>
                            </span>
                            <span class="relative inline-flex items-center flex-shrink-0">
                                <input type="checkbox" id="doctor-online-switch" role="switch" aria-checked="<?= $isOnline ? 'true' : 'false' ?>"
                                    <?= $isOnline ? 'checked' : '' ?> class="sr-only peer">
                                <span class="w-12 h-7 bg-[#8C8A84] rounded-full peer peer-checked:bg-[#003E7E] peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] peer-focus-visible:ring-offset-2 after:content-[''] after:absolute after:top-[3px] after:left-[3px] after:bg-white after:rounded-full after:h-[22px] after:w-[22px] after:transition-all peer-checked:after:translate-x-5"></span>
                            </span>
                        </label>
                    </form>

                    <a href="<?= base_url('doctor/schedules') ?>" class="min-h-[52px] py-3 flex items-center justify-between text-sm font-bold text-[#111111] hover:text-[#003E7E] transition-colors">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Atur Jadwal Praktik
                        </span>
                    </a>

                    <button type="button" onclick="orionInfo('Ubah Kata Sandi Akun Dokter', 'Demi keamanan kredensial medis (STR/SIP), penggantian kata sandi akun dokter dilakukan melalui verifikasi Administrator Klinik.', true)"
                        class="w-full min-h-[52px] py-3 flex items-center justify-between text-left text-sm font-bold text-[#111111] hover:text-[#003E7E] transition-colors">
                        <span class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Ubah Kata Sandi
                        </span>
                    </button>
                </div>
            </section>

            <!-- Keluar Akun -->
            <div class="bg-[#FFFFFF] rounded-[24px] overflow-hidden mb-6 orion-card border border-red-200">
                <a href="<?= base_url('logout') ?>" class="w-full min-h-[56px] flex items-center p-4 hover:bg-red-50 transition-colors">
                    <div class="w-10 h-10 bg-red-50 text-[#B91C1C] rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                    <span class="flex-1 text-left font-bold text-[#B91C1C] text-sm">Keluar Akun</span>
                </a>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sw = document.getElementById('doctor-online-switch');
    var form = document.getElementById('doctor-status-form');
    if (sw && form) {
        sw.addEventListener('change', function() {
            var nextOnline = sw.checked;
            orionConfirm({
                title: nextOnline ? 'Aktifkan Status Online?' : 'Ubah Status ke Offline?',
                text: nextOnline
                    ? 'Pasien akan melihat Anda sebagai Online dan dapat membuat janji konsultasi.'
                    : 'Pasien tidak dapat membuat janji baru sementara status Anda Offline.',
                confirmText: nextOnline ? 'Ya, Aktifkan' : 'Ya, Offline',
                cancelText: 'Batal',
                danger: !nextOnline
            }, function() {
                form.submit();
            }, function() {
                sw.checked = !nextOnline;
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
