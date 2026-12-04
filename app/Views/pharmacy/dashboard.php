<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$countRedeemed  = count(array_filter($prescriptions, static fn($p) => ($p['status'] ?? '') === 'redeemed'));
$countPreparing = count(array_filter($prescriptions, static fn($p) => ($p['status'] ?? '') === 'preparing'));
$countReady     = count(array_filter($prescriptions, static fn($p) => ($p['status'] ?? '') === 'ready'));
$countCompleted = count(array_filter($prescriptions, static fn($p) => ($p['status'] ?? '') === 'completed'));
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <!-- Header -->
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 border-b border-[#D3CEC6] sticky top-0 z-10">
        <div class="min-w-0">
            <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Dashboard Farmasi</h1>
            <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Kelola antrean penyiapan &amp; pengambilan obat pasien</p>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="flex items-center gap-2.5 md:border-r md:border-[#E7E2DA] md:pr-4">
                <div class="text-right hidden md:block">
                    <p class="text-sm font-bold text-[#111111]"><?= esc(session()->get('name')) ?></p>
                    <p class="text-xs text-[#5C5B57]">Apoteker</p>
                </div>
                <div class="w-10 h-10 bg-emerald-50 border border-emerald-200 rounded-full flex items-center justify-center text-emerald-800 font-extrabold text-sm">
                    <?= esc(mb_strtoupper(mb_substr(session()->get('name') ?? 'A', 0, 1))) ?>
                </div>
            </div>
            <a href="<?= base_url('logout') ?>" class="hidden md:inline-flex items-center min-h-[40px] text-[#B91C1C] hover:bg-red-100 font-bold text-xs bg-red-50 border border-red-200/80 px-4 py-2 rounded-[12px] transition-colors">
                Keluar Akun
            </a>
        </div>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-6">

            <!-- 4-column balanced KPI Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 shadow-sm border border-[#E7E2DA]">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Perlu Disiapkan</p>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#003E7E]"><?= $countRedeemed ?></p>
                </div>
                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 shadow-sm border border-[#E7E2DA]">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Sedang Disiapkan</p>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-amber-800"><?= $countPreparing ?></p>
                </div>
                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 shadow-sm border border-[#E7E2DA]">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Siap Diambil</p>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-emerald-800"><?= $countReady ?></p>
                </div>
                <div class="bg-[#FFFFFF] rounded-[20px] p-4 sm:p-5 shadow-sm border border-[#E7E2DA]">
                    <p class="text-[#5C5B57] text-xs sm:text-sm font-semibold mb-1.5">Selesai Diserahkan</p>
                    <p class="font-mono-data text-2xl sm:text-3xl font-extrabold text-[#111111]"><?= $countCompleted ?></p>
                </div>
            </div>

            <!-- Prescription Queue -->
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex items-center justify-between">
                    <h2 class="text-base sm:text-lg font-extrabold text-[#111111]">Antrean Resep Obat (<?= count($prescriptions) ?>)</h2>
                </div>

                <?php if (empty($prescriptions)): ?>
                    <div class="text-center py-12 px-4">
                        <p class="text-[#111111] font-bold text-sm">Belum ada antrean resep yang ditebus pasien.</p>
                        <p class="text-[#5C5B57] text-xs mt-1">Resep akan otomatis masuk ke daftar ini setelah pasien menekan tombol "Tebus Obat" dan melunasi pembayaran.</p>
                    </div>
                <?php else: ?>
                    <!-- Desktop Table -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[820px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
                                    <th class="py-3.5 px-6 font-bold">Pasien &amp; Tanggal</th>
                                    <th class="py-3.5 px-6 font-bold">Dokter</th>
                                    <th class="py-3.5 px-6 font-bold w-1/3">Daftar Obat</th>
                                    <th class="py-3.5 px-6 font-bold text-center">Status</th>
                                    <th class="py-3.5 px-6 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($prescriptions as $p):
                                    $meta = prescription_status_meta($p['status'] ?? '', true);
                                ?>
                                    <tr class="hover:bg-[#F9F8F6] transition-colors">
                                        <td class="py-4 px-6 align-top">
                                            <p class="text-sm font-bold text-[#111111]"><?= esc($p['patient_name']) ?></p>
                                            <p class="font-mono-data text-xs text-[#5C5B57] mt-1"><?= format_tanggal_id($p['appointment_date']) ?></p>
                                        </td>
                                        <td class="py-4 px-6 align-top text-sm font-medium text-[#111111]">
                                            <?= esc($p['doctor_name']) ?>
                                        </td>
                                        <td class="py-4 px-6 align-top">
                                            <ul class="list-disc pl-4 space-y-1">
                                                <?php foreach ($p['items'] as $item): ?>
                                                    <li class="text-sm text-[#111111]">
                                                        <span class="font-semibold"><?= esc($item['medicine_name']) ?></span>
                                                        <span class="font-mono-data text-[#4A4A48] text-xs">&times;<?= (int) $item['quantity'] ?> (<?= esc($item['dosage']) ?>)</span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                            <?php if (!empty($p['notes'])): ?>
                                                <p class="text-xs text-amber-900 mt-2 bg-amber-50 border border-amber-200 p-2 rounded-[10px]">
                                                    <strong>Catatan Dokter:</strong> <?= esc($p['notes']) ?>
                                                </p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-6 align-top text-center">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $meta['class'] ?>">
                                                <?= esc($meta['label']) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 align-top text-right">
                                            <?php if ($p['status'] !== 'completed'): ?>
                                                <form action="<?= base_url('pharmacy/update_status') ?>" method="POST" class="inline-block form-status">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                                    <?php if ($p['status'] === 'redeemed'): ?>
                                                        <input type="hidden" name="status" value="preparing">
                                                        <button type="button" class="btn-update-status min-h-[38px] bg-[#003E7E] text-white hover:bg-[#002855] px-4 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                            Mulai Siapkan
                                                        </button>
                                                    <?php elseif ($p['status'] === 'preparing'): ?>
                                                        <input type="hidden" name="status" value="ready">
                                                        <button type="button" class="btn-update-status min-h-[38px] bg-amber-50 text-amber-900 border border-amber-300 hover:bg-amber-600 hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                            Tandai Siap
                                                        </button>
                                                    <?php elseif ($p['status'] === 'ready'): ?>
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="button" class="btn-update-status min-h-[38px] bg-emerald-50 text-emerald-800 border border-emerald-300 hover:bg-emerald-700 hover:text-white px-4 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                            Selesaikan
                                                        </button>
                                                    <?php endif; ?>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-xs font-semibold text-[#5C5B57]">Diserahkan</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Cards -->
                    <div class="block md:hidden divide-y divide-[#E7E2DA]">
                        <?php foreach ($prescriptions as $p):
                            $meta = prescription_status_meta($p['status'] ?? '', true);
                        ?>
                            <div class="p-4 space-y-3">
                                <div class="flex justify-between items-start gap-2">
                                    <div>
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($p['patient_name']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= format_tanggal_id($p['appointment_date']) ?> &bull; <?= esc($p['doctor_name']) ?></p>
                                    </div>
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold flex-shrink-0 <?= $meta['class'] ?>">
                                        <?= esc($meta['label']) ?>
                                    </span>
                                </div>

                                <div class="bg-[#F9F8F6] rounded-[14px] p-3.5 border border-[#E7E2DA]">
                                    <ul class="list-disc pl-4 space-y-1">
                                        <?php foreach ($p['items'] as $item): ?>
                                            <li class="text-xs text-[#111111]">
                                                <span class="font-bold"><?= esc($item['medicine_name']) ?></span>
                                                <span class="font-mono-data text-[#4A4A48]">&times;<?= (int) $item['quantity'] ?> (<?= esc($item['dosage']) ?>)</span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php if (!empty($p['notes'])): ?>
                                        <p class="text-xs text-amber-900 mt-2.5 bg-amber-50 border border-amber-200 p-2 rounded-[10px] leading-relaxed">
                                            <strong>Catatan:</strong> <?= esc($p['notes']) ?>
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <?php if ($p['status'] !== 'completed'): ?>
                                    <form action="<?= base_url('pharmacy/update_status') ?>" method="POST" class="form-status block w-full">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="prescription_id" value="<?= (int) $p['id'] ?>">
                                        <?php if ($p['status'] === 'redeemed'): ?>
                                            <input type="hidden" name="status" value="preparing">
                                            <button type="button" class="btn-update-status w-full min-h-[44px] bg-[#003E7E] text-white hover:bg-[#002855] px-4 py-2.5 rounded-[12px] text-xs font-bold transition-colors">
                                                Mulai Siapkan
                                            </button>
                                        <?php elseif ($p['status'] === 'preparing'): ?>
                                            <input type="hidden" name="status" value="ready">
                                            <button type="button" class="btn-update-status w-full min-h-[44px] bg-amber-50 text-amber-900 border border-amber-300 px-4 py-2.5 rounded-[12px] text-xs font-bold transition-colors">
                                                Tandai Siap Diambil
                                            </button>
                                        <?php elseif ($p['status'] === 'ready'): ?>
                                            <input type="hidden" name="status" value="completed">
                                            <button type="button" class="btn-update-status w-full min-h-[44px] bg-emerald-50 text-emerald-800 border border-emerald-300 px-4 py-2.5 rounded-[12px] text-xs font-bold transition-colors">
                                                Selesaikan Penyerahan
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-update-status').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            const nextStatus = form.querySelector('input[name="status"]').value;
            let actionText = 'Perbarui status resep ini?';
            if (nextStatus === 'preparing') actionText = 'Mulai menyiapkan obat untuk pesanan resep ini?';
            else if (nextStatus === 'ready') actionText = 'Tandai obat sudah siap diambil pasien di apotek klinik?';
            else if (nextStatus === 'completed') actionText = 'Konfirmasi bahwa obat telah diserahkan kepada pasien?';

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
