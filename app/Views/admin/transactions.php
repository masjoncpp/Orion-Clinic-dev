<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="h-full flex flex-col bg-[#F5F1EC] overflow-hidden fade-in">
    <header class="bg-[#FFFFFF] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3 border-b border-[#D3CEC6] sticky top-0 z-10 no-print">
        <div class="flex items-center space-x-3 min-w-0">
            <a href="<?= base_url('admin') ?>" aria-label="Kembali ke Dashboard Admin"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] text-[#4A4A48] flex items-center justify-center transition-colors flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-[#111111] truncate">Laporan Keuangan</h1>
                <p class="text-xs sm:text-sm text-[#5C5B57] truncate">Riwayat seluruh transaksi pembayaran</p>
            </div>
        </div>
        <button type="button" onclick="window.print()"
            class="min-h-[40px] flex items-center gap-1.5 px-3.5 py-2 bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] hover:bg-[#003E7E] hover:text-white rounded-[12px] text-xs font-bold transition-colors flex-shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak</span>
        </button>
    </header>

    <div class="flex-1 overflow-y-auto p-4 sm:p-6 pb-24 md:pb-8">
        <div class="max-w-6xl mx-auto">
            <section class="bg-[#FFFFFF] rounded-[24px] shadow-sm border border-[#E7E2DA] overflow-hidden">
                <div class="px-5 sm:px-6 py-4 border-b border-[#E7E2DA] bg-[#F9F8F6] flex flex-col sm:flex-row sm:items-center justify-between gap-3 no-print">
                    <h2 class="font-extrabold text-[#111111] text-base">Daftar Transaksi (<?= count($transactions) ?>)</h2>
                    <div class="relative w-full sm:w-72">
                        <label for="admin-tx-search" class="sr-only">Cari pasien, dokter, atau status transaksi</label>
                        <input id="admin-tx-search" type="search" placeholder="Cari pasien, dokter, status..."
                            class="w-full min-h-[42px] pl-9 pr-4 py-2 bg-[#FFFFFF] border border-[#D3CEC6] rounded-[12px] text-xs text-[#111111] placeholder:text-[#5C5B57]">
                        <svg class="w-4 h-4 text-[#5C5B57] absolute left-3 top-1/2 -translate-y-1/2" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[840px]">
                        <thead>
                            <tr class="bg-[#F9F8F6] border-b border-[#E7E2DA] text-[11px] uppercase tracking-wider text-[#5C5B57]">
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
                            <?php if (empty($transactions)): ?>
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-sm text-[#5C5B57]">Belum ada data transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($transactions as $tx):
                                    $statusMeta = payment_status_meta($tx['status'] ?? 'pending');
                                    $isCons = ($tx['type'] ?? 'consultation') === 'consultation';
                                    // Blocker #4: Membaca langsung total tersimpan pada payments.amount
                                    $totalTx = (float) ($tx['amount'] ?? 0);
                                ?>
                                    <tr class="admin-tx-row hover:bg-[#F9F8F6] transition-colors">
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
                                            <span class="font-semibold"><?= esc(tx_type_label($tx['type'] ?? '')) ?></span>
                                            <?php if (!empty($tx['bukti_transfer'])): ?>
                                                <a href="<?= base_url('uploads/payments/' . $tx['bukti_transfer']) ?>" target="_blank" rel="noopener noreferrer" class="block text-xs text-[#003E7E] font-bold underline mt-0.5">Lihat Bukti Transfer</a>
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
                                            <?php if (in_array($tx['status'] ?? '', ['waiting_verification', 'pending'], true)): ?>
                                                <div class="inline-flex gap-2">
                                                    <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="inline-block">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                                        <input type="hidden" name="status" value="paid">
                                                        <button type="button" onclick="confirmVerifyTx(this, true, <?= (int) $tx['id'] ?>)"
                                                            class="min-h-[36px] bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-700 hover:text-white px-3 py-1.5 rounded-[10px] text-xs font-bold transition-colors">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="<?= base_url('admin/transactions/verify') ?>" method="POST" class="inline-block">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="payment_id" value="<?= (int) $tx['id'] ?>">
                                                        <input type="hidden" name="status" value="failed">
                                                        <button type="button" onclick="confirmVerifyTx(this, false, <?= (int) $tx['id'] ?>)"
                                                            class="min-h-[36px] bg-red-50 text-[#B91C1C] border border-red-200 hover:bg-[#DC2626] hover:text-white px-3 py-1.5 rounded-[10px] text-xs font-bold transition-colors">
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
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
function confirmVerifyTx(btn, approve, txId) {
    const form = btn.closest('form');
    orionConfirm({
        title: approve ? 'Setujui Pembayaran?' : 'Tolak Pembayaran?',
        text: approve
            ? `Konfirmasi bahwa transaksi #${txId} telah dibayar dan ubah statusnya menjadi Lunas?`
            : `Tolak transaksi #${txId} dan tandai statusnya sebagai Gagal?`,
        confirmText: approve ? 'Ya, Setujui (Lunas)' : 'Ya, Tolak (Gagal)',
        cancelText: 'Batal',
        danger: !approve
    }, function() {
        if (form) form.submit();
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('admin-tx-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const q = this.value.trim().toLowerCase();
            document.querySelectorAll('.admin-tx-row').forEach(row => {
                row.classList.toggle('hidden', q && !row.textContent.toLowerCase().includes(q));
            });
        });
    }
});
</script>
<?= $this->include('components/bottom_nav') ?>
<?= $this->endSection() ?>
