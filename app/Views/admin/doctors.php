<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$flashError = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors') ?? [];
$unverifiedCount = 0;
$verifiedCount = 0;
foreach ($doctors as $docItem) {
    if (!empty($docItem['is_verified'])) {
        $verifiedCount++;
    } else {
        $unverifiedCount++;
    }
}
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Kelola Dokter</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Pendaftaran akun &amp; verifikasi kredensial dokter</p>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">
            <?php if (!empty($flashError)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && is_array($errors)): ?>
                <div role="alert" class="bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm">
                    <p class="font-bold mb-1">Periksa kembali data dokter:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA]">
                <h2 class="text-base sm:text-lg font-extrabold text-[#111111] mb-4">Tambah Akun Dokter Baru</h2>
                <form id="add-doctor-form" action="<?= base_url('admin/doctors/add') ?>" method="POST" novalidate>
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
                        <div>
                            <label for="doc-name" class="block text-xs font-bold text-[#111111] mb-1.5">Nama Lengkap</label>
                            <input type="text" id="doc-name" name="name" value="<?= esc(old('name')) ?>" required minlength="3" placeholder="dr. Budi Santoso, Sp.PD"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-email" class="block text-xs font-bold text-[#111111] mb-1.5">Email</label>
                            <input type="email" id="doc-email" name="email" value="<?= esc(old('email')) ?>" required autocomplete="email" placeholder="nama@orionclinic.id"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-phone" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor Telepon</label>
                            <input type="tel" id="doc-phone" name="phone" inputmode="numeric" value="<?= esc(old('phone')) ?>" required minlength="10" maxlength="15" placeholder="08xxxxxxxxxx"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-password" class="block text-xs font-bold text-[#111111] mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input type="password" id="doc-password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter"
                                    class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] pl-4 pr-12 py-2.5 text-[#111111] text-sm">
                                <button type="button" data-toggle-target="doc-password" aria-label="Tampilkan kata sandi"
                                    class="password-toggle-btn absolute right-0.5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-[12px] text-[#5C5B57] hover:text-[#111111] flex items-center justify-center">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <p id="doc-password-help" class="text-xs text-[#5C5B57] mt-1">Minimal 8 karakter.</p>
                        </div>
                        <div>
                            <label for="doc-password-confirm" class="block text-xs font-bold text-[#111111] mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <input type="password" id="doc-password-confirm" name="password_confirm" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi"
                                    aria-describedby="doc-password-confirm-error"
                                    class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] pl-4 pr-12 py-2.5 text-[#111111] text-sm">
                                <button type="button" data-toggle-target="doc-password-confirm" aria-label="Tampilkan konfirmasi kata sandi"
                                    class="password-toggle-btn absolute right-0.5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-[12px] text-[#5C5B57] hover:text-[#111111] flex items-center justify-center">
                                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <p id="doc-password-confirm-error" class="hidden text-xs font-semibold text-[#B91C1C] mt-1" role="alert"></p>
                        </div>
                        <div>
                            <label for="doc-spec" class="block text-xs font-bold text-[#111111] mb-1.5">Spesialisasi</label>
                            <select id="doc-spec" name="specialization" required
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                                <option value="">Pilih Spesialisasi</option>
                                <?php foreach ($specializations as $spec): ?>
                                    <option value="<?= esc($spec['name']) ?>" <?= old('specialization') === $spec['name'] ? 'selected' : '' ?>><?= esc($spec['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="doc-exp" class="block text-xs font-bold text-[#111111] mb-1.5">Pengalaman (Tahun)</label>
                            <input type="number" id="doc-exp" name="experience_years" value="<?= esc(old('experience_years')) ?>" required placeholder="Contoh: 5" min="0"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-fee" class="block text-xs font-bold text-[#111111] mb-1.5">Tarif Konsultasi (Rp)</label>
                            <input type="number" id="doc-fee" name="consultation_fee" value="<?= esc(old('consultation_fee')) ?>" required placeholder="Contoh: 50000" min="0"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-str" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor STR</label>
                            <input type="text" id="doc-str" name="str_number" value="<?= esc(old('str_number')) ?>" required placeholder="Nomor STR aktif"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                        <div>
                            <label for="doc-sip" class="block text-xs font-bold text-[#111111] mb-1.5">Nomor SIP</label>
                            <input type="text" id="doc-sip" name="sip_number" value="<?= esc(old('sip_number')) ?>" required placeholder="Nomor SIP aktif"
                                class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-[#111111] text-sm">
                        </div>
                    </div>
                    <p id="add-doctor-form-error" class="hidden text-xs font-semibold text-[#B91C1C] mb-3" role="alert"></p>
                    <div class="flex justify-end">
                        <button type="submit" class="w-full sm:w-auto min-h-[44px] btn-primary px-7 py-2.5 rounded-[12px] text-sm font-bold">
                            Buat Akun Dokter
                        </button>
                    </div>
                </form>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="font-extrabold text-[#111111] text-base">Daftar Dokter Terdaftar (<?= count($doctors) ?>)</h2>
                        <div class="relative w-full sm:w-72">
                            <label for="admin-doctor-search" class="sr-only">Cari nama, spesialisasi, atau STR dokter</label>
                            <input id="admin-doctor-search" type="search" placeholder="Cari nama, spesialisasi, STR..."
                                class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                            <svg class="w-4 h-4 text-[#5C5B57] absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status verifikasi dokter">
                        <button type="button" data-verify-filter="all" aria-pressed="true"
                            class="doc-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors">
                            Semua (<?= count($doctors) ?>)
                        </button>
                        <button type="button" data-verify-filter="unverified" aria-pressed="false"
                            class="doc-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Belum Verifikasi (<?= $unverifiedCount ?>)
                        </button>
                        <button type="button" data-verify-filter="verified" aria-pressed="false"
                            class="doc-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Terverifikasi (<?= $verifiedCount ?>)
                        </button>
                    </div>
                </div>

                <?php if (empty($doctors)): ?>
                    <div class="py-12 px-5 text-center space-y-2">
                        <p class="text-sm font-bold text-[#111111]">Belum ada dokter terdaftar</p>
                        <p class="text-xs text-[#5C5B57]">Tambahkan akun dokter pertama melalui formulir di atas.</p>
                    </div>
                <?php else: ?>
                    <div id="admin-doctor-mobile-list" class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($doctors as $doctor):
                            $isVerified = !empty($doctor['is_verified']);
                        ?>
                            <article class="admin-doctor-item p-4 space-y-3" data-verified="<?= $isVerified ? 'verified' : 'unverified' ?>">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($doctor['name']) ?></p>
                                        <p class="text-xs font-semibold text-[#0E6F69] mt-0.5"><?= esc($doctor['specialization']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5 break-all"><?= esc($doctor['email']) ?><?= !empty($doctor['phone']) ? ' &bull; ' . esc($doctor['phone']) : '' ?></p>
                                    </div>
                                    <?php if ($isVerified): ?>
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full flex-shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                            Terverifikasi
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-[#B91C1C] border border-red-200 text-xs font-bold px-3 py-1 rounded-full flex-shrink-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]" aria-hidden="true"></span>
                                            Belum Verifikasi
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="grid grid-cols-2 gap-2 bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-3 text-xs">
                                    <div>
                                        <p class="text-[#5C5B57]">STR / SIP</p>
                                        <p class="font-mono-data text-[#111111] font-semibold mt-0.5 break-all">STR: <?= esc($doctor['str_number'] ?? '-') ?></p>
                                        <p class="font-mono-data text-[#4A4A48] break-all">SIP: <?= esc($doctor['sip_number'] ?? '-') ?></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[#5C5B57]">Tarif Konsultasi</p>
                                        <p class="font-mono-data text-sm font-extrabold text-[#003E7E] mt-0.5"><?= format_rupiah($doctor['consultation_fee'] ?? 0) ?></p>
                                    </div>
                                </div>
                                <form action="<?= base_url('admin/doctors/verify') ?>" method="POST" class="form-status">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="doctor_id" value="<?= (int) $doctor['id'] ?>">
                                    <?php if ($isVerified): ?>
                                        <button type="button" data-action="revoke" data-name="<?= esc($doctor['name']) ?>"
                                            class="btn-update-status w-full min-h-[44px] text-[#B91C1C] bg-red-50 border border-red-200 hover:bg-[#DC2626] hover:text-white text-xs font-bold px-4 py-2 rounded-[12px] transition-colors">
                                            Cabut Verifikasi
                                        </button>
                                    <?php else: ?>
                                        <button type="button" data-action="verify" data-name="<?= esc($doctor['name']) ?>"
                                            class="btn-update-status w-full min-h-[44px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                            Verifikasi Dokter
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[840px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold">Nama / Kontak</th>
                                    <th class="py-3.5 px-5 font-bold">Spesialisasi</th>
                                    <th class="py-3.5 px-5 font-bold">STR / SIP</th>
                                    <th class="py-3.5 px-5 font-bold">Tarif</th>
                                    <th class="py-3.5 px-5 font-bold text-center">Verifikasi</th>
                                    <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($doctors as $doctor):
                                    $isVerified = !empty($doctor['is_verified']);
                                ?>
                                    <tr class="admin-doctor-item hover:bg-[#F9F8F6] transition-colors" data-verified="<?= $isVerified ? 'verified' : 'unverified' ?>">
                                        <td class="py-4 px-5 align-middle">
                                            <p class="text-sm font-bold text-[#111111]"><?= esc($doctor['name']) ?></p>
                                            <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($doctor['email']) ?><?= !empty($doctor['phone']) ? ' &bull; ' . esc($doctor['phone']) : '' ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-sm font-medium text-[#111111]">
                                            <?= esc($doctor['specialization']) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-mono-data text-xs text-[#4A4A48]">
                                            <p><strong class="text-[#111111]">STR:</strong> <?= esc($doctor['str_number'] ?? '-') ?></p>
                                            <p><strong class="text-[#111111]">SIP:</strong> <?= esc($doctor['sip_number'] ?? '-') ?></p>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-mono-data text-sm font-bold text-[#003E7E]">
                                            <?= format_rupiah($doctor['consultation_fee'] ?? 0) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-center">
                                            <?php if ($isVerified): ?>
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                                    Terverifikasi
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center gap-1.5 bg-red-50 text-[#B91C1C] border border-red-200 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]" aria-hidden="true"></span>
                                                    Belum Verifikasi
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-right">
                                            <form action="<?= base_url('admin/doctors/verify') ?>" method="POST" class="inline-block form-status">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="doctor_id" value="<?= (int) $doctor['id'] ?>">
                                                <?php if ($isVerified): ?>
                                                    <button type="button" data-action="revoke" data-name="<?= esc($doctor['name']) ?>"
                                                        class="btn-update-status min-h-[44px] text-[#B91C1C] bg-red-50 border border-red-200 hover:bg-[#DC2626] hover:text-white text-xs font-bold px-4 py-2 rounded-[12px] transition-colors">
                                                        Cabut Verifikasi
                                                    </button>
                                                <?php else: ?>
                                                    <button type="button" data-action="verify" data-name="<?= esc($doctor['name']) ?>"
                                                        class="btn-update-status min-h-[44px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                        Verifikasi
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="admin-doctor-empty" class="hidden py-10 px-5 text-center space-y-3 border-t border-[#E7E2DA]">
                        <p class="text-sm font-bold text-[#111111]">Tidak ada dokter yang cocok dengan pencarian</p>
                        <button type="button" id="admin-doctor-reset" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                            Atur Ulang Pencarian
                        </button>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.password-toggle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const target = document.getElementById(this.getAttribute('data-toggle-target'));
            if (!target) return;
            const showing = target.type === 'text';
            target.type = showing ? 'password' : 'text';
            this.setAttribute('aria-label', showing ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });
    });

    const addForm = document.getElementById('add-doctor-form');
    const pwInput = document.getElementById('doc-password');
    const pwConfirmInput = document.getElementById('doc-password-confirm');
    const pwConfirmErr = document.getElementById('doc-password-confirm-error');
    const formErr = document.getElementById('add-doctor-form-error');

    function validatePasswordMatch() {
        if (!pwInput || !pwConfirmInput || !pwConfirmErr) return true;
        const pw = pwInput.value;
        const cf = pwConfirmInput.value;
        if (cf.length > 0 && pw !== cf) {
            pwConfirmErr.textContent = 'Konfirmasi kata sandi tidak sama dengan kata sandi.';
            pwConfirmErr.classList.remove('hidden');
            pwConfirmInput.setAttribute('aria-invalid', 'true');
            return false;
        }
        pwConfirmErr.textContent = '';
        pwConfirmErr.classList.add('hidden');
        pwConfirmInput.removeAttribute('aria-invalid');
        return true;
    }

    if (pwInput && pwConfirmInput) {
        pwInput.addEventListener('input', validatePasswordMatch);
        pwConfirmInput.addEventListener('input', validatePasswordMatch);
    }

    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            if (formErr) {
                formErr.textContent = '';
                formErr.classList.add('hidden');
            }
            if (!addForm.checkValidity()) {
                e.preventDefault();
                if (formErr) {
                    formErr.textContent = 'Lengkapi seluruh kolom wajib dengan format yang benar.';
                    formErr.classList.remove('hidden');
                }
                const firstInvalid = addForm.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }
            if (!validatePasswordMatch() || (pwInput && pwConfirmInput && pwInput.value !== pwConfirmInput.value)) {
                e.preventDefault();
                if (pwConfirmErr) {
                    pwConfirmErr.textContent = 'Konfirmasi kata sandi harus sama dengan kata sandi.';
                    pwConfirmErr.classList.remove('hidden');
                }
                if (pwConfirmInput) pwConfirmInput.focus();
            }
        });
    }

    document.querySelectorAll('.btn-update-status').forEach(btn => {
        btn.addEventListener('click', function() {
            const form = this.closest('.form-status');
            const isRevoke = this.getAttribute('data-action') === 'revoke';
            const docName = this.getAttribute('data-name') || 'Dokter ini';
            orionConfirm({
                title: isRevoke ? 'Cabut Verifikasi Dokter?' : 'Verifikasi Dokter?',
                text: isRevoke
                    ? `Status verifikasi ${docName} akan dicabut sehingga dokter tidak muncul di daftar pencarian pasien.`
                    : `Konfirmasi verifikasi STR/SIP untuk ${docName} agar aktif menerima pasien?`,
                confirmText: isRevoke ? 'Ya, Cabut Verifikasi' : 'Ya, Verifikasi',
                cancelText: 'Batal',
                danger: isRevoke
            }, function() {
                if (form) form.submit();
            });
        });
    });

    const searchInput = document.getElementById('admin-doctor-search');
    const filterButtons = document.querySelectorAll('.doc-filter-btn');
    const items = document.querySelectorAll('.admin-doctor-item');
    const emptyEl = document.getElementById('admin-doctor-empty');
    const resetBtn = document.getElementById('admin-doctor-reset');
    let activeFilter = 'all';

    const params = new URLSearchParams(window.location.search);
    const verifiedParam = params.get('verified');
    if (verifiedParam === '0' || verifiedParam === 'unverified') activeFilter = 'unverified';
    if (verifiedParam === '1' || verifiedParam === 'verified') activeFilter = 'verified';

    function updateFilterButtons() {
        filterButtons.forEach(btn => {
            const isActive = btn.getAttribute('data-verify-filter') === activeFilter;
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            btn.className = isActive
                ? 'doc-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors'
                : 'doc-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors';
        });
    }

    function applyDoctorFilters() {
        const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;
        items.forEach(item => {
            const status = item.getAttribute('data-verified');
            const matchesStatus = activeFilter === 'all' || status === activeFilter;
            const matchesQuery = !q || item.textContent.toLowerCase().includes(q);
            const show = matchesStatus && matchesQuery;
            item.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            activeFilter = this.getAttribute('data-verify-filter') || 'all';
            updateFilterButtons();
            applyDoctorFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyDoctorFilters);
    }
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            activeFilter = 'all';
            if (searchInput) searchInput.value = '';
            updateFilterButtons();
            applyDoctorFilters();
            if (searchInput) searchInput.focus();
        });
    }

    updateFilterButtons();
    applyDoctorFilters();
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
