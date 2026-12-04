<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="flex flex-col h-full bg-[#F5F1EC] fade-in">
    <!-- Header -->
    <div class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-10">
        <div class="max-w-3xl mx-auto">
            <div class="flex items-center text-white mb-5">
                <a href="<?= base_url('doctor/chat?id=' . (int) $appointment['id']) ?>" aria-label="Kembali ke Ruang Chat"
                    class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-white/10 transition-colors mr-2 flex items-center justify-center">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-base sm:text-lg font-extrabold">Buat Resep &amp; Rekam Medis</h1>
            </div>

            <div class="flex items-center">
                <div class="w-11 h-11 bg-white/15 rounded-full flex items-center justify-center mr-3.5 text-white font-extrabold text-base flex-shrink-0">
                    <?= esc(mb_strtoupper(mb_substr($appointment['patient_name'], 0, 1))) ?>
                </div>
                <div class="min-w-0">
                    <h2 class="font-bold text-white text-sm sm:text-base truncate"><?= esc($appointment['patient_name']) ?></h2>
                    <p class="text-[#D9E7F6] text-xs sm:text-sm truncate">Keluhan: <?= esc($appointment['reason']) ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto px-4 sm:px-6 pb-20 -mt-5">
        <form action="<?= base_url('doctor/write_prescription') ?>" method="POST" class="max-w-3xl mx-auto space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm space-y-4">
                <h2 class="font-extrabold text-[#111111] text-base">Diagnosis &amp; Tanda Vital</h2>

                <div>
                    <label for="rx-diagnosis" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Diagnosis Utama <span class="text-red-600">*</span></label>
                    <input type="text" id="rx-diagnosis" name="diagnosis" required placeholder="Contoh: ISPA, Gastritis, dll."
                           class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="rx-bp" class="block text-xs font-bold text-[#4A4A48] mb-1">Tekanan Darah</label>
                        <input type="text" id="rx-bp" name="blood_pressure" placeholder="120/80" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] text-sm">
                    </div>
                    <div>
                        <label for="rx-weight" class="block text-xs font-bold text-[#4A4A48] mb-1">Berat Badan (kg)</label>
                        <input type="number" id="rx-weight" step="0.1" name="weight" placeholder="65" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] text-sm">
                    </div>
                    <div>
                        <label for="rx-height" class="block text-xs font-bold text-[#4A4A48] mb-1">Tinggi Badan (cm)</label>
                        <input type="number" id="rx-height" step="0.1" name="height" placeholder="170" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] text-sm">
                    </div>
                </div>

                <div>
                    <label for="rx-notes" class="block text-xs font-bold text-[#4A4A48] mb-1.5">Catatan Dokter</label>
                    <textarea id="rx-notes" name="notes" rows="3" placeholder="Saran istirahat, aturan minum obat, pantangan makanan..."
                              class="w-full px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111]"></textarea>
                </div>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 border border-[#E7E2DA] shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-extrabold text-[#111111] text-base">Daftar Obat Resep</h2>
                    <button type="button" id="add-medicine" class="min-h-[38px] text-xs font-bold text-[#003E7E] px-3.5 py-1.5 bg-[#EDF4FC] border border-[#BFDBFE] rounded-full hover:bg-[#dbeafe] transition-colors">
                        + Tambah Obat
                    </button>
                </div>

                <div id="medicines-container" class="space-y-4">
                    <div class="p-4 bg-[#F9F8F6] rounded-[16px] border border-[#E7E2DA] relative medicine-item">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                            <div class="md:col-span-2">
                                <label for="med-name-0" class="block text-xs font-bold text-[#4A4A48] mb-1">Nama Obat <span class="text-red-600">*</span></label>
                                <input type="text" id="med-name-0" name="medicine_name[]" required placeholder="mis: Paracetamol"
                                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                            </div>
                            <div>
                                <label for="med-dosage-0" class="block text-xs font-bold text-[#4A4A48] mb-1">Dosis <span class="text-red-600">*</span></label>
                                <input type="text" id="med-dosage-0" name="dosage[]" required placeholder="mis: 500mg"
                                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                            </div>
                            <div>
                                <label for="med-freq-0" class="block text-xs font-bold text-[#4A4A48] mb-1">Aturan Pakai <span class="text-red-600">*</span></label>
                                <input type="text" id="med-freq-0" name="frequency[]" required placeholder="mis: 3x sehari"
                                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label for="med-dur-0" class="block text-xs font-bold text-[#4A4A48] mb-1">Durasi</label>
                                    <input type="text" id="med-dur-0" name="duration[]" value="3 Hari"
                                           class="w-full min-h-[42px] px-2.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                                </div>
                                <div>
                                    <label for="med-qty-0" class="block text-xs font-bold text-[#4A4A48] mb-1">Jumlah <span class="text-red-600">*</span></label>
                                    <input type="number" id="med-qty-0" name="quantity[]" value="1" min="1" required
                                           class="w-full min-h-[42px] px-2.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <button type="submit" class="w-full min-h-[50px] btn-primary rounded-[16px] font-bold text-sm sm:text-base">
                Terbitkan Resep &amp; Selesaikan Konsultasi
            </button>
        </form>
    </div>
</div>

<script>
let medIndex = 1;
document.getElementById('add-medicine')?.addEventListener('click', function() {
    const idx = medIndex++;
    const container = document.getElementById('medicines-container');
    const div = document.createElement('div');
    div.className = 'p-4 bg-[#F9F8F6] rounded-[16px] border border-[#E7E2DA] relative medicine-item';
    div.innerHTML = `
        <button type="button" aria-label="Hapus baris obat ini" class="absolute -top-2.5 -right-2.5 w-8 h-8 bg-red-50 text-[#B91C1C] border border-red-200 rounded-full hover:bg-red-100 remove-medicine shadow-sm flex items-center justify-center">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <div class="md:col-span-2">
                <label for="med-name-${idx}" class="block text-xs font-bold text-[#4A4A48] mb-1">Nama Obat <span class="text-red-600">*</span></label>
                <input type="text" id="med-name-${idx}" name="medicine_name[]" required placeholder="mis: Paracetamol"
                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
            </div>
            <div>
                <label for="med-dosage-${idx}" class="block text-xs font-bold text-[#4A4A48] mb-1">Dosis <span class="text-red-600">*</span></label>
                <input type="text" id="med-dosage-${idx}" name="dosage[]" required placeholder="mis: 500mg"
                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
            </div>
            <div>
                <label for="med-freq-${idx}" class="block text-xs font-bold text-[#4A4A48] mb-1">Aturan Pakai <span class="text-red-600">*</span></label>
                <input type="text" id="med-freq-${idx}" name="frequency[]" required placeholder="mis: 3x sehari"
                       class="w-full min-h-[42px] px-3.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="med-dur-${idx}" class="block text-xs font-bold text-[#4A4A48] mb-1">Durasi</label>
                    <input type="text" id="med-dur-${idx}" name="duration[]" value="3 Hari"
                           class="w-full min-h-[42px] px-2.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                </div>
                <div>
                    <label for="med-qty-${idx}" class="block text-xs font-bold text-[#4A4A48] mb-1">Jumlah <span class="text-red-600">*</span></label>
                    <input type="number" id="med-qty-${idx}" name="quantity[]" value="1" min="1" required
                           class="w-full min-h-[42px] px-2.5 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-sm">
                </div>
            </div>
        </div>
    `;
    container.appendChild(div);
    div.querySelector('.remove-medicine').addEventListener('click', function() { div.remove(); });
});
</script>
<?= $this->endSection() ?>
