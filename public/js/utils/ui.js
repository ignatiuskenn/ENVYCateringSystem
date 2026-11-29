(function (global) {
    'use strict';

    let lastModalTrigger = null;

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

    function dismissBanner(banner) {
        if (!banner || banner.dataset.dismissed === 'true') {
            return;
        }
        banner.dataset.dismissed = 'true';
        banner.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
        banner.style.opacity = '0';
        banner.style.transform = 'translateY(-8px)';
        global.setTimeout(function () {
            banner.remove();
        }, 250);
    }

    function initFlashAutoDismiss(selector, delayMs) {
        const targetSelector = selector || '.flash-alert-banner:not([data-persist="true"])';
        const delay = typeof delayMs === 'number' ? delayMs : 4500;
        const banners = document.querySelectorAll('.flash-alert-banner');

        banners.forEach(function (banner) {
            const closeBtn = banner.querySelector('.flash-alert-close');
            if (closeBtn && closeBtn.dataset.closeBound !== 'true') {
                closeBtn.dataset.closeBound = 'true';
                closeBtn.addEventListener('click', function () {
                    dismissBanner(banner);
                });
            }
        });

        document.querySelectorAll(targetSelector).forEach(function (banner) {
            if (banner.dataset.autoDismissBound === 'true') {
                return;
            }
            banner.dataset.autoDismissBound = 'true';

            global.setTimeout(function () {
                dismissBanner(banner);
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
                if (btn.childElementCount === 0 && btn.textContent && btn.textContent.trim().length > 0) {
                    btn.dataset.originalLabel = btn.textContent.trim();
                    btn.textContent = 'Processing...';
                }
            });
        });
    }

    function getOpenDialogs() {
        const candidates = document.querySelectorAll(
            '.modal, [role="dialog"], .settings-modal-backdrop-layer, .capacity-modal-backdrop, .customer-receipt-lightbox'
        );
        return Array.prototype.filter.call(candidates, function (el) {
            return global.getComputedStyle(el).display !== 'none';
        });
    }

    function closeModalElement(modal) {
        if (!modal) {
            return;
        }
        modal.style.removeProperty('display');
        modal.style.display = 'none';
        document.body.classList.remove('cart-modal-open');

        if (lastModalTrigger && typeof lastModalTrigger.focus === 'function' && document.contains(lastModalTrigger)) {
            const trigger = lastModalTrigger;
            lastModalTrigger = null;
            trigger.focus();
        }
    }

    function focusFirstInDialog(modal) {
        if (!modal) {
            return;
        }
        if (document.activeElement instanceof HTMLElement && !modal.contains(document.activeElement)) {
            lastModalTrigger = document.activeElement;
        }
        const focusable = modal.querySelector(
            'button:not([disabled]), [href], input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        if (focusable && typeof focusable.focus === 'function') {
            global.requestAnimationFrame(function () {
                focusable.focus();
            });
        }
    }

    function initModalEscapeClose() {
        if (global.__ilaAnjuEscapeBound) {
            return;
        }
        global.__ilaAnjuEscapeBound = true;

        document.addEventListener('keydown', function (event) {
            const openDialogs = getOpenDialogs();
            if (openDialogs.length === 0) {
                return;
            }

            const topDialog = openDialogs[openDialogs.length - 1];

            if (event.key === 'Escape') {
                event.preventDefault();
                openDialogs.forEach(closeModalElement);
                return;
            }

            if (event.key === 'Tab') {
                const focusable = Array.prototype.filter.call(
                    topDialog.querySelectorAll(
                        'button:not([disabled]), [href], input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                    ),
                    function (el) {
                        return el.offsetParent !== null || el.getClientRects().length > 0;
                    }
                );
                if (focusable.length === 0) {
                    return;
                }
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        if (typeof global.MutationObserver === 'function') {
            const observer = new global.MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    const target = mutation.target;
                    if (!(target instanceof HTMLElement)) {
                        return;
                    }
                    const isDialog = target.matches('.modal, [role="dialog"], .settings-modal-backdrop-layer, .capacity-modal-backdrop, .customer-receipt-lightbox');
                    if (!isDialog) {
                        return;
                    }
                    if (global.getComputedStyle(target).display !== 'none') {
                        focusFirstInDialog(target);
                    }
                });
            });

            document.querySelectorAll(
                '.modal, [role="dialog"], .settings-modal-backdrop-layer, .capacity-modal-backdrop, .customer-receipt-lightbox'
            ).forEach(function (dialog) {
                observer.observe(dialog, { attributes: true, attributeFilter: ['style', 'class'] });
            });
        }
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
        closeModalElement: closeModalElement,
    };
})(window);
