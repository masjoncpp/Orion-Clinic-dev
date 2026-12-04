<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div id="chat-screen" class="flex flex-col h-full w-full bg-[#F5F1EC] flex-1 relative fade-in">
    <!-- Chat Header -->
    <header class="bg-[#FFFFFF] px-4 py-3 border-b border-[#D3CEC6] flex items-center justify-between sticky top-0 z-10">
        <div class="flex items-center min-w-0">
            <a href="<?= base_url('doctor/consultation') ?>" aria-label="Kembali ke Jadwal Konsultasi"
                class="w-11 h-11 -ml-1.5 rounded-[14px] hover:bg-[#F5F1EC] transition-colors mr-2 flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-[#4A4A48]" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="w-10 h-10 <?= ($appointment['gender'] ?? '') === 'female' ? 'bg-pink-50 text-pink-700' : 'bg-[#EDF4FC] text-[#003E7E]' ?> rounded-full flex items-center justify-center mr-3 font-extrabold text-sm flex-shrink-0">
                <?= esc(mb_strtoupper(mb_substr($appointment['patient_name'], 0, 1))) ?>
            </div>
            <div class="min-w-0">
                <h1 class="font-extrabold text-[#111111] text-sm truncate"><?= esc($appointment['patient_name']) ?></h1>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 bg-emerald-600 rounded-full" aria-hidden="true"></span>
                    <span class="text-xs font-medium text-[#4A4A48]">Pasien</span>
                </div>
            </div>
        </div>

        <div class="flex items-center relative" id="action-menu-container">
            <button type="button" id="action-menu-btn" aria-label="Buka menu tindakan medis" aria-expanded="false" aria-controls="action-menu"
                onclick="toggleActionMenu()"
                class="w-11 h-11 bg-[#F5F1EC] rounded-full hover:bg-[#EBE7E1] transition-colors text-[#111111] flex items-center justify-center">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                </svg>
            </button>

            <div id="action-menu" role="menu" class="hidden absolute top-12 right-0 w-52 rounded-[16px] shadow-xl bg-[#FFFFFF] border border-[#D3CEC6] z-50 overflow-hidden divide-y divide-[#E7E2DA]">
                <div class="p-1.5">
                    <a role="menuitem" href="<?= base_url('doctor/patient_profile/' . (int) $appointment['patient_id']) ?>?back_to=chat&id=<?= (int) $appointment['id'] ?>"
                        class="w-full min-h-[42px] text-left flex items-center px-3.5 py-2 text-sm font-semibold text-[#111111] hover:bg-[#EDF4FC] hover:text-[#003E7E] rounded-[10px] transition-colors">
                        <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Rekam Medis
                    </a>
                    <?php if ($consultation && $consultation['status'] === 'active'): ?>
                        <a role="menuitem" href="<?= base_url('doctor/prescription_form?id=' . (int) $appointment['id']) ?>"
                            class="w-full min-h-[42px] text-left flex items-center px-3.5 py-2 text-sm font-semibold text-[#111111] hover:bg-emerald-50 hover:text-emerald-800 rounded-[10px] transition-colors">
                            <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h6a2 2 0 012 2v2"/></svg>
                            Buat Resep
                        </a>
                    <?php endif; ?>
                </div>
                <?php if ($consultation && $consultation['status'] === 'active'): ?>
                <div class="p-1.5">
                    <button type="button" role="menuitem" onclick="openEndModal()"
                        class="w-full min-h-[42px] text-left flex items-center px-3.5 py-2 text-sm font-bold text-[#B91C1C] hover:bg-red-50 rounded-[10px] transition-colors">
                        <svg class="mr-3 h-4 w-4" aria-hidden="true" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Akhiri Konsultasi
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Chat Messages -->
    <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 pb-6" aria-live="polite">
        <div class="flex justify-center">
            <span class="font-mono-data text-xs text-[#5C5B57] bg-[#FFFFFF] px-4 py-1.5 rounded-full border border-[#D3CEC6]">
                Konsultasi &bull; <?= format_tanggal_id($appointment['appointment_date']) ?>, <?= format_waktu_wib($appointment['time_slot']) ?>
            </span>
        </div>

        <?php if (empty($messages)): ?>
            <div id="no-messages" class="text-center py-10">
                <p class="text-xs text-[#5C5B57]">Belum ada pesan dari pasien.</p>
            </div>
        <?php else: ?>
            <?php foreach ($messages as $msg):
                $ext = !empty($msg['attachment_path']) ? strtolower(pathinfo($msg['attachment_path'], PATHINFO_EXTENSION)) : '';
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
            ?>
                <?php if ($msg['sender_id'] == session()->get('user_id')): ?>
                    <div class="flex justify-end message-item" data-id="<?= (int) $msg['id'] ?>">
                        <div class="bg-[#003E7E] rounded-[20px] rounded-tr-sm px-4 py-3 max-w-[82%] shadow-sm">
                            <?php if (!empty($msg['attachment_path'])): ?>
                                <?php if ($isImage): ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                        <img src="<?= base_url($msg['attachment_path']) ?>" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-white/15 hover:bg-white/25 text-white px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold">
                                        <span class="truncate"><?= esc(basename($msg['attachment_path'])) ?></span>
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
                    <div class="flex justify-start message-item" data-id="<?= (int) $msg['id'] ?>">
                        <div class="bg-[#FFFFFF] rounded-[20px] rounded-tl-sm px-4 py-3 max-w-[82%] shadow-sm border border-[#E7E2DA]">
                            <?php if (!empty($msg['attachment_path'])): ?>
                                <?php if ($isImage): ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="block mb-2">
                                        <img src="<?= base_url($msg['attachment_path']) ?>" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url($msg['attachment_path']) ?>" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E] px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold">
                                        <span class="truncate"><?= esc(basename($msg['attachment_path'])) ?></span>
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
    </div>

    <!-- Chat Input -->
    <div class="bg-[#FFFFFF] px-4 py-3 border-t border-[#D3CEC6] flex-shrink-0 z-20">
        <?php if ($consultation && $consultation['status'] === 'active'): ?>
            <div id="attachment-preview-bar" class="hidden mb-2.5 px-3.5 py-2 bg-[#F5F1EC] border border-[#D3CEC6] rounded-[14px] flex items-center justify-between">
                <span id="attachment-preview-name" class="text-xs font-bold text-[#111111] truncate"></span>
                <button type="button" id="clear-attachment-btn" aria-label="Hapus lampiran" class="ml-2 text-xs font-bold text-[#B91C1C] hover:underline flex-shrink-0">Hapus</button>
            </div>
            <div class="flex items-center gap-2.5">
                <label for="chat-attachment" aria-label="Lampirkan gambar atau PDF maksimal 5 MB" title="Lampirkan Gambar atau PDF"
                    class="w-11 h-11 bg-[#F5F1EC] border border-[#D3CEC6] rounded-full flex items-center justify-center cursor-pointer hover:bg-[#EBE7E1] transition-colors flex-shrink-0 text-[#4A4A48]">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                </label>
                <input type="file" id="chat-attachment" class="sr-only" accept="image/jpeg,image/png,image/webp,.pdf">
                <label for="chat-input" class="sr-only">Ketik balasan untuk pasien</label>
                <input id="chat-input" type="text" placeholder="Ketik balasan untuk pasien..."
                    class="flex-1 min-h-[44px] px-4 py-2.5 bg-[#F9F8F6] border border-[#D3CEC6] rounded-full text-sm text-[#111111] placeholder:text-[#5C5B57] focus:bg-[#FFFFFF]">
                <button type="button" id="send-btn" aria-label="Kirim pesan"
                    class="w-11 h-11 bg-[#003E7E] rounded-full text-white hover:bg-[#002855] transition-colors flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </button>
            </div>
        <?php else: ?>
            <p class="text-center text-xs text-[#4A4A48] font-semibold bg-[#F5F1EC] py-2.5 rounded-[14px]">Sesi konsultasi telah berakhir.</p>
        <?php endif; ?>
    </div>
