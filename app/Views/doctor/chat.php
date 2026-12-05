<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$isSessionActive = ($consultation && ($consultation['status'] ?? '') === 'active');
$aptMeta = appointment_status_meta($appointment['status'] ?? ($isSessionActive ? 'confirmed' : 'completed'));
?>
<div id="chat-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative">
    <!-- Chat Header -->
    <header class="bg-[#FFFFFF] px-4 py-3 border-b border-[#D3CEC6] flex items-center justify-between gap-2 sticky top-0 z-10">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url('doctor/consultation') ?>" aria-label="Kembali ke Jadwal Konsultasi"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="w-10 h-10 <?= ($appointment['gender'] ?? '') === 'female' ? 'bg-[#E8F7F6] text-[#0E6F69]' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-full flex items-center justify-center mr-3 font-extrabold text-sm flex-shrink-0" aria-hidden="true">
                <?= esc(mb_strtoupper(mb_substr($appointment['patient_name'], 0, 1))) ?>
            </div>
            <div class="min-w-0">
                <h1 class="font-extrabold text-[#111111] text-sm sm:text-base truncate"><?= esc($appointment['patient_name']) ?></h1>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="inline-flex items-center gap-1 text-xs font-bold px-2 py-0.5 rounded-full <?= $aptMeta['class'] ?>">
                        <span class="w-1.5 h-1.5 rounded-full <?= $aptMeta['dot'] ?>" aria-hidden="true"></span>
                        <?= esc($aptMeta['label']) ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="flex items-center relative flex-shrink-0" id="action-menu-container">
            <button type="button" id="action-menu-btn" aria-label="Buka menu tindakan medis" aria-expanded="false" aria-controls="action-menu"
                onclick="toggleActionMenu()"
                class="min-h-[44px] px-3 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[12px] hover:bg-[#EBE7E1] transition-colors text-[#111111] inline-flex items-center gap-1.5 text-xs font-bold">
                <span>Tindakan</span>
                <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="action-menu" role="menu" class="hidden absolute top-12 right-0 w-56 rounded-[16px] shadow-xl bg-[#FFFFFF] border border-[#D3CEC6] z-50 overflow-hidden divide-y divide-[#E7E2DA]">
                <div class="p-1.5 space-y-0.5">
                    <a role="menuitem" href="<?= base_url('doctor/patient_profile/' . (int) $appointment['patient_id']) ?>?back_to=chat&id=<?= (int) $appointment['id'] ?>"
                        class="w-full min-h-[44px] text-left flex items-center px-3.5 py-2 text-sm font-semibold text-[#111111] hover:bg-[#EDF4FC] hover:text-[#003E7E] rounded-[12px] transition-colors">
                        <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Rekam Medis
                    </a>
                    <?php if ($isSessionActive): ?>
                        <a role="menuitem" href="<?= base_url('doctor/prescription_form?id=' . (int) $appointment['id']) ?>"
                            class="w-full min-h-[44px] text-left flex items-center px-3.5 py-2 text-sm font-semibold text-[#111111] hover:bg-emerald-50 hover:text-emerald-800 rounded-[12px] transition-colors">
                            <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>
                            Buat Resep
                        </a>
                    <?php endif; ?>
                </div>
                <?php if ($isSessionActive): ?>
                <div class="p-1.5">
                    <button type="button" role="menuitem" onclick="openEndModal()"
                        class="w-full min-h-[44px] text-left flex items-center px-3.5 py-2 text-sm font-bold text-[#B91C1C] hover:bg-red-50 rounded-[12px] transition-colors">
                        <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Akhiri Konsultasi
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Network Error Banner -->
    <div id="chat-network-error" role="alert" class="hidden bg-red-50 border-b border-red-200 px-4 py-2.5 flex items-center justify-between gap-2 text-xs text-[#B91C1C]">
        <span>Koneksi pembaruan pesan terganggu. Periksa jaringan Anda.</span>
        <button type="button" id="chat-retry-btn" class="min-h-[36px] px-3 py-1 rounded-[12px] bg-[#FFFFFF] border border-red-300 font-bold text-[#B91C1C] hover:bg-red-100 flex-shrink-0">
            Coba Lagi
        </button>
    </div>

    <!-- Chat Messages -->
    <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 pb-6" aria-live="polite">
        <div class="flex justify-center">
            <span class="font-mono-data text-xs text-[#5C5B57] bg-[#FFFFFF] px-4 py-1.5 rounded-full border border-[#D3CEC6]">
                Konsultasi &bull; <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
            </span>
        </div>

        <?php if (empty($messages)): ?>
            <div id="no-messages" class="text-center py-10 max-w-sm mx-auto">
                <p class="text-sm font-semibold text-[#111111]">Belum ada pesan dalam sesi ini.</p>
                <p class="text-xs text-[#5C5B57] mt-1">Kirim sapaan atau pertanyaan medis awal kepada pasien melalui kolom di bawah.</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg):
                $ext = !empty($msg['attachment_path']) ? strtolower(pathinfo($msg['attachment_path'], PATHINFO_EXTENSION)) : '';
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
            ?>
                <?php if ($msg['sender_id'] == session()->get('user_id')): ?>
                    <div class="flex justify-end message-item" data-id="<?= (int) $msg['id'] ?>">
                        <div class="bg-[#003E7E] rounded-[16px] rounded-tr-sm px-4 py-3 max-w-[82%]">
                            <?php if (!empty($msg['attachment_path'])): ?>
                                <?php if ($isImage): ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                        <img src="<?= base_url($msg['attachment_path']) ?>" alt="Lampiran gambar" width="320" height="240" loading="lazy" decoding="async" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-white/15 hover:bg-white/25 text-white px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold">
                                        <span class="truncate"><?= esc(basename($msg['attachment_path'])) ?></span>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($msg['message'])): ?>
                                <p class="text-white text-sm leading-relaxed break-words"><?= esc($msg['message']) ?></p>
                            <?php endif; ?>
                            <span class="font-mono-data text-xs text-[#D9E7F6] mt-1.5 block text-right"><?= format_waktu_wib($msg['created_at']) ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="flex justify-start message-item" data-id="<?= (int) $msg['id'] ?>">
                        <div class="bg-[#FFFFFF] rounded-[16px] rounded-tl-sm px-4 py-3 max-w-[82%] border border-[#E7E2DA]">
                            <?php if (!empty($msg['attachment_path'])): ?>
                                <?php if ($isImage): ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                        <img src="<?= base_url($msg['attachment_path']) ?>" alt="Lampiran gambar" width="320" height="240" loading="lazy" decoding="async" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E] px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold">
                                        <span class="truncate"><?= esc(basename($msg['attachment_path'])) ?></span>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if (!empty($msg['message'])): ?>
                                <p class="text-[#111111] text-sm leading-relaxed break-words"><?= esc($msg['message']) ?></p>
                            <?php endif; ?>
                            <span class="font-mono-data text-xs text-[#5C5B57] mt-1.5 block"><?= format_waktu_wib($msg['created_at']) ?></span>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Chat Input -->
    <div class="bg-[#FFFFFF] px-4 py-3 border-t border-[#D3CEC6] flex-shrink-0 z-20">
        <?php if ($isSessionActive): ?>
            <div id="attachment-preview-bar" class="hidden mb-2.5 pl-3.5 pr-2 py-1 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[12px] flex items-center justify-between gap-2">
                <span id="attachment-preview-name" class="text-xs font-bold text-[#111111] truncate"></span>
                <button type="button" id="clear-attachment-btn" aria-label="Hapus lampiran" class="min-h-[44px] px-3 text-xs font-bold text-[#B91C1C] hover:bg-red-50 rounded-[12px] flex-shrink-0">Hapus</button>
            </div>
            <div class="flex items-center gap-2">
                <label aria-label="Lampirkan gambar atau PDF maksimal 5 MB" title="Lampirkan Gambar atau PDF"
                    class="focus-within-ring w-11 h-11 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[12px] flex items-center justify-center cursor-pointer hover:bg-[#EBE7E1] transition-colors flex-shrink-0 text-[#4A4A48]">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                    <input type="file" id="chat-attachment" class="sr-only" accept="image/jpeg,image/png,image/webp,.pdf">
                </label>
                <label for="chat-input" class="sr-only">Ketik balasan untuk pasien</label>
                <input id="chat-input" type="text" placeholder="Ketik balasan untuk pasien..."
                    class="flex-1 min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF]">
                <button type="button" id="send-btn" aria-label="Kirim pesan"
                    class="min-w-[44px] h-11 px-4 bg-[#003E7E] rounded-[16px] text-white font-bold text-sm hover:bg-[#002855] transition-colors flex items-center justify-center flex-shrink-0">
                    Kirim
                </button>
            </div>
        <?php else: ?>
            <p class="text-center text-xs text-[#4A4A48] font-semibold bg-[#F5F1EC] py-3 rounded-[16px]">Sesi konsultasi telah berakhir.</p>
        <?php endif; ?>
    </div>
