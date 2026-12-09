/**
 * Формы с подтверждением через SweetAlert2.
 * Формы с атрибутом data-swal-confirm показывают диалог подтверждения вместо native confirm().
 */
(function() {
    var sweetAlertPromise;

    function loadSweetAlert() {
        if (typeof Swal !== 'undefined') return Promise.resolve();
        if (sweetAlertPromise) return sweetAlertPromise;

        sweetAlertPromise = new Promise(function(resolve, reject) {
            var script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js';
            script.async = true;
            script.onload = function() {
                if (typeof Swal !== 'undefined') resolve();
                else reject(new Error('SweetAlert2 did not initialize.'));
            };
            script.onerror = function() {
                reject(new Error('SweetAlert2 failed to load.'));
            };
            document.head.appendChild(script);
        });

        return sweetAlertPromise;
    }

    window.loadLkSweetAlert = loadSweetAlert;

    function getConfirmConfig() {
        var palette = typeof window.getLkSwalThemePalette === 'function' ? window.getLkSwalThemePalette() : null;
        var isDark = typeof window.isLkDarkTheme === 'function'
            ? window.isLkDarkTheme()
            : document.body.classList.contains('nk-shell')
                || !!(document.getElementById('app-container') && document.getElementById('app-container').classList.contains('theme-dark'));
        var accent = palette ? palette.accent : (isDark ? '#C5FF41' : '#4B7B5B');
        return isDark
            ? { customClass: { popup: 'swal-lk-theme', confirmButton: 'swal-lk-btn-confirm' }, background: '#191919', color: '#ECEEF2', confirmButtonColor: accent, cancelButtonColor: '#6c757d', backdrop: 'rgba(0,0,0,0.75)', iconColor: palette ? palette.question : accent }
            : { customClass: { popup: 'swal-lk-theme swal-lk-theme-light', confirmButton: 'swal-lk-btn-confirm' }, background: '#FFFFFF', color: '#1F2937', confirmButtonColor: accent, cancelButtonColor: 'transparent', backdrop: 'rgba(0,0,0,0.4)', iconColor: palette ? palette.question : accent };
    }

    document.addEventListener('submit', function(e) {
        var form = e.target;
        var msg = form.getAttribute && form.getAttribute('data-swal-confirm');
        if (!msg) return;
        e.preventDefault();
        e.stopPropagation();

        function confirmAndSubmit() {
            var cfg = getConfirmConfig();
            Swal.fire({
                customClass: cfg.customClass,
                background: cfg.background,
                color: cfg.color,
                confirmButtonColor: cfg.confirmButtonColor,
                cancelButtonColor: cfg.cancelButtonColor,
                backdrop: cfg.backdrop,
                heightAuto: false,
                scrollbarPadding: false,
                icon: 'question',
                iconColor: cfg.iconColor,
                title: form.getAttribute('data-swal-title') || 'Подтверждение',
                text: msg,
                showCancelButton: true,
                confirmButtonText: 'Да',
                cancelButtonText: 'Отмена',
                didOpen: function () {
                    if (typeof window.scheduleSyncLkSwalPopupTheme === 'function') {
                        window.scheduleSyncLkSwalPopupTheme();
                    } else if (typeof window.syncLkSwalPopupTheme === 'function') {
                        window.syncLkSwalPopupTheme();
                    }
                },
            }).then(function(r) {
                if (r.isConfirmed) {
                    form.removeAttribute('data-swal-confirm');
                    form.submit();
                }
            });
        }

        loadSweetAlert().then(confirmAndSubmit).catch(function() {
            if (window.confirm(msg)) {
                form.removeAttribute('data-swal-confirm');
                form.submit();
            }
        });
    }, true);
})();
