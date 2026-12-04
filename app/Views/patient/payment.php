<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$isConsultation = ($payment['type'] ?? 'consultation') === 'consultation';
$adminFee = $isConsultation ? ORION_ADMIN_FEE : 0;
// Blocker #4: Membaca total langsung dari nilai tersimpan di database (payments.amount)
$totalPay = (float) $payment['amount'];
$baseConsultFee = $isConsultation ? max(0, $totalPay - $adminFee) : $totalPay;
?>
<div class="h-full bg-[#F5F1EC] overflow-y-auto fade-in">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] sticky top-0 z-10 flex items-center justify-between">
        <a href="<?= base_url($isConsultation ? 'patient/history' : 'patient/prescription') ?>" aria-label="Kembali"
            class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors flex items-center justify-center">
            <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h1 class="text-base sm:text-lg font-extrabold text-[#111111]">
            Pembayaran <?= $isConsultation ? 'Konsultasi' : 'Resep Obat' ?>
        </h1>
        <div class="w-11" aria-hidden="true"></div>
    </header>

    <div class="p-4 sm:p-6 max-w-lg mx-auto pb-20">

        <!-- Info Card -->
        <div class="bg-[#FFFFFF] rounded-[24px] p-5 sm:p-6 shadow-sm border border-[#E7E2DA] mb-5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#5C5B57] mb-4">Rincian Tagihan</h2>

            <?php if ($isConsultation): ?>
                <div class="flex items-center mb-5 pb-4 border-b border-[#E7E2DA]">
                    <div class="w-12 h-12 bg-[#EDF4FC] text-[#003E7E] rounded-[16px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-[#111111] text-sm sm:text-base"><?= esc($appointment['doctor_name'] ?? 'Dokter') ?></p>
                        <p class="text-xs font-semibold text-[#0E6F69]"><?= esc($appointment['specialization'] ?? 'Spesialis') ?></p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-[#5C5B57]">Jadwal Konsultasi</span>
                        <span class="font-mono-data font-semibold text-[#111111] text-xs sm:text-sm">
                            <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5C5B57]">Biaya Konsultasi</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($baseConsultFee) ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5C5B57]">Biaya Admin Klinik</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($adminFee) ?></span>
                    </div>
            <?php else: ?>
                <div class="flex items-center mb-5 pb-4 border-b border-[#E7E2DA]">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-700 rounded-[16px] flex items-center justify-center mr-3.5 flex-shrink-0">
                        <svg class="w-6 h-6" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-[#111111] text-sm sm:text-base">Tebus Obat Resep</p>
                        <p class="text-xs text-[#5C5B57]">Resep dari <?= esc($appointment['doctor_name'] ?? 'Dokter') ?></p>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center">
                        <span class="text-[#5C5B57]">Total Biaya Obat</span>
                        <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($payment['amount']) ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5C5B57]">Biaya Admin</span>
                        <span class="font-mono-data font-semibold text-emerald-700">Rp0 (Gratis)</span>
                    </div>
            <?php endif; ?>

                <div class="h-px bg-[#E7E2DA] my-3"></div>

                <div class="flex justify-between items-center">
                    <span class="font-extrabold text-[#111111]">Total Pembayaran</span>
                    <span class="font-mono-data font-extrabold text-xl text-[#003E7E]"><?= format_rupiah($totalPay) ?></span>
                </div>
            </div>
        </div>

        <form action="<?= base_url('patient/process_payment') ?>" method="POST" id="payment-form" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="payment_id" value="<?= (int) $payment['id'] ?>">

            <fieldset class="mb-6">
                <legend class="text-xs font-bold uppercase tracking-wider text-[#5C5B57] mb-3 px-1">Pilih Metode Pembayaran</legend>
                <div class="space-y-3">
                    <!-- BCA VA -->
                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="bca_va" class="peer sr-only payment-method-radio" checked>
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-all flex items-center shadow-sm">
                            <div class="w-11 h-11 bg-[#EDF4FC] rounded-[12px] flex items-center justify-center mr-3.5 text-[#003E7E] font-extrabold text-xs">BCA</div>
                            <div class="flex-1">
                                <p class="font-bold text-[#111111] text-sm">BCA Virtual Account</p>
                                <p class="text-xs text-[#5C5B57]">Diverifikasi oleh admin klinik</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center transition-colors" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0 transition-opacity"></span>
                            </span>
                        </div>
                    </label>

                    <!-- GoPay -->
                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="gopay" class="peer sr-only payment-method-radio">
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-all flex items-center shadow-sm">
                            <div class="w-11 h-11 bg-emerald-50 rounded-[12px] flex items-center justify-center mr-3.5 text-emerald-800 font-extrabold text-xs">GPY</div>
                            <div class="flex-1">
                                <p class="font-bold text-[#111111] text-sm">GoPay</p>
                                <p class="text-xs text-[#5C5B57]">Diverifikasi oleh admin klinik</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center transition-colors" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0 transition-opacity"></span>
                            </span>
                        </div>
                    </label>

                    <!-- Transfer Manual -->
                    <label class="block relative cursor-pointer">
                        <input type="radio" name="payment_method" value="manual_transfer" class="peer sr-only payment-method-radio">
                        <div class="bg-[#FFFFFF] rounded-[16px] p-4 border-2 border-[#E7E2DA] peer-checked:border-[#003E7E] peer-checked:bg-[#EDF4FC]/60 peer-focus-visible:ring-2 peer-focus-visible:ring-[#003E7E] transition-all flex items-center shadow-sm">
                            <div class="w-11 h-11 bg-amber-50 rounded-[12px] flex items-center justify-center mr-3.5 text-amber-800 font-extrabold text-xs">TRF</div>
                            <div class="flex-1">
                                <p class="font-bold text-[#111111] text-sm">Transfer Manual</p>
                                <p class="text-xs text-[#5C5B57]">Wajib unggah bukti transfer (JPG/PNG/PDF maks. 5 MB)</p>
                            </div>
                            <span class="radio-ring w-5 h-5 rounded-full border-2 border-[#D3CEC6] flex items-center justify-center transition-colors" aria-hidden="true">
                                <span class="radio-dot w-2.5 h-2.5 bg-[#003E7E] rounded-full opacity-0 transition-opacity"></span>
                            </span>
                        </div>
                    </label>
                </div>
            </fieldset>

            <div class="mb-5 bg-amber-50/80 border border-amber-200 rounded-[16px] p-3.5 text-xs text-amber-900 leading-relaxed">
                <strong>Catatan Verifikasi:</strong> Setelah konfirmasi dikirim, pembayaran berstatus <strong>Menunggu Verifikasi</strong> sampai admin klinik memeriksa bukti bayar dan menyetujuinya menjadi <strong>Lunas</strong>.
            </div>

            <div id="upload-section" class="mb-6 hidden bg-[#FFFFFF] p-5 rounded-[20px] border border-[#E7E2DA] shadow-sm">
                <h3 class="text-sm font-bold text-[#111111] mb-1">Unggah Bukti Transfer</h3>
                <p class="text-xs text-[#5C5B57] mb-3">Transfer ke rekening <strong>BCA 1234567890 a.n. Orion Clinic</strong></p>
                <label for="bukti_transfer" class="flex flex-col items-center justify-center w-full min-h-[120px] border-2 border-[#D3CEC6] border-dashed rounded-[14px] cursor-pointer bg-[#F9F8F6] hover:bg-[#EBE7E1] transition-colors p-4 text-center">
                    <svg class="w-6 h-6 mb-2 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <span class="text-xs text-[#4A4A48]"><strong class="text-[#003E7E]">Klik untuk unggah</strong> bukti pembayaran</span>
                    <span id="file-name" class="text-xs text-[#003E7E] mt-2 font-bold hidden"></span>
                    <input id="bukti_transfer" name="bukti_transfer" type="file" class="sr-only" accept="image/jpeg,image/png,image/webp,application/pdf">
                </label>
            </div>

            <button type="submit" class="w-full min-h-[50px] btn-primary font-bold py-3.5 px-4 rounded-[16px] flex items-center justify-center text-sm sm:text-base">
                Kirim Konfirmasi Pembayaran (<?= format_rupiah($totalPay) ?>)
                <svg class="w-5 h-5 ml-2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('.payment-method-radio');
    const uploadSection = document.getElementById('upload-section');
    const fileInput = document.getElementById('bukti_transfer');
    const fileNameDisplay = document.getElementById('file-name');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'manual_transfer') {
                uploadSection.classList.remove('hidden');
                fileInput.setAttribute('required', 'required');
            } else {
                uploadSection.classList.add('hidden');
                fileInput.removeAttribute('required');
            }
        });
    });

    fileInput.addEventListener('change', function() {
        if (this.files && this.files.length > 0) {
            fileNameDisplay.textContent = this.files[0].name;
            fileNameDisplay.classList.remove('hidden');
        } else {
            fileNameDisplay.classList.add('hidden');
        }
    });
});
</script>
<?= $this->endSection() ?>
