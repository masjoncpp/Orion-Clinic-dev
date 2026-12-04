<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="patient-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative fade-in">
    <div class="flex-1 overflow-y-auto pb-24 md:pb-8">
        <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 border-b border-[#D3CEC6] flex items-center sticky top-0 z-10">
            <a href="<?= base_url('doctor') ?>" aria-label="Kembali ke Dashboard"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center md:hidden">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-base sm:text-xl font-extrabold text-[#111111]">Data Pasien</h1>
        </header>

        <div class="bg-[#FFFFFF] px-4 sm:px-6 py-4 border-b border-[#E7E2DA]">
            <div class="max-w-5xl mx-auto relative">
                <label for="doctor-patient-search" class="sr-only">Cari nama pasien, ID, atau jenis kelamin</label>
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="doctor-patient-search" type="search" placeholder="Cari nama pasien, ID, atau jenis kelamin..."
                    class="w-full min-h-[44px] pl-10 pr-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-3.5">
            <?php if (empty($patients)): ?>
                <div class="bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                    <p class="text-[#5C5B57] text-sm">Belum ada data pasien terdaftar pada jadwal Anda.</p>
                </div>
            <?php else: ?>
                <div id="patient-empty-search" class="hidden bg-[#FFFFFF] rounded-[24px] p-8 text-center border border-dashed border-[#D3CEC6]">
                    <p class="text-sm font-bold text-[#111111]">Pasien tidak ditemukan</p>
                    <p class="text-xs text-[#5C5B57] mt-1">Coba kata kunci pencarian lain.</p>
                </div>
                <?php foreach ($patients as $p):
                    $genderLabel = gender_label($p['gender'] ?? '');
                    $searchStr = strtolower(($p['name'] ?? '') . ' #' . ($p['id'] ?? '') . ' ' . $genderLabel);
                    $pName = $p['name'] ?? 'Pasien';
                    $pInitials = mb_strtoupper(mb_substr($pName, 0, 1));
                    $pLastSpace = strrpos($pName, ' ');
                    if ($pLastSpace !== false) $pInitials .= mb_strtoupper(mb_substr($pName, $pLastSpace + 1, 1));
                    $ageStr = !empty($p['date_of_birth']) ? date_diff(date_create($p['date_of_birth']), date_create('today'))->y . ' Tahun' : 'Usia belum diisi';
                ?>
                    <a href="<?= base_url('doctor/patientHistory?id=' . (int) $p['id']) ?>"
                       data-search="<?= esc($searchStr) ?>"
                       class="patient-card-item bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 border border-[#E7E2DA] shadow-sm flex items-center justify-between gap-4 card-hover">
                        <div class="flex items-center min-w-0">
                            <div class="w-12 h-12 <?= ($p['gender'] ?? '') === 'female' ? 'bg-pink-50 text-pink-700' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-[16px] flex items-center justify-center mr-3.5 font-extrabold text-sm flex-shrink-0">
                                <?= esc($pInitials) ?>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="font-bold text-[#111111] text-sm sm:text-base truncate"><?= esc($pName) ?></h2>
                                    <span class="font-mono-data text-[11px] font-semibold text-[#5C5B57] bg-[#F5F1EC] px-2 py-0.5 rounded-full border border-[#E7E2DA]">ID #<?= (int) $p['id'] ?></span>
                                </div>
                                <p class="text-xs sm:text-sm text-[#4A4A48] mt-1"><?= esc($genderLabel) ?> &bull; <?= esc($ageStr) ?></p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-[#003E7E] flex-shrink-0">Riwayat &rarr;</span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('doctor-patient-search');
    const cards = document.querySelectorAll('.patient-card-item');
    const emptyState = document.getElementById('patient-empty-search');
    if (searchInput && cards.length > 0) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            let visible = 0;
            cards.forEach(card => {
                const hay = card.getAttribute('data-search') || '';
                const show = !q || hay.includes(q);
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
