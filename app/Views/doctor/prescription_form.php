<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $unitPrice = (float) ORION_MEDICINE_UNIT_PRICE; ?>
<div class="flex flex-col h-full bg-[#F5F1EC]">
    <header class="bg-[#003E7E] px-4 sm:px-6 pt-6 pb-10">
        <div class="max-w-2xl mx-auto">
            <div class="flex items-center text-white mb-5">
                <a href="<?= base_url('doctor/chat?id=' . (int) $appointment['id']) ?>" aria-label="Kembali ke Ruang Chat"
                    class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-white/10 transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <h1 class="text-lg sm:text-[22px] font-extrabold">Buat Resep &amp; Rekam Medis</h1>
            </div>

            <div class="flex items-center">
                <div class="w-11 h-11 bg-white/15 rounded-full flex items-center justify-center mr-3.5 text-white font-extrabold text-base flex-shrink-0" aria-hidden="true">
                    <?= esc(mb_strtoupper(mb_substr($appointment['patient_name'], 0, 1))) ?>
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-white text-sm sm:text-base truncate"><?= esc($appointment['patient_name']) ?></p>
                    <p class="text-[#D9E7F6] text-xs sm:text-sm truncate">Keluhan: <?= esc($appointment['reason']) ?></p>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto px-4 sm:px-6 pb-24 -mt-5">
        <form id="prescription-form" action="<?= base_url('doctor/write_prescription') ?>" method="POST" class="max-w-2xl mx-auto space-y-5">
            <?= csrf_field() ?>
            <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card space-y-4">
                <h2 class="font-bold text-[#111111] text-base">Diagnosis &amp; Tanda Vital</h2>

                <div>
                    <label for="rx-diagnosis" class="block text-sm font-semibold text-[#111111] mb-1.5">Diagnosis Utama <span class="text-[#B91C1C]">*</span></label>
                    <input type="text" id="rx-diagnosis" name="diagnosis" required placeholder="Contoh: ISPA, Gastritis, dll."
                           class="w-full min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label for="rx-bp" class="block text-xs font-semibold text-[#111111] mb-1">Tekanan Darah</label>
                        <input type="text" id="rx-bp" name="blood_pressure" placeholder="120/80" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm">
                    </div>
                    <div>
                        <label for="rx-weight" class="block text-xs font-semibold text-[#111111] mb-1">Berat Badan (kg)</label>
                        <input type="number" id="rx-weight" step="0.1" name="weight" placeholder="65" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm">
                    </div>
                    <div>
                        <label for="rx-height" class="block text-xs font-semibold text-[#111111] mb-1">Tinggi Badan (cm)</label>
                        <input type="number" id="rx-height" step="0.1" name="height" placeholder="170" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm">
                    </div>
                </div>

                <div>
                    <label for="rx-notes" class="block text-sm font-semibold text-[#111111] mb-1.5">Catatan Dokter</label>
                    <textarea id="rx-notes" name="notes" rows="3" placeholder="Saran istirahat, aturan minum obat, pantangan makanan..."
                              class="w-full px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111]"></textarea>
                </div>
            </section>

            <section class="bg-[#FFFFFF] rounded-[24px] p-5 orion-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-[#111111] text-base">Daftar Obat Resep</h2>
                        <p class="text-xs text-[#5C5B57] mt-0.5">Tarif standar obat klinik: <span class="font-mono-data font-semibold text-[#111111]"><?= format_rupiah($unitPrice) ?>/unit</span></p>
                    </div>
                    <button type="button" id="add-medicine" class="min-h-[44px] text-xs font-bold text-[#003E7E] px-4 py-2 bg-[#EDF4FC] border border-[#BFDBFE] rounded-[12px] hover:bg-[#dbeafe] transition-colors">
                        + Tambah Obat
                    </button>
                </div>

                <div id="medicines-container" class="space-y-4">
                    <div class="p-4 bg-[#F9F8F6] rounded-[16px] border border-[#E7E2DA] relative medicine-item">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label for="med-name-0" class="block text-xs font-semibold text-[#111111] mb-1">Nama Obat <span class="text-[#B91C1C]">*</span></label>
                                <input type="text" id="med-name-0" name="medicine_name[]" required placeholder="mis: Paracetamol"
                                       class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">
                            </div>
                            <div>
                                <label for="med-dosage-0" class="block text-xs font-semibold text-[#111111] mb-1">Dosis <span class="text-[#B91C1C]">*</span></label>
                                <input type="text" id="med-dosage-0" name="dosage[]" required placeholder="mis: 500mg"
                                       class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">
                            </div>
                            <div>
                                <label for="med-freq-0" class="block text-xs font-semibold text-[#111111] mb-1">Aturan Pakai <span class="text-[#B91C1C]">*</span></label>
                                <input type="text" id="med-freq-0" name="frequency[]" required placeholder="mis: 3x sehari"
                                       class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">
                            </div>
                            <div>
                                <label for="med-dur-0" class="block text-xs font-semibold text-[#111111] mb-1">Durasi</label>
                                <input type="text" id="med-dur-0" name="duration[]" value="3 Hari"
                                       class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">
                            </div>
                            <div>
                                <label for="med-qty-0" class="block text-xs font-semibold text-[#111111] mb-1">Jumlah (unit) <span class="text-[#B91C1C]">*</span></label>
                                <input type="number" id="med-qty-0" name="quantity[]" value="1" min="1" required
                                       class="med-qty-input w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm font-mono-data">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Estimate -->
                <div class="bg-[#EDF4FC] border border-[#BFDBFE] rounded-[16px] px-4 py-3 flex items-center justify-between gap-3">
                    <span class="text-xs font-bold text-[#003E7E]">Estimasi Biaya Tebus Obat Pasien</span>
                    <span id="rx-total-estimate" class="font-mono-data text-base font-extrabold text-[#003E7E]"><?= format_rupiah($unitPrice) ?></span>
                </div>
            </section>

            <button id="rx-submit-btn" type="button" class="w-full min-h-[48px] btn-primary rounded-[16px] font-bold text-sm sm:text-base">
                Terbitkan Resep &amp; Selesaikan Konsultasi
            </button>
        </form>
    </div>
</div>

<script>
var MED_UNIT_PRICE = <?= (int) $unitPrice ?>;
var medIndex = 1;
var rxPatientName = <?= json_encode((string) ($appointment['patient_name'] ?? 'pasien ini')) ?>;

function updateRxEstimate() {
    var totalUnits = 0;
    document.querySelectorAll('.med-qty-input').forEach(function(inp) {
        var v = parseInt(inp.value, 10);
        if (!isNaN(v) && v > 0) totalUnits += v;
    });
    var el = document.getElementById('rx-total-estimate');
    if (el) el.textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(totalUnits * MED_UNIT_PRICE);
}

document.getElementById('medicines-container')?.addEventListener('input', function(e) {
    if (e.target && e.target.classList.contains('med-qty-input')) {
        updateRxEstimate();
    }
});

document.getElementById('add-medicine')?.addEventListener('click', function() {
    var idx = medIndex++;
    var container = document.getElementById('medicines-container');
    var div = document.createElement('div');
    div.className = 'p-4 bg-[#F9F8F6] rounded-[16px] border border-[#E7E2DA] relative medicine-item';
    div.innerHTML = ''
        + '<div class="flex justify-end mb-2">'
        + '  <button type="button" aria-label="Hapus baris obat ini" class="remove-medicine min-w-[44px] min-h-[44px] px-3 bg-red-50 text-[#B91C1C] border border-red-200 rounded-[12px] hover:bg-red-100 text-xs font-bold inline-flex items-center justify-center">Hapus Obat</button>'
        + '</div>'
        + '<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">'
        + '  <div class="sm:col-span-2">'
        + '    <label for="med-name-' + idx + '" class="block text-xs font-semibold text-[#111111] mb-1">Nama Obat <span class="text-[#B91C1C]">*</span></label>'
        + '    <input type="text" id="med-name-' + idx + '" name="medicine_name[]" required placeholder="mis: Paracetamol" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">'
        + '  </div>'
        + '  <div>'
        + '    <label for="med-dosage-' + idx + '" class="block text-xs font-semibold text-[#111111] mb-1">Dosis <span class="text-[#B91C1C]">*</span></label>'
        + '    <input type="text" id="med-dosage-' + idx + '" name="dosage[]" required placeholder="mis: 500mg" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">'
        + '  </div>'
        + '  <div>'
        + '    <label for="med-freq-' + idx + '" class="block text-xs font-semibold text-[#111111] mb-1">Aturan Pakai <span class="text-[#B91C1C]">*</span></label>'
        + '    <input type="text" id="med-freq-' + idx + '" name="frequency[]" required placeholder="mis: 3x sehari" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">'
        + '  </div>'
        + '  <div>'
        + '    <label for="med-dur-' + idx + '" class="block text-xs font-semibold text-[#111111] mb-1">Durasi</label>'
        + '    <input type="text" id="med-dur-' + idx + '" name="duration[]" value="3 Hari" class="w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm">'
        + '  </div>'
        + '  <div>'
        + '    <label for="med-qty-' + idx + '" class="block text-xs font-semibold text-[#111111] mb-1">Jumlah (unit) <span class="text-[#B91C1C]">*</span></label>'
        + '    <input type="number" id="med-qty-' + idx + '" name="quantity[]" value="1" min="1" required class="med-qty-input w-full min-h-[44px] px-3.5 py-2.5 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm font-mono-data">'
        + '  </div>'
        + '</div>';
    container.appendChild(div);
    div.querySelector('.remove-medicine').addEventListener('click', function() {
        div.remove();
        updateRxEstimate();
    });
    updateRxEstimate();
});

document.getElementById('rx-submit-btn')?.addEventListener('click', function() {
    var form = document.getElementById('prescription-form');
    if (!form) return;
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }
    var itemCount = form.querySelectorAll('.medicine-item').length;
    var estText = document.getElementById('rx-total-estimate')?.textContent || '';
    orionConfirm({
        title: 'Terbitkan Resep & Selesaikan Sesi?',
        text: 'Resep berisi ' + itemCount + ' jenis obat (estimasi ' + estText + ') untuk ' + rxPatientName + ' akan diterbitkan dan sesi konsultasi akan diselesaikan.',
        confirmText: 'Ya, Terbitkan Resep',
        cancelText: 'Periksa Lagi',
        danger: false
    }, function() {
        var btn = document.getElementById('rx-submit-btn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Menerbitkan Resep...';
        }
        form.submit();
    });
});
</script>
<?= $this->endSection() ?>