</div>

<!-- End Consultation Modal -->
<div id="end-consultation-modal" role="dialog" aria-modal="true" aria-labelledby="end-modal-title"
     class="hidden fixed inset-0 z-50 flex items-center justify-center bg-[#001A38]/50 backdrop-blur-sm p-4">
    <div class="bg-[#FFFFFF] rounded-[24px] shadow-2xl border border-[#D3CEC6] w-full max-w-md mx-auto overflow-hidden flex flex-col max-h-[90vh]">
        <div class="p-4 border-b border-[#E7E2DA] flex items-center justify-between">
            <h2 id="end-modal-title" class="text-base font-extrabold text-[#111111]">Akhiri Konsultasi</h2>
            <button type="button" onclick="closeEndModal()" aria-label="Tutup dialog akhiri konsultasi" class="w-10 h-10 rounded-full hover:bg-[#F5F1EC] flex items-center justify-center text-[#4A4A48]">
                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="<?= base_url('doctor/end_consultation') ?>" method="POST" class="flex flex-col flex-1 overflow-hidden m-0">
            <?= csrf_field() ?>
            <div class="p-4 overflow-y-auto space-y-4">
                <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">

                <div>
                    <label for="end-diagnosis" class="block text-xs font-bold text-[#111111] mb-1.5">Diagnosis <span class="text-red-600">*</span></label>
                    <input type="text" id="end-diagnosis" name="diagnosis" required class="w-full min-h-[44px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm">
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label for="end-bp" class="block text-xs font-bold text-[#111111] mb-1">Tekanan Darah</label>
                        <input type="text" id="end-bp" name="blood_pressure" placeholder="120/80" class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label for="end-weight" class="block text-xs font-bold text-[#111111] mb-1">Berat (kg)</label>
                        <input type="number" id="end-weight" step="0.1" name="weight" placeholder="65" class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label for="end-height" class="block text-xs font-bold text-[#111111] mb-1">Tinggi (cm)</label>
                        <input type="number" id="end-height" step="0.1" name="height" placeholder="170" class="w-full min-h-[42px] bg-[#F9F8F6] border border-[#D3CEC6] rounded-[12px] px-3 py-2 text-xs">
                    </div>
                </div>

                <div>
                    <label for="end-notes" class="block text-xs font-bold text-[#111111] mb-1.5">Catatan Dokter</label>
                    <textarea id="end-notes" name="doctor_notes" rows="3" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm"></textarea>
                </div>

                <div>
                    <label for="end-followup" class="block text-xs font-bold text-[#111111] mb-1.5">Tindak Lanjut</label>
                    <textarea id="end-followup" name="follow_up" rows="2" placeholder="Contoh: Kontrol 1 minggu lagi" class="w-full bg-[#F9F8F6] border border-[#D3CEC6] rounded-[14px] px-4 py-2.5 text-sm"></textarea>
                </div>
            </div>
            <div class="p-4 border-t border-[#E7E2DA] flex gap-3">
                <button type="button" onclick="closeEndModal()" class="flex-1 min-h-[44px] py-2.5 px-4 bg-[#F5F1EC] text-[#111111] border border-[#D3CEC6] rounded-[14px] font-bold text-sm hover:bg-[#EBE7E1]">Batal</button>
                <button type="submit" class="flex-1 min-h-[44px] py-2.5 px-4 bg-[#DC2626] text-white rounded-[14px] font-bold text-sm hover:bg-[#B91C1C]">Simpan &amp; Akhiri</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleActionMenu() {
    const menu = document.getElementById('action-menu');
    const btn = document.getElementById('action-menu-btn');
    const willOpen = menu.classList.contains('hidden');
    menu.classList.toggle('hidden');
    if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
}
function openEndModal() {
    document.getElementById('action-menu').classList.add('hidden');
    document.getElementById('action-menu-btn')?.setAttribute('aria-expanded', 'false');
    document.getElementById('end-consultation-modal').classList.remove('hidden');
    document.getElementById('end-diagnosis')?.focus();
}
function closeEndModal() {
    document.getElementById('end-consultation-modal').classList.add('hidden');
}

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
        return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0') + ' WIB';
    }

    function renderAttachmentHtml(path, isMe) {
        if (!path) return '';
        var ext = path.split('.').pop().toLowerCase();
        var isImg = ['jpg', 'jpeg', 'png', 'gif', 'webp'].indexOf(ext) !== -1;
        var fullUrl = "<?= base_url() ?>" + path;
        if (isImg) {
            return `<a href="${fullUrl}" target="_blank" rel="noopener noreferrer" class="block mb-2"><img src="${fullUrl}" alt="Lampiran gambar" class="max-w-full max-h-60 object-cover rounded-[12px]"></a>`;
        }
        var fileName = path.split('/').pop();
        var cls = isMe ? 'bg-white/15 hover:bg-white/25 text-white' : 'bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#003E7E]';
        return `<a href="${fullUrl}" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 ${cls} px-3 py-2 rounded-[12px] mb-2 text-xs font-semibold"><span class="truncate">${$('<div>').text(fileName).html()}</span></a>`;
    }

    function appendMessage(msg) {
        $('#no-messages').remove();
        if ($(`.message-item[data-id="${msg.id}"]`).length > 0) return;

        var isMe = (msg.sender_id == currentUserId);
        var time = formatWibTime(msg.created_at);
        var attachmentHtml = renderAttachmentHtml(msg.attachment_path, isMe);
        var safeText = msg.message ? $('<div>').text(msg.message).html() : '';

        var html = isMe
            ? `<div class="flex justify-end message-item" data-id="${msg.id}"><div class="bg-[#003E7E] rounded-[20px] rounded-tr-sm px-4 py-3 max-w-[82%] shadow-sm">${attachmentHtml}${safeText ? '<p class="text-white text-sm leading-relaxed">' + safeText + '</p>' : ''}<span class="font-mono-data text-[11px] text-[#D9E7F6] mt-1.5 block text-right">${time} &#10003;</span></div></div>`
            : `<div class="flex justify-start message-item" data-id="${msg.id}"><div class="bg-[#FFFFFF] rounded-[20px] rounded-tl-sm px-4 py-3 max-w-[82%] shadow-sm border border-[#E7E2DA]">${attachmentHtml}${safeText ? '<p class="text-[#111111] text-sm leading-relaxed">' + safeText + '</p>' : ''}<span class="font-mono-data text-[11px] text-[#5C5B57] mt-1.5 block">${time}</span></div></div>`;

        $('#chat-messages').append(html);
        if (parseInt(msg.id, 10) > lastId) lastId = parseInt(msg.id, 10);
        scrollToBottom();
    }

    $('#chat-attachment').on('change', function() {
        var file = this.files && this.files[0];
        if (file) {
            $('#attachment-preview-name').text(file.name);
            $('#attachment-preview-bar').removeClass('hidden');
        } else {
            $('#attachment-preview-bar').addClass('hidden');
        }
    });
    $('#clear-attachment-btn').on('click', function() {
        $('#chat-attachment').val('');
        $('#attachment-preview-bar').addClass('hidden');
    });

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

    $('#send-btn').on('click', sendMessage);
    $('#chat-input').on('keypress', function(e) { if (e.which === 13) sendMessage(); });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('#action-menu-container').length) {
            $('#action-menu').addClass('hidden');
            $('#action-menu-btn').attr('aria-expanded', 'false');
        }
    });
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape') {
            $('#action-menu').addClass('hidden');
            $('#action-menu-btn').attr('aria-expanded', 'false');
            closeEndModal();
        }
    });

    setInterval(fetchUpdates, 3000);
    scrollToBottom();
});
</script>
<?= $this->endSection() ?>
