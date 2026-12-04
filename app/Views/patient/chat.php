<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="chat-screen" class="flex flex-col h-full bg-[#F5F1EC] fade-in">

    <!-- Chat Header -->
    <header class="bg-[#FFFFFF] px-4 py-3 border-b border-[#D3CEC6] flex items-center justify-between flex-shrink-0">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url('patient/history') ?>" aria-label="Kembali ke Riwayat Kesehatan"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="w-10 h-10 bg-[#EDF4FC] text-[#003E7E] rounded-[14px] flex items-center justify-center mr-3 flex-shrink-0 font-bold text-xs">
                <?= esc(mb_strtoupper(mb_substr(preg_replace('/^Dr\.\s*/i', '', $appointment['doctor_name'] ?? 'D'), 0, 2))) ?>
            </div>
            <div class="min-w-0">
                <h1 class="font-extrabold text-[#111111] text-sm truncate"><?= esc($appointment['doctor_name']) ?></h1>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 <?= ($appointment['doctor_status'] ?? '') === 'online' ? 'bg-emerald-600 status-online' : 'bg-[#8C8A84]' ?> rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-semibold <?= ($appointment['doctor_status'] ?? '') === 'online' ? 'text-emerald-800' : 'text-[#5C5B57]' ?>">
                        <?= ($appointment['doctor_status'] ?? '') === 'online' ? 'Online sekarang' : 'Offline' ?>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Chat Messages -->
    <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 pb-6" aria-live="polite">

        <?php if ($appointment['status'] === 'pending'): ?>
            <div class="h-full flex flex-col items-center justify-center text-center px-4 py-10">
                <div class="w-16 h-16 bg-amber-50 text-amber-800 rounded-full flex items-center justify-center mb-5 border-2 border-amber-200">
                    <svg class="w-8 h-8" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="text-lg font-extrabold text-[#111111] mb-2">Menunggu Konfirmasi Dokter</h2>
                <p class="text-sm text-[#4A4A48] max-w-md leading-relaxed">
                    Jadwal konsultasi Anda pada <strong class="text-[#111111]"><?= format_tanggal_id($appointment['appointment_date']) ?></strong> pukul <strong class="font-mono-data text-[#111111]"><?= format_waktu_wib($appointment['time_slot']) ?></strong> telah dikirimkan ke dokter.
                </p>
                <span class="mt-6 inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-[#EBE7E1] text-[#4A4A48]">
                    Halaman diperbarui otomatis...
                </span>
            </div>
        <?php else: ?>
            <div class="flex justify-center">
                <span class="font-mono-data text-xs text-[#5C5B57] bg-[#FFFFFF] px-4 py-1.5 rounded-full border border-[#D3CEC6]">
                    Konsultasi &bull; <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
                </span>
            </div>

            <?php if (empty($messages)): ?>
                <div id="no-messages" class="text-center py-10">
                    <p class="text-xs text-[#5C5B57]">Belum ada pesan. Silakan mulai percakapan dengan dokter Anda.</p>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $attPath = $msg['attachment_path'] ?? '';
                    $isDoc = $attPath && preg_match('/\.(pdf|doc|docx)$/i', $attPath);
                ?>
                    <?php if ($msg['sender_id'] == session()->get('user_id')): ?>
                        <div class="flex justify-end message-item" data-id="<?= (int) $msg['id'] ?>">
                            <div class="bg-[#003E7E] rounded-[20px] rounded-tr-sm px-4 py-3 max-w-[82%] shadow-sm">
                                <?php if ($attPath): ?>
                                    <?php if ($isDoc): ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-white/15 hover:bg-white/25 text-white px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold transition-colors">
                                            <svg class="w-4 h-4 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            <span class="truncate">Buka Dokumen Lampiran</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                            <img src="<?= base_url($attPath) ?>" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]">
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!empty($msg['message'])): ?>
                                    <p class="text-white text-sm leading-relaxed"><?= esc($msg['message']) ?></p>
                                <?php endif; ?>
                                <span class="font-mono-data text-[11px] text-[#D9E7F6] mt-1.5 block text-right"><?= format_waktu_wib($msg['created_at']) ?> &#10003;</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex justify-start items-end space-x-2 message-item" data-id="<?= (int) $msg['id'] ?>">
                            <div class="bg-[#FFFFFF] rounded-[20px] rounded-tl-sm px-4 py-3 max-w-[82%] shadow-sm border border-[#E7E2DA]">
                                <?php if ($attPath): ?>
                                    <?php if ($isDoc): ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E] px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold transition-colors">
                                            <svg class="w-4 h-4 flex-shrink-0" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                            <span class="truncate">Buka Dokumen Lampiran</span>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url($attPath) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                            <img src="<?= base_url($attPath) ?>" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]">
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!empty($msg['message'])): ?>
                                    <p class="text-[#111111] text-sm leading-relaxed"><?= esc($msg['message']) ?></p>
                                <?php endif; ?>
                                <span class="font-mono-data text-[11px] text-[#5C5B57] mt-1.5 block"><?= format_waktu_wib($msg['created_at']) ?></span>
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
            <div id="attachment-preview-bar" class="hidden mb-2.5 px-3.5 py-2 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[14px] flex items-center justify-between">
                <span id="attachment-preview-name" class="text-xs font-semibold text-[#111111] truncate"></span>
                <button type="button" id="clear-attachment-btn" class="ml-2 text-xs font-bold text-[#B91C1C] hover:underline flex-shrink-0">Hapus</button>
            </div>
            <div class="flex items-center gap-2.5">
                <label for="chat-attachment" aria-label="Lampirkan foto atau PDF maksimal 5 MB" title="Lampirkan Foto / PDF (Maks 5MB)"
                    class="w-11 h-11 bg-[#F5F1EC] border border-[#D3CEC6] rounded-full flex items-center justify-center cursor-pointer hover:bg-[#EBE7E1] transition-colors flex-shrink-0 text-[#4A4A48]">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                    </svg>
                </label>
                <input type="file" id="chat-attachment" class="sr-only" accept="image/jpeg,image/png,image/webp,.pdf">
                <label for="chat-input" class="sr-only">Ketik pesan untuk dokter</label>
                <input id="chat-input" type="text" placeholder="Ketik pesan atau lampirkan file..."
                    class="flex-1 min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-full px-4 py-2.5 text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF]">
                <button type="button" id="send-btn" aria-label="Kirim pesan"
                    class="w-11 h-11 bg-[#003E7E] rounded-full flex items-center justify-center hover:bg-[#002855] transition-colors flex-shrink-0 shadow-sm text-white">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                </button>
            </div>
        <?php else: ?>
            <p class="text-center text-xs text-[#4A4A48] font-semibold bg-[#F5F1EC] py-2.5 rounded-[14px]">Sesi konsultasi telah berakhir.</p>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    var consultationId = "<?= $consultation['id'] ?? '' ?>";
    var currentUserId = "<?= session()->get('user_id') ?>";
    var lastId = 0;

    $('.message-item').each(function() {
        var id = parseInt($(this).data('id'), 10);
        if (id > lastId) lastId = id;
    });

    function scrollToBottom() {
        var el = $('#chat-messages')[0];
        if (el) el.scrollTop = el.scrollHeight;
    }

    function formatWibTime(isoStr) {
        var d = new Date(String(isoStr).replace(' ', 'T'));
        if (isNaN(d.getTime())) return '';
        var hh = String(d.getHours()).padStart(2, '0');
        var mm = String(d.getMinutes()).padStart(2, '0');
        return hh + ':' + mm + ' WIB';
    }

    function appendMessage(msg) {
        $('#no-messages').remove();
        if ($(`.message-item[data-id="${msg.id}"]`).length > 0) return;

        var isMe = (msg.sender_id == currentUserId);
        var time = formatWibTime(msg.created_at);
        var isDoc = msg.attachment_path && /\.(pdf|doc|docx)$/i.test(msg.attachment_path);
        var attHtml = '';
        if (msg.attachment_path) {
            if (isDoc) {
                attHtml = `<a href="<?= base_url() ?>${msg.attachment_path}" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 ${isMe ? 'bg-white/15 text-white' : 'bg-[#F5F1EC] text-[#003E7E]'} px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold"><span class="truncate">Buka Dokumen Lampiran</span></a>`;
            } else {
                attHtml = `<a href="<?= base_url() ?>${msg.attachment_path}" target="_blank" rel="noopener noreferrer" class="block mb-2"><img src="<?= base_url() ?>${msg.attachment_path}" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]"></a>`;
            }
        }

        var safeText = msg.message ? $('<div>').text(msg.message).html() : '';
        var html = isMe
            ? `<div class="flex justify-end message-item" data-id="${msg.id}"><div class="bg-[#003E7E] rounded-[20px] rounded-tr-sm px-4 py-3 max-w-[82%] shadow-sm">${attHtml}${safeText ? '<p class="text-white text-sm leading-relaxed">' + safeText + '</p>' : ''}<span class="font-mono-data text-[11px] text-[#D9E7F6] mt-1.5 block text-right">${time} &#10003;</span></div></div>`
            : `<div class="flex justify-start items-end space-x-2 message-item" data-id="${msg.id}"><div class="bg-[#FFFFFF] rounded-[20px] rounded-tl-sm px-4 py-3 max-w-[82%] shadow-sm border border-[#E7E2DA]">${attHtml}${safeText ? '<p class="text-[#111111] text-sm leading-relaxed">' + safeText + '</p>' : ''}<span class="font-mono-data text-[11px] text-[#5C5B57] mt-1.5 block">${time}</span></div></div>`;

        $('#chat-messages').append(html);
        if (parseInt(msg.id, 10) > lastId) lastId = parseInt(msg.id, 10);
        scrollToBottom();
    }

    function sendMessage() {
        var text = $('#chat-input').val().trim();
        var fileInput = document.getElementById('chat-attachment');
        var file = fileInput ? fileInput.files[0] : null;
        if ((!text && !file) || !consultationId) return;

        $('#send-btn').prop('disabled', true).addClass('opacity-50');
        var formData = new FormData();
        formData.append('consultation_id', consultationId);
        if (text) formData.append('message', text);
        if (file) formData.append('attachment', file);

        $.ajax({
            url: "<?= base_url('chat/send') ?>",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    $('#chat-input').val('');
                    if (fileInput) fileInput.value = '';
                    $('#attachment-preview-bar').addClass('hidden');
                    fetchUpdates();
                } else {
                    Toast.fire({ icon: 'error', title: response.message });
                }
            },
            complete: function() {
                $('#send-btn').prop('disabled', false).removeClass('opacity-50');
            }
        });
    }

    function fetchUpdates() {
        if (!consultationId) return;
        $.ajax({
            url: "<?= base_url('chat/updates') ?>",
            method: "GET",
            cache: false,
            data: { consultation_id: consultationId, last_id: lastId },
            success: function(messages) {
                if (messages && messages.length > 0) messages.forEach(appendMessage);
            }
        });
    }

    $('#chat-attachment').on('change', function() {
        if (this.files && this.files.length > 0) {
            $('#attachment-preview-name').text(this.files[0].name);
            $('#attachment-preview-bar').removeClass('hidden');
        } else {
            $('#attachment-preview-bar').addClass('hidden');
        }
    });
    $('#clear-attachment-btn').on('click', function() {
        $('#chat-attachment').val('');
        $('#attachment-preview-bar').addClass('hidden');
    });

    $('#send-btn').on('click', sendMessage);
    $('#chat-input').on('keypress', function(e) { if (e.which === 13) sendMessage(); });

    <?php if ($appointment['status'] === 'pending'): ?>
    setInterval(function() { window.location.reload(); }, 4000);
    <?php else: ?>
    setInterval(fetchUpdates, 3000);
    <?php endif; ?>

    scrollToBottom();
});
</script>
<?= $this->endSection() ?>
