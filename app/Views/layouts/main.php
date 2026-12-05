<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Orion Clinic') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/tailwind.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
</head>
<body class="h-full bg-[#F5F1EC] text-[#111111]">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <div id="app" class="h-full w-full flex overflow-hidden">
        <?php if (!isset($hide_sidebar)): ?>
            <?= $this->include('components/sidebar') ?>
        <?php endif; ?>
        <main id="main-content" class="flex-1 flex flex-col min-h-0 min-w-0 overflow-hidden relative">
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <!-- Accessible Confirmation Dialog (works offline) -->
    <div id="orion-confirm-modal" role="alertdialog" aria-modal="true" aria-labelledby="orion-confirm-title" aria-describedby="orion-confirm-desc"
         class="fixed inset-0 z-[100] hidden flex items-end sm:items-center justify-center sm:p-4 bg-[#001A38]/55">
        <div class="bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] border border-[#D3CEC6] shadow-2xl w-full max-w-md p-6 slide-up-fast">
            <div class="flex items-start gap-3.5 mb-4">
                <div id="orion-confirm-icon" class="w-11 h-11 rounded-[12px] bg-amber-50 text-amber-800 border border-amber-200 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h2 id="orion-confirm-title" class="text-base font-extrabold text-[#111111]">Konfirmasi Aksi</h2>
                    <p id="orion-confirm-desc" class="text-sm text-[#4A4A48] mt-1 leading-relaxed">Apakah Anda yakin ingin melanjutkan?</p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2.5 mt-6">
                <button type="button" id="orion-confirm-cancel"
                    class="min-h-[44px] px-4 py-2.5 rounded-[16px] bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#111111] border border-[#D3CEC6] text-sm font-semibold transition-colors">
                    Batal
                </button>
                <button type="button" id="orion-confirm-ok"
                    class="min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white text-sm font-bold transition-colors shadow-sm">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <!-- Accessible Info Dialog -->
    <div id="orion-info-modal" role="dialog" aria-modal="true" aria-labelledby="orion-info-title"
         class="fixed inset-0 z-[100] hidden flex items-end sm:items-center justify-center sm:p-4 bg-[#001A38]/55">
        <div class="bg-[#FFFFFF] rounded-t-[28px] sm:rounded-[24px] border border-[#D3CEC6] shadow-2xl w-full max-w-md p-6 slide-up-fast">
            <div class="flex items-center justify-between mb-3 gap-2">
                <h2 id="orion-info-title" class="text-base font-extrabold text-[#111111]">Informasi</h2>
                <button type="button" id="orion-info-x" aria-label="Tutup dialog"
                    class="w-11 h-11 rounded-full bg-[#F5F1EC] hover:bg-[#EBE7E1] text-[#4A4A48] flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div id="orion-info-body" class="text-sm text-[#4A4A48] leading-relaxed"></div>
            <div class="mt-5 flex justify-end">
                <button type="button" id="orion-info-close"
                    class="min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white text-sm font-bold transition-colors">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Accessible Toast Container -->
    <div id="orion-toast-region" aria-live="polite" aria-atomic="true"
         class="fixed top-4 right-4 z-[95] flex flex-col gap-2 max-w-sm w-[calc(100%-2rem)] pointer-events-none"></div>

    <script src="<?= base_url('script.js') ?>"></script>
    <script>
        window.ORION_CSRF = {
            name: <?= json_encode(csrf_token()) ?>,
            hash: <?= json_encode(csrf_hash()) ?>
        };

        (function() {
            window.orionToast = function(opts) {
                var type = opts.icon || 'info';
                var title = opts.title || '';
                if (!title) return;

                var palette = {
                    success: 'bg-[#FFFFFF] border-emerald-300 text-emerald-900',
                    error:   'bg-[#FFFFFF] border-red-300 text-red-900',
                    info:    'bg-[#FFFFFF] border-[#BFDBFE] text-[#003E7E]',
                    warning: 'bg-[#FFFFFF] border-amber-300 text-amber-900'
                };
                var dotColor = {
                    success: 'bg-emerald-600',
                    error:   'bg-red-600',
                    info:    'bg-[#003E7E]',
                    warning: 'bg-amber-600'
                };

                var container = document.getElementById('orion-toast-region');
                if (!container) return;

                var toast = document.createElement('div');
                toast.className = 'pointer-events-auto flex items-center gap-3 pl-4 pr-2 py-2.5 rounded-[16px] border shadow-lg text-sm font-semibold transition-all ' + (palette[type] || palette.info);
                toast.setAttribute('role', type === 'error' ? 'alert' : 'status');

                var dot = document.createElement('span');
                dot.className = 'w-2.5 h-2.5 rounded-full flex-shrink-0 ' + (dotColor[type] || dotColor.info);
                dot.setAttribute('aria-hidden', 'true');

                var text = document.createElement('span');
                text.className = 'flex-1 leading-snug py-1';
                text.textContent = title;

                var closeBtn = document.createElement('button');
                closeBtn.type = 'button';
                closeBtn.className = 'min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-[#5C5B57] hover:text-[#111111] hover:bg-[#F5F1EC] rounded-[12px] flex-shrink-0';
                closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
                closeBtn.innerHTML = '<svg class="w-4 h-4" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
                closeBtn.addEventListener('click', function() { toast.remove(); });

                toast.appendChild(dot);
                toast.appendChild(text);
                toast.appendChild(closeBtn);
                container.appendChild(toast);

                setTimeout(function() {
                    toast.style.opacity = '0';
                    setTimeout(function() { toast.remove(); }, 220);
                }, opts.timer || 4500);
            };

            window.Toast = {
                fire: function(opts) { window.orionToast(opts); }
            };

            var confirmModal = document.getElementById('orion-confirm-modal');
            var confirmTitle = document.getElementById('orion-confirm-title');
            var confirmDesc  = document.getElementById('orion-confirm-desc');
            var confirmIcon  = document.getElementById('orion-confirm-icon');
            var confirmOk    = document.getElementById('orion-confirm-ok');
            var confirmCancel = document.getElementById('orion-confirm-cancel');
            var activeConfirmCallback = null;
            var activeCancelCallback = null;
            var lastFocusedBeforeConfirm = null;

            function closeConfirmModal(didConfirm) {
                if (!confirmModal || confirmModal.classList.contains('hidden')) return;
                confirmModal.classList.add('hidden');
                var cancelCb = activeCancelCallback;
                activeConfirmCallback = null;
                activeCancelCallback = null;
                if (!didConfirm && typeof cancelCb === 'function') {
                    cancelCb();
                }
                if (lastFocusedBeforeConfirm && typeof lastFocusedBeforeConfirm.focus === 'function') {
                    lastFocusedBeforeConfirm.focus();
                }
            }

            window.orionConfirm = function(options, onConfirm, onCancel) {
                lastFocusedBeforeConfirm = document.activeElement;
                confirmTitle.textContent = options.title || 'Konfirmasi';
                confirmDesc.textContent = options.text || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                confirmOk.textContent = options.confirmText || 'Ya, Lanjutkan';
                confirmCancel.textContent = options.cancelText || 'Batal';

                if (options.danger) {
                    confirmOk.className = 'min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#DC2626] hover:bg-[#B91C1C] text-white text-sm font-bold transition-colors shadow-sm';
                    confirmIcon.className = 'w-11 h-11 rounded-[12px] bg-red-50 text-red-700 border border-red-200 flex items-center justify-center flex-shrink-0';
                } else {
                    confirmOk.className = 'min-h-[44px] px-5 py-2.5 rounded-[16px] bg-[#003E7E] hover:bg-[#002855] text-white text-sm font-bold transition-colors shadow-sm';
                    confirmIcon.className = 'w-11 h-11 rounded-[12px] bg-[#EDF4FC] text-[#003E7E] border border-[#BFDBFE] flex items-center justify-center flex-shrink-0';
                }

                activeConfirmCallback = onConfirm;
                activeCancelCallback = onCancel || null;
                confirmModal.classList.remove('hidden');
                confirmCancel.focus();
            };

            if (confirmCancel) confirmCancel.addEventListener('click', function() { closeConfirmModal(false); });
            if (confirmOk) confirmOk.addEventListener('click', function() {
                var cb = activeConfirmCallback;
                closeConfirmModal(true);
                if (typeof cb === 'function') cb();
            });
            if (confirmModal) confirmModal.addEventListener('click', function(e) {
                if (e.target === confirmModal) closeConfirmModal(false);
            });

            var infoModal = document.getElementById('orion-info-modal');
            var infoTitle = document.getElementById('orion-info-title');
            var infoBody  = document.getElementById('orion-info-body');
            var infoClose = document.getElementById('orion-info-close');
            var infoX     = document.getElementById('orion-info-x');
            var lastFocusedBeforeInfo = null;

            function closeInfoModal() {
                if (!infoModal || infoModal.classList.contains('hidden')) return;
                infoModal.classList.add('hidden');
                if (lastFocusedBeforeInfo && typeof lastFocusedBeforeInfo.focus === 'function') {
                    lastFocusedBeforeInfo.focus();
                }
            }

            window.orionInfo = function(title, bodyHtml, isPlainText) {
                lastFocusedBeforeInfo = document.activeElement;
                infoTitle.textContent = title || 'Informasi';
                if (isPlainText) {
                    infoBody.textContent = bodyHtml || '';
                } else {
                    infoBody.innerHTML = bodyHtml || '';
                }
                infoModal.classList.remove('hidden');
                infoClose.focus();
            };

            if (infoClose) infoClose.addEventListener('click', closeInfoModal);
            if (infoX) infoX.addEventListener('click', closeInfoModal);
            if (infoModal) infoModal.addEventListener('click', function(e) {
                if (e.target === infoModal) closeInfoModal();
            });

            document.addEventListener('keydown', function(e) {
                if (confirmModal && !confirmModal.classList.contains('hidden')) {
                    if (e.key === 'Escape') {
                        closeConfirmModal(false);
                    } else if (window.orionTrapFocus) {
                        window.orionTrapFocus(confirmModal, e);
                    }
                    return;
                }
                if (infoModal && !infoModal.classList.contains('hidden')) {
                    if (e.key === 'Escape') {
                        closeInfoModal();
                    } else if (window.orionTrapFocus) {
                        window.orionTrapFocus(infoModal, e);
                    }
                }
            });
        })();

        <?php if (empty($suppress_flash_toast)): ?>
            <?php if (session()->getFlashdata('success')): ?>
            orionToast({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?> });
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
            orionToast({ icon: 'error', title: <?= json_encode(session()->getFlashdata('error')) ?>, timer: 5500 });
            <?php endif; ?>

            <?php if (session()->getFlashdata('info')): ?>
            orionToast({ icon: 'info', title: <?= json_encode(session()->getFlashdata('info')) ?>, timer: 6000 });
            <?php endif; ?>
        <?php endif; ?>

        document.addEventListener('DOMContentLoaded', function() {
            var csrfName = window.ORION_CSRF.name;
            var csrfHash = window.ORION_CSRF.hash;
            document.querySelectorAll('form').forEach(function(form) {
                if ((form.getAttribute('method') || '').toUpperCase() === 'POST' && !form.querySelector('input[name="' + csrfName + '"]')) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = csrfName;
                    input.value = csrfHash;
                    form.prepend(input);
                }
            });

            var currentPath = window.location.pathname.replace(/\/$/, '') || '/';
            var routeAliases = {
                '/patient/historyDetail': '/patient/history',
                '/patient/edit_profile': '/patient/profile',
                '/patient/payment': '/patient/payments',
                '/patient/invoice': '/patient/payments',
                '/doctor/historyDetail': '/doctor/consultation',
                '/doctor/prescription_form': '/doctor/consultation',
                '/doctor/patientHistory': '/doctor/patients'
            };
            var normalizedPath = routeAliases[currentPath] || currentPath;
            if (normalizedPath.indexOf('/admin/patients/detail') === 0) {
                normalizedPath = '/admin/patients';
            } else if (normalizedPath.indexOf('/doctor/patient_profile') === 0) {
                normalizedPath = '/doctor/patients';
            }

            document.querySelectorAll('.nav-item[href], aside nav a[href], #mobile-role-drawer nav a[href]').forEach(function(link) {
                try {
                    var targetPath = new URL(link.href, window.location.origin).pathname.replace(/\/$/, '') || '/';
                    if (targetPath === normalizedPath) {
                        link.classList.add('active');
                        link.setAttribute('aria-current', 'page');
                    }
                } catch (e) {}
            });
        });
    </script>
</body>
</html>