</div>

<!-- End Consultation Modal -->
<div id="end-consultation-modal" role="dialog" aria-modal="true" aria-labelledby="end-modal-title"
     class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-[#001A38]/55 sm:p-4">
    <div class="bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] shadow-2xl border border-[#D3CEC6] w-full max-w-md mx-auto overflow-hidden flex flex-col max-h-[90vh] slide-up-fast">
        <div class="p-4 sm:px-6 border-b border-[#E7E2DA] flex items-center justify-between gap-2">
            <h2 id="end-modal-title" class="text-base font-extrabold text-[#111111]">Akhiri Konsultasi</h2>
            <button type="button" onclick="closeEndModal()" aria-label="Tutup dialog akhiri konsultasi" class="w-11 h-11 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] flex items-center justify-center text-[#4A4A48] flex-shrink-0">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="end-consultation-form" action="<?= base_url('doctor/end_consultation') ?>" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            <?= csrf_field() ?>
            <div class="p-4 sm:p-6 overflow-y-auto space-y-4">
                <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">

                <div>
                    <label for="end-diagnosis" class="block text-sm font-semibold text-[#111111] mb-1.5">Diagnosis <span class="text-[#B91C1C]">*</span></label>
                    <input type="text" id="end-diagnosis" name="diagnosis" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label for="end-bp" class="block text-xs font-semibold text-[#111111] mb-1">Tekanan Darah</label>
                        <input type="text" id="end-bp" name="blood_pressure" placeholder="120/80" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="end-weight" class="block text-xs font-semibold text-[#111111] mb-1">Berat (kg)</label>
                        <input type="number" id="end-weight" step="0.1" name="weight" placeholder="65" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label for="end-height" class="block text-xs font-semibold text-[#111111] mb-1">Tinggi (cm)</label>
                        <input type="number" id="end-height" step="0.1" name="height" placeholder="170" class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-3 py-2 text-sm">
                    </div>
                </div>

                <div>
                    <label for="end-notes" class="block text-sm font-semibold text-[#111111] mb-1.5">Catatan Dokter</label>
                    <textarea id="end-notes" name="doctor_notes" rows="3" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm"></textarea>
                </div>

                <div>
                    <label for="end-followup" class="block text-sm font-semibold text-[#111111] mb-1.5">Tindak Lanjut</label>
                    <textarea id="end-followup" name="follow_up" rows="2" placeholder="Contoh: Kontrol 1 minggu lagi" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm"></textarea>
                </div>
            </div>
            <div class="p-4 sm:px-6 border-t border-[#E7E2DA] flex gap-3">
                <button type="button" onclick="closeEndModal()" class="flex-1 min-h-[44px] py-2.5 px-4 bg-[#F5F1EC] text-[#111111] border border-[#D3CEC6] rounded-[16px] font-bold text-sm hover:bg-[#EBE7E1]">Batal</button>
                <button type="button" id="confirm-end-session-btn" class="flex-1 min-h-[44px] py-2.5 px-4 bg-[#DC2626] text-white rounded-[16px] font-bold text-sm hover:bg-[#B91C1C]">Simpan &amp; Akhiri</button>
            </div>
        </form>
    </div>
</div>

<script>
var lastEndModalTrigger = null;

function toggleActionMenu() {
    var menu = document.getElementById('action-menu');
    var btn = document.getElementById('action-menu-btn');
    if (!menu) return;
    var willOpen = menu.classList.contains('hidden');
    menu.classList.toggle('hidden');
    if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
}

function openEndModal() {
    lastEndModalTrigger = document.getElementById('action-menu-btn') || document.activeElement;
    document.getElementById('action-menu')?.classList.add('hidden');
    document.getElementById('action-menu-btn')?.setAttribute('aria-expanded', 'false');
    document.getElementById('end-consultation-modal')?.classList.remove('hidden');
    document.getElementById('end-diagnosis')?.focus();
}

function closeEndModal() {
    var modal = document.getElementById('end-consultation-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    if (lastEndModalTrigger && typeof lastEndModalTrigger.focus === 'function') {
        lastEndModalTrigger.focus();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var consultationId = <?= json_encode((string) ($consultation['id'] ?? '')) ?>;
    var currentUserId = <?= json_encode((string) session()->get('user_id')) ?>;
    var baseUrl = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;
    var sendUrl = <?= json_encode(base_url('chat/send')) ?>;
    var updatesUrl = <?= json_encode(base_url('chat/updates')) ?>;
    var patientName = <?= json_encode((string) ($appointment['patient_name'] ?? 'pasien ini')) ?>;
    var lastId = 0;
    var pollFailures = 0;

    var messagesBox = document.getElementById('chat-messages');
    var inputEl = document.getElementById('chat-input');
    var fileInput = document.getElementById('chat-attachment');
    var previewBar = document.getElementById('attachment-preview-bar');
    var previewName = document.getElementById('attachment-preview-name');
    var clearAttBtn = document.getElementById('clear-attachment-btn');
    var sendBtn = document.getElementById('send-btn');
    var netErrBanner = document.getElementById('chat-network-error');
    var retryBtn = document.getElementById('chat-retry-btn');
    var endModal = document.getElementById('end-consultation-modal');
    var endForm = document.getElementById('end-consultation-form');
    var confirmEndBtn = document.getElementById('confirm-end-session-btn');

    document.querySelectorAll('.message-item').forEach(function(el) {
        var id = parseInt(el.getAttribute('data-id') || '0', 10);
        if (id > lastId) lastId = id;
    });

    function scrollToBottom() {
        if (messagesBox) messagesBox.scrollTop = messagesBox.scrollHeight;
    }

    function escapeHtml(str) {
        var div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function formatWibTime(isoStr) {
        var s = String(isoStr || '');
        var m = s.match(/(\d{2}):(\d{2})/);
        if (m) return m[1] + ':' + m[2] + ' WIB';
        try {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            }).format(new Date()).replace('.', ':') + ' WIB';
        } catch (e) {
            return '';
        }
    }

    function renderAttachmentHtml(path, isMe) {
        if (!path) return '';
        var ext = path.split('.').pop().toLowerCase();
        var isImg = ['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) !== -1;
        var fullUrl = baseUrl + path;
        if (isImg) {
            return '<a href="' + fullUrl + '" target="_blank" rel="noopener noreferrer" class="block mb-2"><img src="' + fullUrl + '" alt="Lampiran gambar" width="320" height="240" loading="lazy" decoding="async" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]"></a>';
        }
        var fileName = escapeHtml(path.split('/').pop());
        var cls = isMe ? 'bg-white/15 hover:bg-white/25 text-white' : 'bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E]';
        return '<a href="' + fullUrl + '" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 ' + cls + ' px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold"><span class="truncate">' + fileName + '</span></a>';
    }

    function appendMessage(msg) {
        var noMsg = document.getElementById('no-messages');
        if (noMsg) noMsg.remove();
        if (document.querySelector('.message-item[data-id="' + msg.id + '"]')) return;

        var isMe = String(msg.sender_id) === String(currentUserId);
        var time = formatWibTime(msg.created_at);
        var attachmentHtml = renderAttachmentHtml(msg.attachment_path, isMe);
        var safeText = msg.message ? escapeHtml(msg.message) : '';

        var wrap = document.createElement('div');
        wrap.className = (isMe ? 'flex justify-end' : 'flex justify-start') + ' message-item';
        wrap.setAttribute('data-id', msg.id);
        wrap.innerHTML = isMe
            ? '<div class="bg-[#003E7E] rounded-[16px] rounded-tr-sm px-4 py-3 max-w-[82%]">' + attachmentHtml + (safeText ? '<p class="text-white text-sm leading-relaxed break-words">' + safeText + '</p>' : '') + '<span class="font-mono-data text-xs text-[#D9E7F6] mt-1.5 block text-right">' + time + '</span></div>'
            : '<div class="bg-[#FFFFFF] rounded-[16px] rounded-tl-sm px-4 py-3 max-w-[82%] border border-[#E7E2DA]">' + attachmentHtml + (safeText ? '<p class="text-[#111111] text-sm leading-relaxed break-words">' + safeText + '</p>' : '') + '<span class="font-mono-data text-xs text-[#5C5B57] mt-1.5 block">' + time + '</span></div>';

        messagesBox.appendChild(wrap);
        if (parseInt(msg.id, 10) > lastId) lastId = parseInt(msg.id, 10);
        scrollToBottom();
    }

    function sendMessage() {
        var text = inputEl ? inputEl.value.trim() : '';
        var file = (fileInput && fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;
        if ((!text && !file) || !consultationId) return;

        if (sendBtn) {
            sendBtn.disabled = true;
            sendBtn.setAttribute('aria-busy', 'true');
            sendBtn.textContent = '...';
        }

        var formData = new FormData();
        formData.append('consultation_id', consultationId);
        if (window.ORION_CSRF) {
            formData.append(window.ORION_CSRF.name, window.ORION_CSRF.hash);
        }
        if (text) formData.append('message', text);
        if (file) formData.append('attachment', file);

        fetch(sendUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': window.ORION_CSRF ? window.ORION_CSRF.hash : ''
            },
            body: formData
        })
        .then(function(res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function(response) {
            if (response.status === 'success') {
                if (inputEl) inputEl.value = '';
                if (fileInput) fileInput.value = '';
                if (previewBar) previewBar.classList.add('hidden');
                fetchUpdates();
            } else {
                orionToast({ icon: 'error', title: response.message || 'Gagal mengirim pesan.' });
            }
        })
        .catch(function() {
            orionToast({ icon: 'error', title: 'Gagal mengirim pesan. Periksa koneksi jaringan lalu coba lagi.' });
        })
        .finally(function() {
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.removeAttribute('aria-busy');
                sendBtn.textContent = 'Kirim';
            }
        });
    }

    function fetchUpdates() {
        if (!consultationId) return;
        var url = updatesUrl + '?consultation_id=' + encodeURIComponent(consultationId) + '&last_id=' + encodeURIComponent(lastId);
        fetch(url, {
            method: 'GET',
            cache: 'no-store',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function(messages) {
            pollFailures = 0;
            if (netErrBanner) netErrBanner.classList.add('hidden');
            if (Array.isArray(messages) && messages.length > 0) {
                messages.forEach(appendMessage);
            }
        })
        .catch(function() {
            pollFailures++;
            if (pollFailures >= 2 && netErrBanner) {
                netErrBanner.classList.remove('hidden');
            }
        });
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            var file = this.files && this.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    orionToast({ icon: 'error', title: 'Ukuran lampiran melebihi batas 5 MB.' });
                    this.value = '';
                    if (previewBar) previewBar.classList.add('hidden');
                    return;
                }
                if (previewName) previewName.textContent = file.name;
                if (previewBar) previewBar.classList.remove('hidden');
            } else if (previewBar) {
                previewBar.classList.add('hidden');
            }
        });
    }

    if (clearAttBtn) {
        clearAttBtn.addEventListener('click', function() {
            if (fileInput) fileInput.value = '';
            if (previewBar) previewBar.classList.add('hidden');
        });
    }

    if (sendBtn) sendBtn.addEventListener('click', sendMessage);
    if (inputEl) {
        inputEl.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendMessage();
            }
        });
    }
    if (retryBtn) retryBtn.addEventListener('click', fetchUpdates);

    if (confirmEndBtn && endForm) {
        confirmEndBtn.addEventListener('click', function() {
            var diagInput = document.getElementById('end-diagnosis');
            if (!diagInput || !diagInput.value.trim()) {
                diagInput?.reportValidity();
                diagInput?.focus();
                return;
            }
            orionConfirm({
                title: 'Simpan Rekam Medis & Akhiri Sesi?',
                text: 'Sesi konsultasi bersama ' + patientName + ' akan ditutup secara permanen dan ringkasan diagnosis akan dikirim ke riwayat pasien.',
                confirmText: 'Ya, Akhiri Sesi',
                cancelText: 'Batal',
                danger: true
            }, function() {
                endForm.submit();
            });
        });
    }

    if (endModal) {
        endModal.addEventListener('click', function(e) {
            if (e.target === endModal) closeEndModal();
        });
    }

    document.addEventListener('click', function(e) {
        var container = document.getElementById('action-menu-container');
        if (container && !container.contains(e.target)) {
            document.getElementById('action-menu')?.classList.add('hidden');
            document.getElementById('action-menu-btn')?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', function(e) {
        var menu = document.getElementById('action-menu');
        if (e.key === 'Escape') {
            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                var btn = document.getElementById('action-menu-btn');
                if (btn) {
                    btn.setAttribute('aria-expanded', 'false');
                    btn.focus();
                }
            }
            if (endModal && !endModal.classList.contains('hidden')) {
                closeEndModal();
            }
        } else if (endModal && !endModal.classList.contains('hidden') && window.orionTrapFocus) {
            window.orionTrapFocus(endModal, e);
        }
    });

    setInterval(fetchUpdates, 3500);
    scrollToBottom();
});
</script>
<?= $this->endSection() ?>
