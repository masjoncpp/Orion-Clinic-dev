// Orion Clinic client-side utilities (vanilla JS, zero external dependencies)
(function () {
    'use strict';

    window.orionTrapFocus = function (container, event) {
        if (!event || event.key !== 'Tab' || !container) return;
        var focusable = container.querySelectorAll(
            'a[href], button:not([disabled]), textarea:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        if (!focusable.length) return;
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (event.shiftKey) {
            if (document.activeElement === first || !container.contains(document.activeElement)) {
                event.preventDefault();
                last.focus();
            }
        } else {
            if (document.activeElement === last || !container.contains(document.activeElement)) {
                event.preventDefault();
                first.focus();
            }
        }
    };
})();
