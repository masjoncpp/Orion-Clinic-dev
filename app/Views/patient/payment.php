<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$isConsultation = ($payment['type'] ?? 'consultation') === 'consultation';
$adminFee = $isConsultation ? ORION_ADMIN_FEE : 0;
$totalPay = (float) $payment['amount'];
$baseConsultFee = $isConsultation ? max(0, $totalPay - $adminFee) : $totalPay;
$payStatus = strtolower((string) ($payment['status'] ?? 'pending'));
$statusBadgeMap = [
    'paid'                 => ['label' => 'Lunas', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
    'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
    'failed'               => ['label' => 'Gagal', 'class' => 'bg-red-50 text-[#B91C1C] border border-red-200', 'dot' => 'bg-[#DC2626]'],
    'pending'              => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
];
$badgeMeta = $statusBadgeMap[$payStatus] ?? $statusBadgeMap['pending'];
?>
<div class="h-full bg-[#F5F1EC] overflow-y-auto">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] sticky top-0 z-10 flex items-center justify-between gap-2">
        <a href="<?= base_url($isConsultation ? 'patient/history' : 'patient/prescription') ?>" aria-label="Kembali"
            class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111] truncate">
            Pembayaran <?= $isConsultation ? 'Konsultasi' : 'Tebus Obat' ?>
        </h1>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full flex-shrink-0 <?= $badgeMeta['class'] ?>">
            <span class="w-1.5 h-1.5 rounded-full <?= $badgeMeta['dot'] ?>" aria-hidden="true"></span>
            <?= esc($badgeMeta['label']) ?>
        </span>
    </header>

    <div class="p-4 sm:p-6 max-w-2xl mx-auto pb-24">

        <?php if ($isConsultation): ?>
            <ol aria-label="Tahapan pemesanan konsultasi" class="grid grid-cols-3 gap-2 text-xs mb-5">
                <li class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 rounded-[12px] px-3 py-2 text-emerald-800 font-semibold">
                    <span class="font-mono-data w-5 h-5 rounded-full bg-emerald-600 text-white text-[11px] inline-flex items-center justify-center flex-shrink-0" aria-hidden="true">&#10003;</span>
                    <span class="truncate">Pilih Dokter</span>
                </li>
                <li class="flex items-center gap-2 bg-emerald-50 border border-emerald-200 rounded-[12px] px-3 py-2 text-emerald-800 font-semibold">
                    <span class="font-mono-data w-5 h-5 rounded-full bg-emerald-600 text-white text-[11px] inline-flex items-center justify-center flex-shrink-0" aria-hidden="true">&#10003;</span>
                    <span class="truncate">Pilih Jadwal</span>
                </li>
                <li class="flex items-center gap-2 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[12px] px-3 py-2 text-[#003E7E] font-bold">
                    <span class="font-mono-data w-5 h-5 rounded-full bg-[#003E7E] text-white text-[11px] inline-flex items-center justify-center flex-shrink-0">3</span>
                    <span class="truncate">Bayar</span>
                </li>
            </ol>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div role="alert" class="mb-5 bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <!-- Rincian Tagihan -->
        <section class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 orion-card mb-5" aria-labelledby="bill-heading">
            <h2 id="bill-heading" class="text-base font-bold text-[#111111] mb-4">Rincian Tagihan</h2>

            <?php if ($isConsultation): ?>
                <div class="flex items-center mb-5 pb-4 border-b border-[#E7E2DA]">
                    <div class="w-12 h-12 bg-[#EDF4FC] text-[#003E7E] rounded-full flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-[#111111] text-sm sm:text-base truncate"><?= esc($appointment['doctor_name'] ?? 'Dokter') ?></p>
                        <p class="text-xs font-semibold text-[#0E6F69]"><?= esc($appointment['specialization'] ?? 'Spesialis') ?></p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-[#5C5B57]">Jadwal Konsultasi</span>
                        <span class="font-mono-data font-semibold text-[#111111] text-xs sm:text-sm text-right">
                            <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-[#5C5B57]">Biaya Konsultasi</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($baseConsultFee) ?></span>
                    </div>
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-[#5C5B57]">Biaya Admin Klinik</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($adminFee) ?></span>
                    </div>
            <?php else: ?>
                <div class="flex items-center mb-5 pb-4 border-b border-[#E7E2DA]">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-800 rounded-[12px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-[#111111] text-sm sm:text-base">Tebus Obat</p>
                        <p class="text-xs text-[#5C5B57]">Resep dari <?= esc($appointment['doctor_name'] ?? 'Dokter') ?></p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-[#5C5B57]">Total Biaya Obat</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($payment['amount']) ?></span>
                    </div>
                    <div class="flex justify-between items-center gap-3">
                        <span class="text-[#5C5B57]">Biaya Admin</span>
                        <span class="font-mono-data font-semibold text-emerald-800">Rp0 (Gratis)</span>
                    </div>
            <?php endif; ?>

                <div class="h-px bg-[#E7E2DA] my-3"></div>

                <div class="flex justify-between items-center gap-3">
                    <span class="font-extrabold text-[#111111]">Total Pembayaran</span>
                    <span class="font-mono-data font-extrabold text-xl text-[#003E7E]"><?= format_rupiah($totalPay) ?></span>
                </div>
            </div>
        </section>

        <form action="<?= base_url('patient/process_payment') ?>" method="POST" id="payment-form" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>">

            <fieldset class="mb-5">
                <legend class="text-base font-bold text-[#111111] mb-3 px-1">Pilih Metode Pembayaran</legend>
                <div class="space-y-3">
                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="bca_va" class="peer sr-only payment-method-radio" checked>
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-colors flex items-center">
                            <div class="w-11 h-11 bg-[#EDF4FC] rounded-[12px] flex items-center justify-center mr-3.5 text-[#003E7E] font-extrabold text-xs flex-shrink-0">BCA</div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-[#111111] text-sm">BCA Virtual Account</p>
                                <p class="text-xs text-[#5C5B57]">Simulasi VA klinik, diverifikasi oleh admin klinik</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0"></span>
                            </span>
                        </div>
                    </label>

                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="gopay" class="peer sr-only payment-method-radio">
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-colors flex items-center">
                            <div class="w-11 h-11 bg-emerald-50 rounded-[12px] flex items-center justify-center mr-3.5 text-emerald-800 font-extrabold text-xs flex-shrink-0">GPY</div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-[#111111] text-sm">GoPay</p>
                                <p class="text-xs text-[#5C5B57]">Simulasi e-wallet klinik, diverifikasi oleh admin klinik</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0"></span>
                            </span>
                        </div>
                    </label>

                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="manual_transfer" class="peer sr-only payment-method-radio">
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-colors flex items-center">
                            <div class="w-11 h-11 bg-amber-50 rounded-[12px] flex items-center justify-center mr-3.5 text-amber-800 font-extrabold text-xs flex-shrink-0">TRF</div>
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-[#111111] text-sm">Transfer Manual</p>
                                <p class="text-xs text-[#5C5B57]">Wajib unggah bukti transfer (JPG/PNG/WEBP/PDF maks. 5 MB)</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0"></span>
                            </span>
                        </div>
                    </label>
                </div>
            </fieldset>

            <div class="mb-5 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[16px] p-4 text-xs text-[#003E7E] leading-relaxed">
                <strong>Langkah Selanjutnya:</strong> Setelah konfirmasi dikirim, pembayaran berstatus <strong>Menunggu Verifikasi</strong> sampai admin klinik memeriksa bukti bayar dan memperbaruinya menjadi <strong>Lunas</strong>.
            </div>

            <section id="upload-section" class="mb-6 bg-[#FFFFFF] p-5 rounded-[24px] border border-[#E7E2DA] orion-card" aria-labelledby="upload-heading">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <h2 id="upload-heading" class="text-sm font-bold text-[#111111]">Bukti Pembayaran</h2>
                    <span id="upload-req-badge" class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]">Opsional</span>
                </div>
                <p id="method-instruction" class="text-xs text-[#5C5B57] mb-3 leading-relaxed">
                    Nomor VA simulasi: <strong class="font-mono-data text-[#111111]">880100<?= str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT) ?></strong> (Data Simulasi Pembayaran). Anda dapat melampirkan bukti tangkapan layar pembayaran bila tersedia.
                </p>
                <label for="bukti_transfer" class="focus-within-ring flex flex-col items-center justify-center w-full min-h-[120px] border-2 border-[#D3CEC6] border-dashed rounded-[16px] cursor-pointer bg-[#F9F8F6] hover:bg-[#EBE7E1] transition-colors p-4 text-center">
                    <svg class="w-6 h-6 mb-2 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <span class="text-xs text-[#4A4A48]"><strong class="text-[#003E7E]">Pilih file</strong> bukti pembayaran (JPG, PNG, WEBP, PDF maks. 5 MB)</span>
                    <span id="file-name" class="text-xs text-[#003E7E] mt-2 font-bold hidden"></span>
                    <input id="bukti_transfer" name="bukti_transfer" type="file" class="sr-only" accept="image/jpeg,image/png,image/webp,application/pdf">
                </label>
                <p id="file-error" role="alert" class="text-xs font-semibold text-[#B91C1C] mt-2 hidden"></p>
            </section>

            <button id="payment-submit-btn" type="submit" class="w-full min-h-[48px] btn-primary font-bold py-3 px-4 rounded-[16px] flex items-center justify-center text-sm sm:text-base">
                Kirim Konfirmasi Pembayaran (<?= format_rupiah($totalPay) ?>)
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var radios = document.querySelectorAll('.payment-method-radio');
    var fileInput = document.getElementById('bukti_transfer');
    var fileNameDisplay = document.getElementById('file-name');
    var fileError = document.getElementById('file-error');
    var reqBadge = document.getElementById('upload-req-badge');
    var instruction = document.getElementById('method-instruction');
    var form = document.getElementById('payment-form');
    var submitBtn = document.getElementById('payment-submit-btn');
    var paymentIdPad = <?= json_encode(str_pad((string) $payment['id'], 6, '0', STR_PAD_LEFT)) ?>;

    function updateMethodUI(val) {
        if (val === 'manual_transfer') {
            fileInput.setAttribute('required', 'required');
            reqBadge.textContent = 'Wajib';
            reqBadge.className = 'text-xs font-bold px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200';
            instruction.innerHTML = 'Rekening tujuan (Simulasi Pembayaran): <strong class="font-mono-data text-[#111111]">BCA 1234567890 a.n. Orion Clinic</strong>. Wajib unggah bukti transfer.';
        } else if (val === 'gopay') {
            fileInput.removeAttribute('required');
            reqBadge.textContent = 'Opsional';
            reqBadge.className = 'text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]';
            instruction.textContent = 'Selesaikan pembayaran GoPay (Simulasi Pembayaran), lalu kirim konfirmasi agar admin dapat memverifikasi.';
        } else {
            fileInput.removeAttribute('required');
            reqBadge.textContent = 'Opsional';
            reqBadge.className = 'text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#F5F1EC] text-[#5C5B57] border border-[#D3CEC6]';
            instruction.innerHTML = 'Nomor VA simulasi: <strong class="font-mono-data text-[#111111]">880100' + paymentIdPad + '</strong> (Simulasi Pembayaran). Anda dapat melampirkan bukti tangkapan layar pembayaran bila tersedia.';
        }
        fileError.classList.add('hidden');
    }

    radios.forEach(function(radio) {
        radio.addEventListener('change', function() { updateMethodUI(this.value); });
    });

    fileInput.addEventListener('change', function() {
        fileError.classList.add('hidden');
        if (this.files && this.files.length > 0) {
            var file = this.files[0];
            var allowed = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
            if (file.size > 5 * 1024 * 1024) {
                fileError.textContent = 'Ukuran file melebihi batas 5 MB. Pilih file yang lebih kecil.';
                fileError.classList.remove('hidden');
                this.value = '';
                fileNameDisplay.classList.add('hidden');
                return;
            }
            if (file.type && allowed.indexOf(file.type) === -1) {
                fileError.textContent = 'Format file harus JPG, PNG, WEBP, atau PDF.';
                fileError.classList.remove('hidden');
                this.value = '';
                fileNameDisplay.classList.add('hidden');
                return;
            }
            fileNameDisplay.textContent = file.name;
            fileNameDisplay.classList.remove('hidden');
        } else {
            fileNameDisplay.classList.add('hidden');
        }
    });

    if (form) {
        form.addEventListener('submit', function(e) {
            var selected = form.querySelector('.payment-method-radio:checked');
            if (selected && selected.value === 'manual_transfer' && (!fileInput.files || fileInput.files.length === 0)) {
                e.preventDefault();
                fileError.textContent = 'Bukti transfer wajib diunggah untuk metode Transfer Manual.';
                fileError.classList.remove('hidden');
                fileInput.focus();
                return;
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim Konfirmasi...';
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
