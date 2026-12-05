<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$aptMeta = appointment_status_meta($appointment['status'] ?? '');
$docIsOnline = ($appointment['doctor_status'] ?? '') === 'online';
?>
<div id="chat-screen" class="flex flex-col h-full bg-[#F5F1EC]">

    <!-- Chat Header -->
    <header class="bg-[#FFFFFF] px-4 py-3 border-b border-[#D3CEC6] flex items-center justify-between gap-2 flex-shrink-0">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url('patient/history') ?>" aria-label="Kembali ke Riwayat Kesehatan"
                class="w-11 h-11 -ml-1.5 rounded-[12px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-full flex items-center justify-center mr-3 flex-shrink-0 font-bold text-xs" aria-hidden="true">
                <?= esc(mb_strtoupper(mb_substr(preg_replace('/^Dr\.\s*/i', '', $appointment['doctor_name'] ?? 'D'), 0, 2))) ?>
            </div>
            <div class="min-w-0">
                <h1 class="font-extrabold text-[#111111] text-sm sm:text-base truncate"><?= esc($appointment['doctor_name']) ?></h1>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 <?= $docIsOnline ? 'bg-emerald-600' : 'bg-[#8C8A84]' ?> rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-semibold <?= $docIsOnline ? 'text-emerald-800' : 'text-[#5C5B57]' ?>">
                        <?= $docIsOnline ? 'Online' : 'Offline' ?>
                    </span>
                </div>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full flex-shrink-0 <?= $aptMeta['class'] ?>">
            <span class="w-1.5 h-1.5 rounded-full <?= $aptMeta['dot'] ?>" aria-hidden="true"></span>
            <?= esc($aptMeta['label']) ?>
        </span>
    </header>

    <!-- Network Error Banner (hidden by default) -->
    <div id="chat-network-error" role="alert" class="hidden bg-red-50 border-b border-red-200 px-4 py-2.5 flex items-center justify-between gap-2 text-xs text-[#B91C1C]">
        <span>Koneksi pembaruan pesan terganggu. Periksa jaringan Anda.</span>
        <button type="button" id="chat-retry-btn" class="min-h-[36px] px-3 py-1 rounded-[12px] bg-[#FFFFFF] border border-red-300 font-bold text-[#B91C1C] hover:bg-red-100 flex-shrink-0">
            Coba Lagi
        </button>
    </div>

    <!-- Chat Messages -->
    <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 pb-6" aria-live="polite">

        <?php if ($appointment['status'] === 'pending'): ?>
            <div class="h-full flex flex-col items-center justify-center text-center px-4 py-10">
                <div class="w-16 h-16 bg-amber-50 text-amber-800 rounded-full flex items-center justify-center mb-5 border-2 border-amber-200">
                    <svg class="w-8 h-8" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-lg font-extrabold text-[#111111] mb-2">Menunggu Konfirmasi Dokter</h2>
                <p class="text-sm text-[#4A4A48] max-w-md leading-relaxed">
                    Jadwal konsultasi Anda pada <strong class="text-[#111111]"><?= format_tanggal_id($appointment['appointment_date']) ?></strong> pukul <strong class="font-mono-data text-[#111111]"><?= format_waktu_wib($appointment['time_slot']) ?></strong> telah diteruskan ke dokter.
                </p>
                <button type="button" onclick="window.location.reload()" class="mt-5 min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#FFFFFF] border border-[#D3CEC6] text-sm font-bold text-[#003E7E] hover:bg-[#EBE7E1]">
                    Periksa Status
                </button>
            </div>
        <?php else: ?>
            <div class="flex justify-center">
                <span class="font-mono-data text-xs text-[#5C5B57] bg-[#FFFFFF] px-4 py-1.5 rounded-full border border-[#D3CEC6]">
                    Konsultasi &bull; <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
                </span>
            </div>

            <?php if (empty($messages)): ?>
                <div id="no-messages" class="text-center py-10 max-w-sm mx-auto">
                    <p class="text-sm font-semibold text-[#111111]">Belum ada pesan.</p>
                    <p class="text-xs text-[#5C5B57] mt-1 leading-relaxed">Konsultasi akan dimulai oleh dokter sesuai jadwal. Anda dapat menuliskan keluhan awal atau melampirkan hasil pemeriksaan di bawah.</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $attPath = $msg['attachment_path'] ?? '';
                    $isDoc = $attPath && preg_match('/\.(pdf|doc|docx)$/i', $attPath);
                ?>
                    <?php if ($msg['sender_id'] == session()->get('user_id')): ?>
                        <div class="flex justify-end message-item" data-id="<?= (int) $msg['id'] ?>">
                            <div class="bg-[#003E7E] rounded-[16px] rounded-tr-sm px-4 py-3 max-w-[82%]">
                                <?php if ($attPath): ?>
                                    <?php if ($isDoc): ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-white/15 hover:bg-white/25 text-white px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold transition-colors">
                                            <svg class="w-4 h-4 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            <span class="truncate">Buka Dokumen Lampiran</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                            <img src="<?= base_url($attPath) ?>" alt="Lampiran gambar" width="320" height="240" loading="lazy" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]">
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
                        <div class="flex justify-start items-end space-x-2 message-item" data-id="<?= (int) $msg['id'] ?>">
                            <div class="bg-[#FFFFFF] rounded-[16px] rounded-tl-sm px-4 py-3 max-w-[82%] border border-[#E7E2DA]">
                                <?php if ($attPath): ?>
                                    <?php if ($isDoc): ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E] px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold transition-colors">
                                            <svg class="w-4 h-4 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            <span class="truncate">Buka Dokumen Lampiran</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                            <img src="<?= base_url($attPath) ?>" alt="Lampiran gambar" width="320" height="240" loading="lazy" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]">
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
        <?php endif; ?>
    </div>

    <!-- Chat Input -->
    <div class="bg-[#FFFFFF] border-t border-[#D3CEC6] px-4 py-3 flex-shrink-0">
        <?php if ($appointment['status'] === 'pending'): ?>
            <p class="text-center text-xs text-[#5C5B57] py-2">Menunggu konfirmasi dokter untuk membuka ruang percakapan.</p>
        <?php elseif ($consultation && $consultation['status'] === 'active'): ?>
            <div id="attachment-preview-bar" class="hidden mb-2.5 pl-3.5 pr-2 py-1 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[12px] flex items-center justify-between gap-2">
                <span id="attachment-preview-name" class="text-xs font-semibold text-[#111111] truncate"></span>
                <button type="button" id="clear-attachment-btn" class="min-h-[44px] px-3 text-xs font-bold text-[#B91C1C] hover:bg-red-50 rounded-[12px] flex-shrink-0">Hapus</button>
            </div>
            <div class="flex items-center gap-2">
                <label aria-label="Lampirkan foto atau PDF maksimal 5 MB" title="Lampirkan Foto / PDF (Maks 5 MB)"
                    class="focus-within-ring w-11 h-11 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[12px] flex items-center justify-center cursor-pointer hover:bg-[#EBE7E1] transition-colors flex-shrink-0 text-[#4A4A48]">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                    <input type="file" id="chat-attachment" class="sr-only" accept="image/jpeg,image/png,image/webp,.pdf">
                </label>
                <label for="chat-input" class="sr-only">Ketik pesan untuk dokter</label>
                <input id="chat-input" type="text" placeholder="Ketik pesan atau lampirkan file..."
                    class="flex-1 min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[16px] px-4 py-2.5 text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF]">
                <button type="button" id="send-btn" aria-label="Kirim pesan"
                    class="min-w-[44px] h-11 px-4 bg-[#003E7E] rounded-[16px] flex items-center justify-center hover:bg-[#002855] transition-colors flex-shrink-0 text-white font-bold text-sm">
                    Kirim
                </button>
            </div>
        <?php else: ?>
            <p class="text-center text-xs text-[#4A4A48] font-semibold bg-[#F5F1EC] py-3 rounded-[16px]">Sesi konsultasi telah berakhir.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var consultationId = <?= json_encode((string) ($consultation['id'] ?? '')) ?>;
    var currentUserId = <?= json_encode((string) session()->get('user_id')) ?>;
    var baseUrl = <?= json_encode(rtrim(base_url(), '/') . '/') ?>;
    var sendUrl = <?= json_encode(base_url('chat/send')) ?>;
    var updatesUrl = <?= json_encode(base_url('chat/updates')) ?>;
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

    function appendMessage(msg) {
        var noMsg = document.getElementById('no-messages');
        if (noMsg) noMsg.remove();
        if (document.querySelector('.message-item[data-id="' + msg.id + '"]')) return;

        var isMe = String(msg.sender_id) === String(currentUserId);
        var time = formatWibTime(msg.created_at);
        var isDoc = msg.attachment_path && /\.(pdf|doc|docx)$/i.test(msg.attachment_path);
        var attHtml = '';
        if (msg.attachment_path) {
            var fullUrl = baseUrl + msg.attachment_path;
            if (isDoc) {
                attHtml = '<a href="' + fullUrl + '" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 ' + (isMe ? 'bg-white/15 text-white' : 'bg-[#F5F1EC] text-[#003E7E]') + ' px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold"><span class="truncate">Buka Dokumen Lampiran</span></a>';
            } else {
                attHtml = '<a href="' + fullUrl + '" target="_blank" rel="noopener noreferrer" class="block mb-2"><img src="' + fullUrl + '" alt="Lampiran gambar" width="320" height="240" loading="lazy" class="w-auto h-auto max-w-full max-h-60 object-cover rounded-[12px]"></a>';
            }
        }

        var safeText = msg.message ? escapeHtml(msg.message) : '';
        var wrap = document.createElement('div');
        wrap.className = (isMe ? 'flex justify-end' : 'flex justify-start items-end space-x-2') + ' message-item';
        wrap.setAttribute('data-id', msg.id);
        wrap.innerHTML = isMe
            ? '<div class="bg-[#003E7E] rounded-[16px] rounded-tr-sm px-4 py-3 max-w-[82%]">' + attHtml + (safeText ? '<p class="text-white text-sm leading-relaxed break-words">' + safeText + '</p>' : '') + '<span class="font-mono-data text-xs text-[#D9E7F6] mt-1.5 block text-right">' + time + '</span></div>'
            : '<div class="bg-[#FFFFFF] rounded-[16px] rounded-tl-sm px-4 py-3 max-w-[82%] border border-[#E7E2DA]">' + attHtml + (safeText ? '<p class="text-[#111111] text-sm leading-relaxed break-words">' + safeText + '</p>' : '') + '<span class="font-mono-data text-xs text-[#5C5B57] mt-1.5 block">' + time + '</span></div>';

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
            if (this.files && this.files.length > 0) {
                var f = this.files[0];
                if (f.size > 5 * 1024 * 1024) {
                    orionToast({ icon: 'error', title: 'Ukuran lampiran melebihi batas 5 MB.' });
                    this.value = '';
                    if (previewBar) previewBar.classList.add('hidden');
                    return;
                }
                if (previewName) previewName.textContent = f.name;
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

    <?php if ($appointment['status'] === 'pending'): ?>
    setInterval(function() { window.location.reload(); }, 15000);
    <?php else: ?>
    setInterval(fetchUpdates, 3500);
    <?php endif; ?>

    scrollToBottom();
});
</script>
<?= $this->endSection() ?>
