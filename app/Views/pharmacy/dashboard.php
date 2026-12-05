<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$grouped = [
    'redeemed'  => [],
    'preparing' => [],
    'ready'     => [],
    'completed' => [],
];
foreach (($prescriptions ?? []) as $p) {
    $st = strtolower((string) ($p['status'] ?? 'redeemed'));
    if (isset($grouped[$st])) {
        $grouped[$st][] = $p;
    }
}
$countRedeemed  = count($grouped['redeemed']);
$countPreparing = count($grouped['preparing']);
$countReady     = count($grouped['ready']);
$countCompleted = count($grouped['completed']);

$pharmaStatusMap = [
    'redeemed'  => ['label' => 'Perlu Disiapkan', 'class' => 'bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE]', 'dot' => 'bg-[#003E7E]'],
    'preparing' => ['label' => 'Sedang Disiapkan', 'class' => 'bg-amber-50 text-amber-800 border border-amber-200', 'dot' => 'bg-amber-600'],
    'ready'     => ['label' => 'Siap Diambil', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
    'completed' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-800 border border-emerald-200', 'dot' => 'bg-emerald-600'],
];
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="min-w-0">
            <h1 class="text-lg sm:text-[22px] font-extrabold text-[#111111] truncate">Antrean Resep Farmasi</h1>
            <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Kelola penyiapan dan penyerahan obat pasien secara berurutan</p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="flex items-center gap-2.5 md:border-r md:border-[#E7E2DA] md:pr-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-[#111111]"><?= esc(session()->get('name')) ?></p>
                    <p class="text-xs text-[#5C5B57]">Apoteker</p>
                </div>
                <div class="w-10 h-10 bg-emerald-50 border border-emerald-200 rounded-full flex items-center justify-center text-emerald-800 font-extrabold text-sm" aria-hidden="true">
                    <?= esc(mb_strtoupper(mb_substr(session()->get('name') ?? 'A', 0, 1))) ?>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="hidden md:inline-flex items-center min-h-[44px] text-[#B91C1C] hover:bg-red-100 font-bold text-xs bg-red-50 border border-red-200 px-4 py-2 rounded-[12px] transition-colors">
                Keluar Akun
            </a>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="bg-red-50 text-[#B91C1C] p-4 rounded-[16px] text-sm font-medium border border-red-200">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <!-- Interactive KPI Filter Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4" role="group" aria-label="Ringkasan dan filter status resep">
                <button type="button" data-filter="redeemed" aria-pressed="false"
                    class="pharma-kpi-btn text-left bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover border-2 border-transparent">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Perlu Disiapkan</p>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#003E7E] leading-tight"><?= $countRedeemed ?></p>
                </button>
                <button type="button" data-filter="preparing" aria-pressed="false"
                    class="pharma-kpi-btn text-left bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover border-2 border-transparent">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Sedang Disiapkan</p>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-amber-800 leading-tight"><?= $countPreparing ?></p>
                </button>
                <button type="button" data-filter="ready" aria-pressed="false"
                    class="pharma-kpi-btn text-left bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover border-2 border-transparent">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Siap Diambil</p>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-emerald-800 leading-tight"><?= $countReady ?></p>
                </button>
                <button type="button" data-filter="completed" aria-pressed="false"
                    class="pharma-kpi-btn text-left bg-[#FFFFFF] rounded-[24px] p-5 orion-card card-hover border-2 border-transparent">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Selesai</p>
                    <p class="font-mono-data text-[28px] sm:text-[32px] font-extrabold text-[#111111] leading-tight"><?= $countCompleted ?></p>
                </button>
            </div>

            <!-- Search & Status Filter Bar -->
            <div class="bg-[#FFFFFF] rounded-[24px] p-4 sm:p-5 orion-card flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap gap-2" role="group" aria-label="Tab status antrean">
                    <button type="button" data-filter="all" aria-pressed="true"
                        class="pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white transition-colors">
                        Semua (<?= count($prescriptions) ?>)
                    </button>
                    <button type="button" data-filter="redeemed" aria-pressed="false"
                        class="pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] hover:bg-[#EBE7E1] transition-colors">
                        Perlu Disiapkan (<?= $countRedeemed ?>)
                    </button>
                    <button type="button" data-filter="preparing" aria-pressed="false"
                        class="pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] hover:bg-[#EBE7E1] transition-colors">
                        Sedang Disiapkan (<?= $countPreparing ?>)
                    </button>
                    <button type="button" data-filter="ready" aria-pressed="false"
                        class="pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] hover:bg-[#EBE7E1] transition-colors">
                        Siap Diambil (<?= $countReady ?>)
                    </button>
                    <button type="button" data-filter="completed" aria-pressed="false"
                        class="pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] hover:bg-[#EBE7E1] transition-colors">
                        Selesai (<?= $countCompleted ?>)
                    </button>
                </div>

                <div class="relative w-full md:w-72">
                    <label for="pharma-search" class="sr-only">Cari nomor resep, nama pasien, dokter, atau obat</label>
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-[#5C5B57]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search" id="pharma-search" placeholder="Cari RX, pasien, dokter, obat..."
                        class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                </div>
            </div>

            <?php if (empty($prescriptions)): ?>
                <div class="bg-[#FFFFFF] rounded-[24px] text-center py-12 px-4 border border-dashed border-[#D3CEC6]">
                    <p class="text-[#111111] font-bold text-sm">Belum ada antrean resep yang masuk ke farmasi.</p>
                    <p class="text-[#5C5B57] text-xs mt-1">Resep masuk otomatis setelah pasien menebus obat dan pembayaran diverifikasi Lunas oleh admin.</p>
                    <button type="button" onclick="window.location.reload()" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#EDF4FC] text-[#003E7E] text-xs font-bold hover:bg-[#dbeafe]">
                        Muat Ulang Antrean
                    </button>
                </div>
            <?php else: ?>
                <div id="pharma-groups" class="space-y-6">
                    <?php foreach (['redeemed', 'preparing', 'ready', 'completed'] as $groupKey):
                        $groupItems = $grouped[$groupKey];
                        if (empty($groupItems)) continue;
                        $gMeta = $pharmaStatusMap[$groupKey];
                    ?>
                        <section class="pharma-group bg-[#FFFFFF] rounded-[24px] orion-card overflow-hidden" data-group-status="<?= esc($groupKey) ?>">
                            <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full <?= $gMeta['dot'] ?>" aria-hidden="true"></span>
                                    <h2 class="text-base font-bold text-[#111111]"><?= esc($gMeta['label']) ?></h2>
                                </div>
                                <span class="font-mono-data text-xs font-bold px-2.5 py-1 rounded-full <?= $gMeta['class'] ?>">
                                    <?= count($groupItems) ?> resep
                                </span>
                            </div>

                            <!-- Desktop Table -->
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full text-left border-collapse min-w-[820px]">
                                    <thead>
                                        <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                            <th class="py-3.5 px-5 font-bold">No. Antrean &amp; Masuk</th>
                                            <th class="py-3.5 px-5 font-bold">Pasien &amp; Dokter</th>
                                            <th class="py-3.5 px-5 font-bold w-2/5">Daftar Obat</th>
                                            <th class="py-3.5 px-5 font-bold text-center">Status</th>
                                            <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E7E2DA]">
                                        <?php foreach ($groupItems as $p):
                                            $rxCode = 'RX-' . str_pad((string) $p['id'], 4, '0', STR_PAD_LEFT);
                                            $entryTime = $p['updated_at'] ?? $p['created_at'] ?? null;
                                            $medNames = implode(' ', array_map(static fn($i) => $i['medicine_name'] ?? '', $p['items'] ?? []));
                                            $searchText = strtolower($rxCode . ' ' . ($p['patient_name'] ?? '') . ' ' . ($p['doctor_name'] ?? '') . ' ' . $medNames);
                                        ?>
                                            <tr class="pharma-item hover:bg-[#F9F8F6] transition-colors" data-status="<?= esc($groupKey) ?>" data-search="<?= esc($searchText) ?>">
                                                <td class="py-4 px-5 align-top">
                                                    <p class="font-mono-data text-sm font-extrabold text-[#003E7E]"><?= esc($rxCode) ?></p>
                                                    <p class="font-mono-data text-xs text-[#5C5B57] mt-1"><?= format_datetime_wib($entryTime) ?></p>
                                                </td>
                                                <td class="py-4 px-5 align-top">
                                                    <p class="text-sm font-bold text-[#111111]"><?= esc($p['patient_name']) ?></p>
                                                    <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($p['doctor_name']) ?></p>
                                                </td>
                                                <td class="py-4 px-5 align-top">
                                                    <ul class="list-disc pl-4 space-y-1">
                                                        <?php foreach ($p['items'] as $item): ?>
                                                            <li class="text-sm text-[#111111]">
                                                                <span class="font-semibold"><?= esc($item['medicine_name']) ?></span>
                                                                <span class="font-mono-data text-[#4A4A48] text-xs">&times;<?= (int) $item['quantity'] ?> (<?= esc($item['dosage']) ?>)</span>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                    <?php if (!empty($p['notes'])): ?>
                                                        <p class="text-xs text-amber-900 mt-2 bg-amber-50 border border-amber-200 p-2.5 rounded-[12px]">
                                                            <strong>Catatan Dokter:</strong> <?= esc($p['notes']) ?>
                                                        </p>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="py-4 px-5 align-top text-center">
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold whitespace-nowrap <?= $gMeta['class'] ?>">
                                                        <span class="w-1.5 h-1.5 rounded-full <?= $gMeta['dot'] ?>" aria-hidden="true"></span>
                                                        <?= esc($gMeta['label']) ?>
                                                    </span>
                                                </td>
                                                <td class="py-4 px-5 align-top text-right">
                                                    <?php if ($groupKey !== 'completed'): ?>
                                                        <form action="<?= base_url('pharmacy/update_status') ?>" method="POST" class="inline-block form-status">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                                            <?php if ($groupKey === 'redeemed'): ?>
                                                                <input type="hidden" name="status" value="preparing">
                                                                <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                                    class="btn-update-status min-h-[40px] bg-[#003E7E] text-white hover:bg-[#002855] px-4 py-2 rounded-[12px] text-xs font-bold transition-colors whitespace-nowrap">
                                                                    Mulai Siapkan
                                                                </button>
                                                            <?php elseif ($groupKey === 'preparing'): ?>
                                                                <input type="hidden" name="status" value="ready">
                                                                <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                                    class="btn-update-status min-h-[40px] bg-amber-50 text-amber-900 border border-amber-300 hover:bg-amber-800 hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors whitespace-nowrap">
                                                                    Tandai Siap Diambil
                                                                </button>
                                                            <?php elseif ($groupKey === 'ready'): ?>
                                                                <input type="hidden" name="status" value="completed">
                                                                <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                                    class="btn-update-status min-h-[40px] bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-800 hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors whitespace-nowrap">
                                                                    Selesaikan Penyerahan
                                                                </button>
                                                            <?php endif; ?>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="text-xs font-semibold text-[#5C5B57]">Sudah Diserahkan</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Mobile Cards -->
                            <div class="block md:hidden divide-y divide-[#E7E2DA]">
                                <?php foreach ($groupItems as $p):
                                    $rxCode = 'RX-' . str_pad((string) $p['id'], 4, '0', STR_PAD_LEFT);
                                    $entryTime = $p['updated_at'] ?? $p['created_at'] ?? null;
                                    $medNames = implode(' ', array_map(static fn($i) => $i['medicine_name'] ?? '', $p['items'] ?? []));
                                    $searchText = strtolower($rxCode . ' ' . ($p['patient_name'] ?? '') . ' ' . ($p['doctor_name'] ?? '') . ' ' . $medNames);
                                ?>
                                    <div class="pharma-item p-4 space-y-3" data-status="<?= esc($groupKey) ?>" data-search="<?= esc($searchText) ?>">
                                        <div class="flex justify-between items-start gap-2">
                                            <div class="min-w-0">
                                                <p class="font-mono-data text-xs font-extrabold text-[#003E7E]"><?= esc($rxCode) ?></p>
                                                <p class="text-sm font-bold text-[#111111] mt-0.5 truncate"><?= esc($p['patient_name']) ?></p>
                                                <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($p['doctor_name']) ?> &bull; <span class="font-mono-data"><?= format_datetime_wib($entryTime) ?></span></p>
                                            </div>
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold flex-shrink-0 <?= $gMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $gMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc($gMeta['label']) ?>
                                            </span>
                                        </div>

                                        <div class="bg-[#F9F8F6] rounded-[16px] p-3.5 border border-[#E7E2DA]">
                                            <ul class="list-disc pl-4 space-y-1">
                                                <?php foreach ($p['items'] as $item): ?>
                                                    <li class="text-xs text-[#111111]">
                                                        <span class="font-bold"><?= esc($item['medicine_name']) ?></span>
                                                        <span class="font-mono-data text-[#4A4A48]">&times;<?= (int) $item['quantity'] ?> (<?= esc($item['dosage']) ?>)</span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <?php if (!empty($p['notes'])): ?>
                                                <p class="text-xs text-amber-900 mt-2.5 bg-amber-50 border border-amber-200 p-2.5 rounded-[12px] leading-relaxed">
                                                    <strong>Catatan:</strong> <?= esc($p['notes']) ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>

                                        <?php if ($groupKey !== 'completed'): ?>
                                            <form action="<?= base_url('pharmacy/update_status') ?>" method="POST" class="form-status block w-full">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                                <?php if ($groupKey === 'redeemed'): ?>
                                                    <input type="hidden" name="status" value="preparing">
                                                    <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                        class="btn-update-status w-full min-h-[44px] bg-[#003E7E] text-white hover:bg-[#002855] px-4 py-2.5 rounded-[16px] text-sm font-bold transition-colors">
                                                        Mulai Siapkan
                                                    </button>
                                                <?php elseif ($groupKey === 'preparing'): ?>
                                                    <input type="hidden" name="status" value="ready">
                                                    <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                        class="btn-update-status w-full min-h-[44px] bg-amber-50 text-amber-900 border border-amber-300 hover:bg-amber-800 hover:text-white px-4 py-2.5 rounded-[16px] text-sm font-bold transition-colors">
                                                        Tandai Siap Diambil
                                                    </button>
                                                <?php elseif ($groupKey === 'ready'): ?>
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="button" data-patient="<?= esc($p['patient_name']) ?>" data-rx="<?= esc($rxCode) ?>"
                                                        class="btn-update-status w-full min-h-[44px] bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-800 hover:text-white px-4 py-2.5 rounded-[16px] text-sm font-bold transition-colors">
                                                        Selesaikan Penyerahan
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>

                <div id="pharma-empty-filter" class="hidden bg-[#FFFFFF] rounded-[24px] p-10 text-center border border-dashed border-[#D3CEC6]">
                    <p class="text-[#111111] font-bold text-sm">Tidak ada antrean resep yang cocok dengan filter atau pencarian.</p>
                    <button type="button" onclick="resetPharmaFilters()" class="mt-4 inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] text-xs font-bold hover:bg-[#dbeafe]">
                        Atur Ulang Filter
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
var activePharmaStatus = 'all';

function applyPharmaFilters() {
    var query = (document.getElementById('pharma-search')?.value || '').trim().toLowerCase();
    var anyGroupVisible = false;

    document.querySelectorAll('.pharma-group').forEach(function(group) {
        var gStatus = group.getAttribute('data-group-status');
        var statusOk = (activePharmaStatus === 'all' || activePharmaStatus === gStatus);
        var visibleItems = 0;

        group.querySelectorAll('.pharma-item').forEach(function(item) {
            var hay = item.getAttribute('data-search') || '';
            var match = statusOk && (!query || hay.includes(query));
            item.classList.toggle('hidden', !match);
            if (match) visibleItems++;
        });

        var showGroup = statusOk && visibleItems > 0;
        group.classList.toggle('hidden', !showGroup);
        if (showGroup) anyGroupVisible = true;
    });

    var emptyEl = document.getElementById('pharma-empty-filter');
    if (emptyEl) emptyEl.classList.toggle('hidden', anyGroupVisible);
}

function setPharmaStatus(status) {
    activePharmaStatus = status;
    document.querySelectorAll('.pharma-tab').forEach(function(tab) {
        var active = tab.getAttribute('data-filter') === status;
        tab.setAttribute('aria-pressed', active ? 'true' : 'false');
        tab.className = active
            ? 'pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white transition-colors'
            : 'pharma-tab min-h-[44px] px-4 py-2 rounded-full text-xs font-semibold bg-[#F5F1EC] text-[#4A4A48] border border-[#E7E2DA] hover:bg-[#EBE7E1] transition-colors';
    });
    document.querySelectorAll('.pharma-kpi-btn').forEach(function(card) {
        var active = card.getAttribute('data-filter') === status;
        card.setAttribute('aria-pressed', active ? 'true' : 'false');
        card.classList.toggle('border-[#003E7E]', active);
        card.classList.toggle('border-transparent', !active);
    });
    applyPharmaFilters();
}

function resetPharmaFilters() {
    var search = document.getElementById('pharma-search');
    if (search) search.value = '';
    setPharmaStatus('all');
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.pharma-tab').forEach(function(tab) {
        tab.addEventListener('click', function() {
            setPharmaStatus(this.getAttribute('data-filter'));
        });
    });

    document.querySelectorAll('.pharma-kpi-btn').forEach(function(card) {
        card.addEventListener('click', function() {
            var target = this.getAttribute('data-filter');
            setPharmaStatus(activePharmaStatus === target ? 'all' : target);
        });
    });

    var search = document.getElementById('pharma-search');
    if (search) search.addEventListener('input', applyPharmaFilters);

    document.querySelectorAll('.btn-update-status').forEach(function(button) {
        button.addEventListener('click', function() {
            var form = this.closest('form');
            var nextStatus = form.querySelector('input[name="status"]').value;
            var patientName = this.getAttribute('data-patient') || 'pasien ini';
            var rxCode = this.getAttribute('data-rx') || '';
            var actionText = 'Perbarui status resep ' + rxCode + ' atas nama ' + patientName + '?';
            if (nextStatus === 'preparing') actionText = 'Mulai menyiapkan obat untuk resep ' + rxCode + ' atas nama ' + patientName + '?';
            else if (nextStatus === 'ready') actionText = 'Tandai obat pada resep ' + rxCode + ' atas nama ' + patientName + ' sudah siap diambil di apotek klinik?';
            else if (nextStatus === 'completed') actionText = 'Konfirmasi bahwa obat pada resep ' + rxCode + ' telah diserahkan kepada ' + patientName + '?';

            orionConfirm({
                title: 'Perbarui Status Resep',
                text: actionText,
                confirmText: 'Ya, Lanjutkan',
                cancelText: 'Batal',
                danger: false
            }, function() {
                form.submit();
            });
        });
    });
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
