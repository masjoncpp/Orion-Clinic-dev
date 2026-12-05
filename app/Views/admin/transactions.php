<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$flashError = session()->getFlashdata('error');

$statusCounts = [
    'all' => count($transactions),
    'waiting_verification' => 0,
    'pending' => 0,
    'paid' => 0,
    'failed' => 0,
];
foreach ($transactions as $tItem) {
    $st = (string) ($tItem['status'] ?? 'pending');
    if (isset($statusCounts[$st])) {
        $statusCounts[$st]++;
    }
}
?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 border-b border-[#D3CEC6] sticky top-0 z-10 no-print">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Laporan Keuangan</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Verifikasi dan riwayat seluruh transaksi pembayaran</p>
            </div>
        </div>
        <button type="button" onclick="window.print()"
            class="min-h-[44px] inline-flex items-center gap-1.5 px-4 py-2 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white rounded-[12px] text-xs font-bold transition-colors flex-shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak Laporan</span>
        </button>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto space-y-5">
            <div class="hidden print-only border-b-2 border-[#003E7E] pb-4 mb-4">
                <h2 class="text-lg font-extrabold text-[#003E7E]">Orion Clinic - Laporan Keuangan</h2>
                <p class="text-xs text-[#5C5B57]">Dicetak pada <?= format_datetime_wib(date('Y-m-d H:i:s')) ?> | Total transaksi: <?= count($transactions) ?></p>
            </div>

            <?php if (!empty($flashError)): ?>
                <div role="alert" class="no-print bg-red-50 border border-red-200 text-[#B91C1C] rounded-[16px] px-4 py-3 text-sm font-semibold">
                    <?= esc($flashError) ?>
                </div>
            <?php endif; ?>

            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] space-y-3 no-print">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h2 class="font-extrabold text-[#111111] text-base">Daftar Transaksi (<?= count($transactions) ?>)</h2>
                        <div class="relative w-full sm:w-72">
                            <label for="admin-tx-search" class="sr-only">Cari pasien, dokter, atau tipe transaksi</label>
                            <input id="admin-tx-search" type="search" placeholder="Cari pasien, dokter, tipe..."
                                class="w-full min-h-[44px] pl-10 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57]">
                            <svg class="w-4 h-4 text-[#5C5B57] absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter status transaksi">
                        <button type="button" data-tx-filter="all" aria-pressed="true"
                            class="tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors">
                            Semua (<?= $statusCounts['all'] ?>)
                        </button>
                        <button type="button" data-tx-filter="waiting_verification" aria-pressed="false"
                            class="tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Menunggu Verifikasi (<?= $statusCounts['waiting_verification'] ?>)
                        </button>
                        <button type="button" data-tx-filter="pending" aria-pressed="false"
                            class="tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Menunggu (<?= $statusCounts['pending'] ?>)
                        </button>
                        <button type="button" data-tx-filter="paid" aria-pressed="false"
                            class="tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Lunas (<?= $statusCounts['paid'] ?>)
                        </button>
                        <button type="button" data-tx-filter="failed" aria-pressed="false"
                            class="tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors">
                            Gagal (<?= $statusCounts['failed'] ?>)
                        </button>
                    </div>
                </div>

                <?php if (empty($transactions)): ?>
                    <div class="py-12 px-5 text-center space-y-2">
                        <p class="text-sm font-bold text-[#111111]">Belum ada data transaksi</p>
                        <p class="text-xs text-[#5C5B57]">Transaksi konsultasi maupun pembayaran resep pasien akan tampil di sini.</p>
                    </div>
                <?php else: ?>
                    <div class="block md:hidden divide-y divide-[#E7E2DA] no-print">
                        <?php foreach ($transactions as $tx):
                            $rawStatus = (string) ($tx['status'] ?? 'pending');
                            $statusMeta = payment_status_meta($rawStatus);
                            $isCons = ($tx['type'] ?? 'consultation') === 'consultation';
                            $totalTx = (float) ($tx['amount'] ?? 0);
                            $typeLabel = tx_type_label($tx['type'] ?? '');
                            $canVerify = in_array($rawStatus, ['waiting_verification', 'pending'], true);
                            $vNote = trim((string) ($tx['verification_note'] ?? ''));
                        ?>
                            <article class="admin-tx-item p-4 space-y-3" data-tx-status="<?= esc($rawStatus) ?>">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-[#111111]"><?= esc($tx['patient_name']) ?></p>
                                        <p class="text-xs text-[#5C5B57] mt-0.5"><?= esc($tx['doctor_name']) ?></p>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap flex-shrink-0 <?= $statusMeta['class'] ?>">
                                        <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                                        <?= esc($statusMeta['label']) ?>
                                    </span>
                                </div>
                                <div class="bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-3 text-xs space-y-1.5">
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#5C5B57]">Tipe Transaksi</span>
                                        <span class="font-semibold text-[#111111]"><?= esc($typeLabel) ?></span>
                                    </div>
                                    <div class="flex justify-between gap-2">
                                        <span class="text-[#5C5B57]">Waktu (WIB)</span>
                                        <span class="font-mono-data text-[#4A4A48]"><?= format_datetime_wib($tx['created_at'] ?? null) ?></span>
                                    </div>
                                    <div class="flex justify-between items-baseline gap-2 pt-1.5 border-t border-[#E7E2DA]">
                                        <span class="text-[#5C5B57]">Total Bayar</span>
                                        <div class="text-right">
                                            <p class="font-mono-data font-extrabold text-sm text-[#003E7E]"><?= format_rupiah($totalTx) ?></p>
                                            <?php if ($isCons): ?>
                                                <p class="text-[11px] text-[#5C5B57]">Termasuk admin <?= format_rupiah(ORION_ADMIN_FEE) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if ($vNote !== '' && in_array($rawStatus, ['paid', 'failed'], true)): ?>
                                        <div class="pt-2 border-t border-[#E7E2DA]">
                                            <p class="font-bold <?= $rawStatus === 'failed' ? 'text-[#B91C1C]' : 'text-emerald-800' ?>">
                                                <?= $rawStatus === 'failed' ? 'Alasan penolakan' : 'Catatan verifikasi' ?>
                                            </p>
                                            <p class="text-[#111111] mt-0.5 leading-relaxed break-words"><?= esc($vNote) ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($tx['bukti_transfer'])): ?>
                                    <a href="<?= base_url('uploads/payments/' . $tx['bukti_transfer']) ?>" target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center w-full min-h-[44px] px-4 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                                        Lihat Bukti Transfer
                                    </a>
                                <?php endif; ?>
                                <?php if ($canVerify): ?>
                                    <div class="grid grid-cols-2 gap-2">
                                        <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="tx-verify-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                            <input type="hidden" name="status" value="paid">
                                            <input type="hidden" name="reason" value="">
                                            <button type="button"
                                                data-tx-id="<?= (int) $tx['id'] ?>"
                                                data-approve="1"
                                                data-patient="<?= esc($tx['patient_name']) ?>"
                                                data-type="<?= esc($typeLabel) ?>"
                                                data-amount="<?= esc(format_rupiah($totalTx)) ?>"
                                                class="btn-verify-tx w-full min-h-[44px] bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-700 hover:text-white px-3 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="tx-verify-form">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                            <input type="hidden" name="status" value="failed">
                                            <input type="hidden" name="reason" value="">
                                            <button type="button"
                                                data-tx-id="<?= (int) $tx['id'] ?>"
                                                data-approve="0"
                                                data-patient="<?= esc($tx['patient_name']) ?>"
                                                data-type="<?= esc($typeLabel) ?>"
                                                data-amount="<?= esc(format_rupiah($totalTx)) ?>"
                                                class="btn-verify-tx w-full min-h-[44px] bg-red-50 text-[#B91C1C] border border-red-200 hover:bg-[#DC2626] hover:text-white px-3 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="hidden md:block print:block overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[840px]">
                            <thead>
                                <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-xs text-[#5C5B57]">
                                    <th class="py-3.5 px-5 font-bold">Waktu (WIB)</th>
                                    <th class="py-3.5 px-5 font-bold">Pasien</th>
                                    <th class="py-3.5 px-5 font-bold">Dokter Terkait</th>
                                    <th class="py-3.5 px-5 font-bold">Tipe Transaksi</th>
                                    <th class="py-3.5 px-5 font-bold">Total Bayar</th>
                                    <th class="py-3.5 px-5 font-bold text-center">Status</th>
                                    <th class="py-3.5 px-5 font-bold text-right no-print">Verifikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E7E2DA]">
                                <?php foreach ($transactions as $tx):
                                    $rawStatus = (string) ($tx['status'] ?? 'pending');
                                    $statusMeta = payment_status_meta($rawStatus);
                                    $isCons = ($tx['type'] ?? 'consultation') === 'consultation';
                                    $totalTx = (float) ($tx['amount'] ?? 0);
                                    $typeLabel = tx_type_label($tx['type'] ?? '');
                                    $canVerify = in_array($rawStatus, ['waiting_verification', 'pending'], true);
                                    $vNote = trim((string) ($tx['verification_note'] ?? ''));
                                ?>
                                    <tr class="admin-tx-item hover:bg-[#F9F8F6] transition-colors" data-tx-status="<?= esc($rawStatus) ?>">
                                        <td class="py-4 px-5 align-middle font-mono-data text-xs text-[#5C5B57] whitespace-nowrap">
                                            <?= format_datetime_wib($tx['created_at'] ?? null) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle font-bold text-sm text-[#111111]">
                                            <?= esc($tx['patient_name']) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-sm text-[#4A4A48]">
                                            <?= esc($tx['doctor_name']) ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-sm text-[#111111]">
                                            <span class="font-semibold"><?= esc($typeLabel) ?></span>
                                            <?php if (!empty($tx['bukti_transfer'])): ?>
                                                <a href="<?= base_url('uploads/payments/' . $tx['bukti_transfer']) ?>" target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex items-center min-h-[36px] text-xs text-[#003E7E] font-bold underline mt-0.5 no-print">
                                                    Lihat Bukti Transfer
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($vNote !== '' && in_array($rawStatus, ['paid', 'failed'], true)): ?>
                                                <p class="mt-1.5 text-xs leading-relaxed break-words max-w-xs <?= $rawStatus === 'failed' ? 'text-[#B91C1C]' : 'text-emerald-800' ?>">
                                                    <strong><?= $rawStatus === 'failed' ? 'Alasan penolakan:' : 'Catatan verifikasi:' ?></strong>
                                                    <span class="text-[#111111]"><?= esc($vNote) ?></span>
                                                </p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle">
                                            <p class="font-mono-data font-extrabold text-sm text-[#003E7E]"><?= format_rupiah($totalTx) ?></p>
                                            <?php if ($isCons): ?>
                                                <p class="text-[11px] text-[#5C5B57]">Termasuk admin <?= format_rupiah(ORION_ADMIN_FEE) ?></p>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-center">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full whitespace-nowrap <?= $statusMeta['class'] ?>">
                                                <span class="w-1.5 h-1.5 rounded-full <?= $statusMeta['dot'] ?>" aria-hidden="true"></span>
                                                <?= esc($statusMeta['label']) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-5 align-middle text-right no-print">
                                            <?php if ($canVerify): ?>
                                                <div class="inline-flex gap-2">
                                                    <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="inline-block tx-verify-form">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                                        <input type="hidden" name="status" value="paid">
                                                        <input type="hidden" name="reason" value="">
                                                        <button type="button"
                                                            data-tx-id="<?= (int) $tx['id'] ?>"
                                                            data-approve="1"
                                                            data-patient="<?= esc($tx['patient_name']) ?>"
                                                            data-type="<?= esc($typeLabel) ?>"
                                                            data-amount="<?= esc(format_rupiah($totalTx)) ?>"
                                                            class="btn-verify-tx min-h-[44px] bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-700 hover:text-white px-3.5 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="inline-block tx-verify-form">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                                        <input type="hidden" name="status" value="failed">
                                                        <input type="hidden" name="reason" value="">
                                                        <button type="button"
                                                            data-tx-id="<?= (int) $tx['id'] ?>"
                                                            data-approve="0"
                                                            data-patient="<?= esc($tx['patient_name']) ?>"
                                                            data-type="<?= esc($typeLabel) ?>"
                                                            data-amount="<?= esc(format_rupiah($totalTx)) ?>"
                                                            class="btn-verify-tx min-h-[44px] bg-red-50 text-[#B91C1C] border border-red-200 hover:bg-[#DC2626] hover:text-white px-3.5 py-2 rounded-[12px] text-xs font-bold transition-colors">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-xs text-[#5C5B57]">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="admin-tx-empty" class="hidden py-10 px-5 text-center space-y-3 border-t border-[#E7E2DA] no-print">
                        <p class="text-sm font-bold text-[#111111]">Tidak ada transaksi yang cocok dengan filter</p>
                        <button type="button" id="admin-tx-reset" class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white text-xs font-bold transition-colors">
                            Atur Ulang Pencarian
                        </button>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<div id="tx-verify-modal" role="dialog" aria-modal="true" aria-labelledby="tx-modal-title"
    class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/50 backdrop-blur-sm no-print">
    <div id="tx-modal-panel" class="w-full sm:max-w-md bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] p-6 shadow-xl border border-[#E7E2DA] space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 id="tx-modal-title" class="text-lg font-extrabold text-[#111111]">Konfirmasi Verifikasi</h2>
                <p id="tx-modal-subtitle" class="text-xs text-[#5C5B57] mt-0.5"></p>
            </div>
            <button type="button" id="tx-modal-close" aria-label="Tutup dialog"
                class="w-11 h-11 -mr-2 -mt-2 rounded-[12px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <dl class="bg-[#F9F8F6] border border-[#E7E2DA] rounded-[16px] p-4 space-y-2 text-xs">
            <div class="flex justify-between gap-2">
                <dt class="text-[#5C5B57]">Pasien</dt>
                <dd id="tx-modal-patient" class="font-bold text-[#111111] text-right"></dd>
            </div>
            <div class="flex justify-between gap-2">
                <dt class="text-[#5C5B57]">Jenis Transaksi</dt>
                <dd id="tx-modal-type" class="font-semibold text-[#111111] text-right"></dd>
            </div>
            <div class="flex justify-between gap-2 pt-2 border-t border-[#E7E2DA]">
                <dt class="text-[#5C5B57]">Nominal</dt>
                <dd id="tx-modal-amount" class="font-mono-data font-extrabold text-sm text-[#003E7E] text-right"></dd>
            </div>
        </dl>

        <div>
            <label for="tx-modal-reason" id="tx-modal-reason-label" class="block text-xs font-bold text-[#111111] mb-1.5">Catatan Verifikasi</label>
            <textarea id="tx-modal-reason" rows="3" placeholder="Tuliskan catatan atau alasan keputusan verifikasi..."
                class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-3 text-sm text-[#111111] placeholder:text-[#5C5B57]"></textarea>
            <p id="tx-modal-reason-error" class="hidden text-xs font-semibold text-[#B91C1C] mt-1" role="alert"></p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-1">
            <button type="button" id="tx-modal-cancel" class="min-h-[44px] px-5 py-2.5 rounded-[12px] bg-[#F5F1EC] text-[#111111] border border-[#D3CEC6] hover:bg-[#E7E2DA] text-sm font-bold transition-colors">
                Batal
            </button>
            <button type="button" id="tx-modal-confirm" class="min-h-[44px] px-5 py-2.5 rounded-[12px] text-sm font-bold text-white transition-colors">
                Konfirmasi
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('tx-verify-modal');
    const modalPanel = document.getElementById('tx-modal-panel');
    const modalTitle = document.getElementById('tx-modal-title');
    const modalSubtitle = document.getElementById('tx-modal-subtitle');
    const modalPatient = document.getElementById('tx-modal-patient');
    const modalType = document.getElementById('tx-modal-type');
    const modalAmount = document.getElementById('tx-modal-amount');
    const reasonInput = document.getElementById('tx-modal-reason');
    const reasonLabel = document.getElementById('tx-modal-reason-label');
    const reasonError = document.getElementById('tx-modal-reason-error');
    const closeBtn = document.getElementById('tx-modal-close');
    const cancelBtn = document.getElementById('tx-modal-cancel');
    const confirmBtn = document.getElementById('tx-modal-confirm');

    let pendingForm = null;
    let isApproveAction = true;
    let lastFocused = null;
    let releaseTrap = null;

    function closeTxModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        if (typeof releaseTrap === 'function') {
            releaseTrap();
            releaseTrap = null;
        }
        pendingForm = null;
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        }
    }

    function openTxModal(btn) {
        if (!modal) return;
        pendingForm = btn.closest('.tx-verify-form');
        isApproveAction = btn.getAttribute('data-approve') === '1';
        lastFocused = btn;

        const txId = btn.getAttribute('data-tx-id') || '';
        modalTitle.textContent = isApproveAction ? 'Setujui Pembayaran?' : 'Tolak Pembayaran?';
        modalSubtitle.textContent = isApproveAction
            ? `Transaksi #${txId} akan ditandai Lunas dan proses layanan dilanjutkan.`
            : `Transaksi #${txId} akan ditandai Gagal. Cantumkan alasan penolakan dengan jelas.`;
        modalPatient.textContent = btn.getAttribute('data-patient') || '-';
        modalType.textContent = btn.getAttribute('data-type') || '-';
        modalAmount.textContent = btn.getAttribute('data-amount') || '-';

        reasonInput.value = '';
        reasonError.textContent = '';
        reasonError.classList.add('hidden');

        if (isApproveAction) {
            reasonLabel.textContent = 'Catatan Verifikasi (Opsional)';
            reasonInput.placeholder = 'Contoh: Bukti transfer sesuai nominal tagihan.';
            confirmBtn.textContent = 'Ya, Setujui (Lunas)';
            confirmBtn.className = 'min-h-[44px] px-5 py-2.5 rounded-[12px] text-sm font-bold text-white bg-emerald-700 hover:bg-emerald-800 transition-colors';
        } else {
            reasonLabel.textContent = 'Alasan Penolakan (Wajib diisi)';
            reasonInput.placeholder = 'Contoh: Bukti transfer tidak terbaca atau nominal belum sesuai.';
            confirmBtn.textContent = 'Ya, Tolak (Gagal)';
            confirmBtn.className = 'min-h-[44px] px-5 py-2.5 rounded-[12px] text-sm font-bold text-white bg-[#B91C1C] hover:bg-[#991B1B] transition-colors';
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if (typeof window.orionTrapFocus === 'function' && modalPanel) {
            releaseTrap = window.orionTrapFocus(modalPanel);
        }
        reasonInput.focus();
    }

    document.querySelectorAll('.btn-verify-tx').forEach(btn => {
        btn.addEventListener('click', function() {
            openTxModal(this);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeTxModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeTxModal);
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeTxModal();
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeTxModal();
        }
    });

    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            const reason = reasonInput ? reasonInput.value.trim() : '';
            if (!isApproveAction && reason.length < 3) {
                reasonError.textContent = 'Tuliskan alasan penolakan minimal 3 karakter sebelum menolak transaksi.';
                reasonError.classList.remove('hidden');
                reasonInput.focus();
                return;
            }
            if (pendingForm) {
                const hiddenReason = pendingForm.querySelector('input[name="reason"]');
                if (hiddenReason) hiddenReason.value = reason;
                pendingForm.submit();
            }
        });
    }

    const searchInput = document.getElementById('admin-tx-search');
    const filterButtons = document.querySelectorAll('.tx-filter-btn');
    const items = document.querySelectorAll('.admin-tx-item');
    const emptyEl = document.getElementById('admin-tx-empty');
    const resetBtn = document.getElementById('admin-tx-reset');
    let activeStatus = 'all';

    const params = new URLSearchParams(window.location.search);
    const statusParam = params.get('status');
    if (statusParam && ['waiting_verification', 'pending', 'paid', 'failed'].includes(statusParam)) {
        activeStatus = statusParam;
    }

    function updateFilterButtons() {
        filterButtons.forEach(btn => {
            const isActive = btn.getAttribute('data-tx-filter') === activeStatus;
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            btn.className = isActive
                ? 'tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#003E7E] text-white border border-[#003E7E] transition-colors'
                : 'tx-filter-btn min-h-[44px] px-4 py-2 rounded-full text-xs font-bold bg-[#FFFFFF] text-[#4A4A48] border border-[#D3CEC6] hover:bg-[#F5F1EC] transition-colors';
        });
    }

    function applyTxFilters() {
        const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
        let visibleCount = 0;
        items.forEach(item => {
            const st = item.getAttribute('data-tx-status');
            const matchesStatus = activeStatus === 'all' || st === activeStatus;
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
            activeStatus = this.getAttribute('data-tx-filter') || 'all';
            updateFilterButtons();
            applyTxFilters();
        });
    });

    if (searchInput) searchInput.addEventListener('input', applyTxFilters);
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            activeStatus = 'all';
            if (searchInput) searchInput.value = '';
            updateFilterButtons();
            applyTxFilters();
            if (searchInput) searchInput.focus();
        });
    }

    updateFilterButtons();
    applyTxFilters();
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
