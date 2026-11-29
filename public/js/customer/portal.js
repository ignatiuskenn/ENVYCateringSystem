(function () {
    'use strict';

    function getPortalConfig() {
        const el = document.getElementById('ilaanjuCustomerConfig');
        if (!el) return {};
        try {
            return JSON.parse(el.textContent || '{}');
        } catch (_) {
            return {};
        }
    }

    function showCustomerTab(tab, btn = null) {
        const targetTab = tab === 'cart' ? 'menu' : (tab || 'menu');

        ['menuScreen', 'checkoutScreen', 'trackerScreen', 'profileScreen'].forEach((id) => {
            const panel = document.getElementById(id);
            if (panel) panel.style.display = 'none';
        });

        const activePanelMap = {
            menu: { id: 'menuScreen', display: 'block' },
            checkout: { id: 'checkoutScreen', display: 'block' },
            tracker: { id: 'trackerScreen', display: 'block' },
            profile: { id: 'profileScreen', display: 'flex' },
        };

        const target = activePanelMap[targetTab] || activePanelMap.menu;
        const targetEl = document.getElementById(target.id);
        if (targetEl) targetEl.style.display = target.display;

        document.querySelectorAll('.nav-btn').forEach((item) => {
            item.classList.remove('active');
            item.removeAttribute('aria-current');
        });
        if (btn) {
            btn.classList.add('active');
            if (btn.classList.contains('nav-btn')) {
                btn.setAttribute('aria-current', 'page');
            }
        } else {
            const navBtn = document.querySelector(`.customer-bottom-nav .nav-btn[data-tab="${targetTab}"]`);
            if (navBtn) {
                navBtn.classList.add('active');
                navBtn.setAttribute('aria-current', 'page');
            }
        }

        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', tab || 'menu');
        window.history.replaceState({}, '', nextUrl.pathname + nextUrl.search);
    }

    function applyCustomerMenuFilters() {
        const searchInput = document.getElementById('menuSearch');
        const activeCategory = document.querySelector('.category-btn.active')?.dataset.category || 'all';
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const cards = document.querySelectorAll('.customer-menu-card');
        let visibleCount = 0;

        cards.forEach((card) => {
            const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
            const matchesSearch = (card.dataset.name || '').includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            card.style.display = isVisible ? '' : 'none';
            if (isVisible) visibleCount += 1;
        });

        const resultCount = document.getElementById('customerMenuResultCount');
        if (resultCount) {
            resultCount.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'dish' : 'dishes'}`;
        }

        const emptyState = document.getElementById('customerMenuEmpty');
        if (emptyState) {
            emptyState.style.display = visibleCount === 0 ? 'flex' : 'none';
        }
    }

    function filterCustomerMenu(category, btn) {
        document.querySelectorAll('.category-btn').forEach((item) => {
            item.classList.remove('active');
            item.setAttribute('aria-pressed', 'false');
        });
        const targetBtn = btn || document.querySelector(`.category-btn[data-category="${category}"]`);
        if (targetBtn) {
            targetBtn.classList.add('active');
            targetBtn.setAttribute('aria-pressed', 'true');
        }
        applyCustomerMenuFilters();
    }

    function searchCustomerMenu() {
        applyCustomerMenuFilters();
    }

    function openCartModal() {
        const modal = document.getElementById('cartModal');
        if (!modal) return;
        modal.style.display = 'flex';
        document.body.classList.add('cart-modal-open');
    }

    function closeCartModal() {
        const modal = document.getElementById('cartModal');
        if (!modal) return;
        modal.style.display = 'none';
        document.body.classList.remove('cart-modal-open');
    }

    function updateDeliveryFee() {
        const config = getPortalConfig();
        const cartCentavos = window.IlaAnjuMoney
            ? window.IlaAnjuMoney.toCentavos(config.cartTotalPesos || 0)
            : Math.round(parseFloat(config.cartTotalPesos || 0) * 100);

        const areaSelect = document.getElementById('deliveryArea');
        const selectedOption = areaSelect && areaSelect.selectedIndex >= 0 ? areaSelect.options[areaSelect.selectedIndex] : null;
        const feeRaw = selectedOption && !areaSelect.disabled ? (selectedOption.dataset.fee || 0) : 0;
        const feeCentavos = window.IlaAnjuMoney ? window.IlaAnjuMoney.toCentavos(feeRaw) : Math.round(parseFloat(feeRaw) * 100);
        const totalCentavos = cartCentavos + feeCentavos;

        const feeEl = document.getElementById('deliveryFee');
        const grandEl = document.getElementById('grandTotal');
        const format = (cents) => (window.IlaAnjuMoney ? window.IlaAnjuMoney.formatPeso(cents) : '₱' + (cents / 100).toFixed(2));

        if (feeEl) feeEl.textContent = format(feeCentavos);
        if (grandEl) grandEl.textContent = format(totalCentavos);
    }

    function handleOrderTypeChange(type) {
        const deliveryDropdown = document.getElementById('deliveryArea');
        const addressInput = document.getElementById('address');
        const landmarkInput = document.getElementById('landmark');
        const isPickup = type === 'pickup';

        if (deliveryDropdown) {
            if (isPickup) {
                deliveryDropdown.value = '';
                deliveryDropdown.disabled = true;
                deliveryDropdown.style.background = '#f1f5f9';
                deliveryDropdown.style.color = '#94a3b8';
                deliveryDropdown.removeAttribute('required');
            } else {
                deliveryDropdown.disabled = false;
                deliveryDropdown.style.background = '#ffffff';
                deliveryDropdown.style.color = '#000000';
                deliveryDropdown.setAttribute('required', 'required');
            }
        }

        [addressInput, landmarkInput].forEach((input) => {
            if (!input) return;
            if (isPickup) {
                input.removeAttribute('required');
            } else {
                input.setAttribute('required', 'required');
            }
        });

        updateDeliveryFee();
    }

    function openMenuDetailFromElement(el) {
        if (!el) return;
        const dataset = el.dataset;
        const detailImg = document.getElementById('detailImage');
        const detailName = document.getElementById('detailName');
        const detailCap = document.getElementById('detailCapacity');
        const detailDesc = document.getElementById('detailDescription');
        const detailPrice = document.getElementById('detailPrice');
        const cartForm = document.getElementById('detailCartForm');
        const modalBtn = document.querySelector('.detail-cart-btn');
        const modalBadge = document.getElementById('modalBadgetContainer');
        const modal = document.getElementById('menuDetailModal');

        if (detailImg) {
            detailImg.src = dataset.image || '/images/placeholder.svg';
            detailImg.alt = dataset.title || 'Dish preview';
        }
        if (detailName) detailName.textContent = dataset.title || '';
        if (detailCap) detailCap.textContent = dataset.capacity || '';
        if (detailDesc) detailDesc.textContent = dataset.description || '';
        if (detailPrice) {
            const cents = window.IlaAnjuMoney ? window.IlaAnjuMoney.toCentavos(dataset.price || 0) : 0;
            detailPrice.textContent = window.IlaAnjuMoney
                ? window.IlaAnjuMoney.formatPeso(cents)
                : '₱' + (dataset.price || '0.00');
        }
        if (cartForm) cartForm.action = '/cart/add/' + encodeURIComponent(dataset.id || '');

        const isAvailable = dataset.status === '1';
        if (modalBtn && detailImg && modalBadge) {
            modalBtn.disabled = !isAvailable;
            modalBtn.textContent = isAvailable ? 'Add To Cart' : 'Not Available';
            modalBtn.style.background = isAvailable ? '#FFBF00' : '#E5E7EB';
            modalBtn.style.color = isAvailable ? '#1C1917' : '#5C544E';
            modalBtn.style.cursor = isAvailable ? 'pointer' : 'not-allowed';
            detailImg.style.filter = isAvailable ? 'none' : 'blur(3px)';
            detailImg.style.transform = isAvailable ? 'scale(1)' : 'scale(1.05)';
            modalBadge.style.display = isAvailable ? 'none' : 'block';
        }

        if (modal) modal.style.display = 'flex';
    }

    function closeMenuDetail() {
        const modal = document.getElementById('menuDetailModal');
        if (modal) modal.style.display = 'none';
    }

    function openReceipt(imagePath) {
        const img = document.getElementById('lightboxReceiptImage');
        const modal = document.getElementById('customerReceiptModal');
        if (img) img.src = imagePath || '';
        if (modal) modal.style.display = 'flex';
    }

    function closeReceiptModalWindow() {
        const modal = document.getElementById('customerReceiptModal');
        if (modal) modal.style.display = 'none';
    }

    function handleReceiptUploadPreview(fileInputElement) {
        const uploadBoxLabel = document.getElementById('premiumUploadLabel');
        const uploadBoxText = document.getElementById('premiumUploadText');
        const uploadBoxSub = document.getElementById('premiumUploadSubtext');
        const uploadBoxIcon = document.getElementById('premiumUploadIcon');

        if (!uploadBoxLabel || !uploadBoxText || !fileInputElement) return;

        if (fileInputElement.files && fileInputElement.files.length > 0) {
            const selectedFileName = fileInputElement.files[0].name;
            uploadBoxLabel.style.background = '#f0fdf4';
            uploadBoxLabel.style.borderColor = '#16a34a';
            uploadBoxLabel.style.borderStyle = 'solid';

            uploadBoxText.style.color = '#15803d';
            uploadBoxText.textContent = 'Receipt Attached';

            if (uploadBoxSub) {
                uploadBoxSub.style.color = '#166534';
                uploadBoxSub.textContent = selectedFileName;
            }
            if (uploadBoxIcon) uploadBoxIcon.style.fill = '#16a34a';
        } else {
            uploadBoxLabel.style.background = '#f8fafc';
            uploadBoxLabel.style.borderColor = '#cbd5e1';
            uploadBoxLabel.style.borderStyle = 'dashed';

            uploadBoxText.style.color = '#475569';
            uploadBoxText.textContent = 'Tap to Upload Receipt Slip';

            if (uploadBoxSub) {
                uploadBoxSub.style.color = '#5C544E';
                uploadBoxSub.textContent = 'JPG, PNG, or Screenshot images accepted';
            }
            if (uploadBoxIcon) uploadBoxIcon.style.fill = '#5C544E';
        }
    }

    function renderNotice(noticeBox, background, border, titleColor, titleText, bodyColor, bodyText) {
        while (noticeBox.firstChild) {
            noticeBox.removeChild(noticeBox.firstChild);
        }

        const titleP = document.createElement('p');
        titleP.style.cssText = `margin: 0; font-size: 12.5px; color: ${titleColor}; font-weight: 800; line-height: 1.4;`;
        titleP.textContent = titleText;

        const bodyP = document.createElement('p');
        bodyP.style.cssText = `margin: 4px 0 0 0; font-size: 11.5px; color: ${bodyColor}; line-height: 1.4; font-weight: 600;`;
        bodyP.textContent = bodyText;

        noticeBox.style.background = background;
        noticeBox.style.border = `1px solid ${border}`;
        noticeBox.style.display = 'block';
        noticeBox.appendChild(titleP);
        noticeBox.appendChild(bodyP);
    }

    function checkDateCapacity(selectedDate) {
        const noticeBox = document.getElementById('calendarCapacityNotice');
        const dateFieldInput = document.getElementById('checkoutEventDate');
        if (!noticeBox || !dateFieldInput) return;

        if (!selectedDate) {
            noticeBox.style.display = 'none';
            return;
        }

        const parts = String(selectedDate).split('-').map((n) => parseInt(n, 10));
        if (parts.length !== 3 || parts.some(Number.isNaN)) {
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const chosenDate = new Date(parts[0], parts[1] - 1, parts[2]);
        chosenDate.setHours(0, 0, 0, 0);

        const config = getPortalConfig();
        const rushWindow = Number.isFinite(Number(config.rushWindowDays)) ? Number(config.rushWindowDays) : 2;
        const contactNumber = config.contactNumber || '0917-662-5430';
        const daysDifference = Math.round((chosenDate.getTime() - today.getTime()) / (1000 * 3600 * 24));

        if (daysDifference >= 0 && daysDifference <= rushWindow) {
            renderNotice(
                noticeBox,
                '#fff5f5',
                '#feb2b2',
                '#9b2c2c',
                'Last-Minute Rush Booking Request',
                '#c53030',
                `Rush orders within ${rushWindow} days are accepted via direct phone call (${contactNumber}) or our Facebook page so we can confirm ingredients.`
            );
            dateFieldInput.style.borderColor = '#e53e3e';
            dateFieldInput.style.background = '#fff5f5';
            dateFieldInput.value = '';
            return;
        }

        const blackoutDates = config.blackoutDates || {};
        if (blackoutDates[selectedDate]) {
            renderNotice(
                noticeBox,
                '#fef2f2',
                '#fca5a5',
                '#991b1b',
                'Date Unavailable',
                '#dc2626',
                String(blackoutDates[selectedDate])
            );
            dateFieldInput.style.borderColor = '#dc2626';
            dateFieldInput.style.background = '#fef2f2';
            dateFieldInput.value = '';
            return;
        }

        const busyDates = config.busyDates || {};
        if (busyDates[selectedDate] === 'full') {
            renderNotice(
                noticeBox,
                '#fffbeb',
                '#fde68a',
                '#78350f',
                'Date is Full',
                '#b45309',
                'You can still submit a booking request, subject to admin kitchen availability approval.'
            );
            dateFieldInput.style.borderColor = '#d97706';
            dateFieldInput.style.background = '#fef8ec';
            return;
        }

        noticeBox.style.display = 'none';
        dateFieldInput.style.borderColor = '#7D7168';
        dateFieldInput.style.background = '#ffffff';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const tab = urlParams.get('tab') || 'menu';
        const validTabs = ['menu', 'checkout', 'tracker', 'profile', 'cart'];
        const resolvedTab = validTabs.includes(tab) ? tab : 'menu';

        showCustomerTab(resolvedTab);
        if (resolvedTab === 'cart') {
            openCartModal();
        }

        applyCustomerMenuFilters();

        const dateFieldInput = document.getElementById('checkoutEventDate');
        if (dateFieldInput) {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            dateFieldInput.min = `${year}-${month}-${day}`;
        }

        const selectedOrderType = document.querySelector('input[name="order_type"]:checked');
        if (selectedOrderType) {
            handleOrderTypeChange(selectedOrderType.value);
        }

        if (window.IlaAnjuUI) {
            if (typeof window.IlaAnjuUI.initFlashAutoDismiss === 'function') {
                window.IlaAnjuUI.initFlashAutoDismiss();
            }
            if (typeof window.IlaAnjuUI.initFormLoadingGuards === 'function') {
                window.IlaAnjuUI.initFormLoadingGuards();
            }
            if (typeof window.IlaAnjuUI.initModalEscapeClose === 'function') {
                window.IlaAnjuUI.initModalEscapeClose(['cartModal', 'menuDetailModal', 'customerReceiptModal']);
            }
        }
    });

    Object.assign(window, {
        showCustomerTab,
        filterCustomerMenu,
        searchCustomerMenu,
        applyCustomerMenuFilters,
        openCartModal,
        closeCartModal,
        openMenuDetailFromElement,
        closeMenuDetail,
        openReceipt,
        closeReceiptModalWindow,
        handleReceiptUploadPreview,
        checkDateCapacity,
        handleOrderTypeChange,
        updateDeliveryFee,
    });
})();
