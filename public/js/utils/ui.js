(function (global) {
    'use strict';

    function togglePasswordVisibility(inputId, buttonEl) {
        const input = document.getElementById(inputId);
        if (!input) {
            return;
        }

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';

        if (buttonEl) {
            const slashIcon = buttonEl.querySelector('.slash-icon');
            const openIcon = buttonEl.querySelector('.open-icon');
            if (slashIcon) {
                slashIcon.style.display = isHidden ? 'none' : 'block';
            }
            if (openIcon) {
                openIcon.style.display = isHidden ? 'block' : 'none';
            }
            buttonEl.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            buttonEl.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        }
    }

    function initFlashAutoDismiss(selector, delayMs) {
        const targetSelector = selector || '.flash-alert-banner:not([data-persist="true"])';
        const delay = typeof delayMs === 'number' ? delayMs : 3000;
        const banners = document.querySelectorAll(targetSelector);

        banners.forEach(function (banner) {
            if (banner.dataset.autoDismissBound === 'true') {
                return;
            }
            banner.dataset.autoDismissBound = 'true';

            global.setTimeout(function () {
                banner.style.transition = 'opacity 0.6s ease, transform 0.6s ease, margin 0.4s ease';
                banner.style.opacity = '0';
                banner.style.transform = 'translateY(-15px)';

                global.setTimeout(function () {
                    banner.remove();
                }, 600);
            }, delay);
        });
    }

    function initFormLoadingGuards() {
        if (global.__ilaAnjuLoadingGuardBound) {
            return;
        }
        global.__ilaAnjuLoadingGuardBound = true;

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-prevent-double-submit')) {
                return;
            }

            if (event.defaultPrevented) {
                return;
            }

            if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                return;
            }

            if (form.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = 'true';
            const submitButtons = form.querySelectorAll('[type="submit"]');
            submitButtons.forEach(function (btn) {
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
            });
        });
    }

    function initModalEscapeClose() {
        if (global.__ilaAnjuEscapeBound) {
            return;
        }
        global.__ilaAnjuEscapeBound = true;

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') {
                return;
            }

            const modals = document.querySelectorAll('.modal, [role="dialog"]');
            modals.forEach(function (modal) {
                const computed = global.getComputedStyle(modal);
                if (modal.style.display !== 'none' && computed.display !== 'none') {
                    modal.style.display = 'none';
                }
            });

            document.body.classList.remove('cart-modal-open');
        });
    }

    function initAll() {
        initFlashAutoDismiss();
        initFormLoadingGuards();
        initModalEscapeClose();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }

    global.IlaAnjuUI = {
        togglePasswordVisibility: togglePasswordVisibility,
        initFlashAutoDismiss: initFlashAutoDismiss,
        initFormLoadingGuards: initFormLoadingGuards,
        initModalEscapeClose: initModalEscapeClose,
    };
})(window);
