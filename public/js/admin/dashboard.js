(function () {
    'use strict';

    const SVG_NS = 'http://www.w3.org/2000/svg';
    let manualBasket = {};

    function toCents(value) {
        if (window.IlaAnjuMoney && typeof window.IlaAnjuMoney.toCentavos === 'function') {
            return window.IlaAnjuMoney.toCentavos(value);
        }
        const parsed = parseFloat(value);
        return Number.isFinite(parsed) ? Math.round(parsed * 100) : 0;
    }

    function formatPesoFromCents(cents) {
        if (window.IlaAnjuMoney && typeof window.IlaAnjuMoney.formatPeso === 'function') {
            return window.IlaAnjuMoney.formatPeso(cents);
        }
        return '₱' + (cents / 100).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    }

    function setElText(id, text) {
        const el = document.getElementById(id);
        if (el) el.textContent = text;
    }

    function createSvgIcon(viewBox, pathData, width, height) {
        const svg = document.createElementNS(SVG_NS, 'svg');
        svg.setAttribute('viewBox', viewBox);
        svg.setAttribute('aria-hidden', 'true');
        svg.style.width = width + 'px';
        svg.style.height = height + 'px';
        svg.style.fill = '#ffffff';
        svg.style.flexShrink = '0';
        svg.style.marginRight = '6px';

        const path = document.createElementNS(SVG_NS, 'path');
        path.setAttribute('d', pathData);
        svg.appendChild(path);
        return svg;
    }

    function setButtonIconAndLabel(button, viewBox, pathData, labelText) {
        while (button.firstChild) {
            button.removeChild(button.firstChild);
        }
        button.appendChild(createSvgIcon(viewBox, pathData, 14, 14));
        button.appendChild(document.createTextNode(labelText));
    }

    function showSection(sectionId) {
        document.querySelectorAll('.dashboard-section').forEach((section) => {
            section.style.display = 'none';
        });

        const targetElement = document.getElementById(sectionId);
        if (targetElement) {
            targetElement.style.display = sectionId === 'profile' ? 'flex' : 'block';
        }

        document.querySelectorAll('.bottom-nav button').forEach((btn) => {
            btn.classList.remove('active');
            btn.removeAttribute('aria-current');
        });
        const activeBtn = document.querySelector(`.bottom-nav button[data-section="${sectionId}"]`)
            || document.querySelector(`.bottom-nav button[onclick*="${sectionId}"]`);
        if (activeBtn) {
            activeBtn.classList.add('active');
            activeBtn.setAttribute('aria-current', 'page');
        }

        const nextUrl = new URL(window.location.href);
        nextUrl.searchParams.set('tab', sectionId);
        window.history.replaceState({}, '', nextUrl.pathname + nextUrl.search);
    }

    function filterOrders(status, btnElement = null) {
        const urlParams = new URLSearchParams(window.location.search);
        const searchVal = urlParams.get('search');
        const hasSearchQuery = Boolean(searchVal && searchVal.trim() !== '');
        let visibleCount = 0;

        document.querySelectorAll('.order-card').forEach((card) => {
            const cardStatus = card.dataset.status;
            const isExpired = card.dataset.expired === 'true';
            let visible = false;

            if (isExpired) {
                visible = false;
            } else if (hasSearchQuery) {
                visible = true;
            } else if (status === 'all') {
                visible = cardStatus !== 'completed' && cardStatus !== 'cancelled' && cardStatus !== 'rejected';
            } else {
                visible = cardStatus === status;
            }

            card.style.display = visible ? '' : 'none';
            if (visible) visibleCount++;
        });

        const emptyState = document.getElementById('ordersEmptyState');
        if (emptyState) {
            const hasCards = document.querySelectorAll('.order-card').length > 0;
            emptyState.style.display = hasCards && visibleCount === 0 ? 'block' : 'none';
        }

        document.querySelectorAll('.order-tabs button').forEach((btn) => {
            btn.classList.remove('active');
            btn.setAttribute('aria-pressed', 'false');
        });

        if (btnElement) {
            btnElement.classList.add('active');
            btnElement.setAttribute('aria-pressed', 'true');
        } else {
            const fallbackBtn = document.querySelector(`.order-tabs button[onclick*="'${status}'"]`);
            if (fallbackBtn) {
                fallbackBtn.classList.add('active');
                fallbackBtn.setAttribute('aria-pressed', 'true');
            }
        }
    }

    function applyMenuFilters() {
        const menu = document.getElementById('menu');
        if (!menu) return;

        const searchInput = menu.querySelector('#menuSearch');
        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const category = window.activeMenuCategory || 'all';
        const cards = Array.from(menu.querySelectorAll('.premium-menu-card'));
        let visibleCount = 0;

        cards.forEach((card) => {
            const titleEl = card.querySelector('.menu-item-h3-title');
            const title = titleEl ? titleEl.textContent.trim().toLowerCase() : '';
            const matchesCategory = category === 'all' || card.dataset.category === category;
            const matchesSearch = title.includes(searchTerm);
            const isVisible = matchesCategory && matchesSearch;

            card.style.display = isVisible ? 'flex' : 'none';
            if (isVisible) visibleCount++;
        });

        const emptyState = menu.querySelector('#menuFilterEmpty');
        if (emptyState) {
            emptyState.style.display = cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
        }

        const selectedButton = menu.querySelector('.menu-filter.active');
        const selectedCategory = selectedButton && selectedButton.querySelector('span')
            ? selectedButton.querySelector('span').textContent.trim()
            : 'All categories';
        const summary = menu.querySelector('#menuFilterSummary');
        if (summary) {
            summary.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'item' : 'items'}${category !== 'all' ? ` in ${selectedCategory}` : ''}`;
        }
    }

    function filterMenu(category, selectedButton) {
        const menu = document.getElementById('menu');
        if (!menu) return;
        window.activeMenuCategory = category;

        menu.querySelectorAll('.menu-filter').forEach((button) => {
            const isSelected = button === selectedButton;
            button.classList.toggle('active', isSelected);
            button.setAttribute('aria-pressed', String(isSelected));
        });

        applyMenuFilters();
    }

    function searchMenu() {
        applyMenuFilters();
    }

    function openAddModal() {
        const modal = document.getElementById('addMenuModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeAddModal() {
        const modal = document.getElementById('addMenuModal');
        if (modal) modal.style.display = 'none';
    }

    function openEditMenuModal(item) {
        const modal = document.getElementById('editMenuModal');
        const form = document.getElementById('editMenuForm');
        const deleteForm = document.getElementById('deleteMenuForm');
        if (!modal || !form || !item) return;

        form.action = `/admin/menu/${item.id}/update`;
        if (deleteForm) {
            deleteForm.action = `/admin/menu/${item.id}/delete`;
        }

        const catSelect = document.getElementById('editMenuCategory');
        const nameInput = document.getElementById('editMenuName');
        const descInput = document.getElementById('editMenuDescription');
        const capInput = document.getElementById('editMenuCapacity');
        const priceInput = document.getElementById('editMenuPrice');
        const imgInput = document.getElementById('editMenuImage');

        if (catSelect) catSelect.value = String(item.category_id ?? '');
        if (nameInput) nameInput.value = item.name ?? '';
        if (descInput) descInput.value = item.description ?? '';
        if (capInput) capInput.value = item.capacity ?? '';
        if (priceInput) priceInput.value = item.price ?? '';
        if (imgInput) imgInput.value = '';

        modal.style.display = 'flex';
    }

    function closeEditMenuModal() {
        const modal = document.getElementById('editMenuModal');
        if (modal) modal.style.display = 'none';
    }

    function openAddCategoryModal() {
        const modal = document.getElementById('addCategoryModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeAddCategoryModal() {
        const modal = document.getElementById('addCategoryModal');
        if (modal) modal.style.display = 'none';
    }

    function openFlexModal(modalOrId) {
        const modal = typeof modalOrId === 'string' ? document.getElementById(modalOrId) : modalOrId;
        if (modal) {
            modal.style.removeProperty('display');
            modal.style.display = 'flex';
        }
    }

    function closeFlexModal(modalOrId) {
        const modal = typeof modalOrId === 'string' ? document.getElementById(modalOrId) : modalOrId;
        if (modal) {
            modal.style.removeProperty('display');
            modal.style.display = 'none';
        }
    }

    function openEditAreaModal(area) {
        const modal = document.getElementById('editAreaModal');
        const form = document.getElementById('editAreaForm');
        if (!modal || !form || !area) return;

        form.action = `/admin/delivery-areas/${area.id}/update`;
        const nameInput = document.getElementById('editAreaName');
        const feeInput = document.getElementById('editAreaFee');
        if (nameInput) nameInput.value = area.area_name ?? '';
        if (feeInput) feeInput.value = area.delivery_fee ?? 0;

        openFlexModal(modal);
    }

    function closeEditAreaModal() {
        closeFlexModal('editAreaModal');
    }

    function openAddAreaModal() {
        openFlexModal('addAreaModal');
    }

    function closeAddAreaModal() {
        closeFlexModal('addAreaModal');
    }

    function openCapacityModal() {
        openFlexModal('capacitySettingsModal');
    }

    function closeCapacityModal() {
        closeFlexModal('capacitySettingsModal');
    }

    function openBlackoutModal() {
        openFlexModal('addBlackoutModal');
    }

    function closeBlackoutModal() {
        closeFlexModal('addBlackoutModal');
    }

    function openEditDriverModal(driver) {
        const form = document.getElementById('editDriverForm');
        const modal = document.getElementById('editDriverModal');
        if (!form || !modal || !driver) return;

        form.action = `/admin/drivers/${driver.id}/update?tab=drivers`;
        const nameInput = document.getElementById('editDriverName');
        const phoneInput = document.getElementById('editDriverPhone');
        const plateInput = document.getElementById('editDriverPlate');
        if (nameInput) nameInput.value = driver.name ?? '';
        if (phoneInput) phoneInput.value = driver.phone ?? '';
        if (plateInput) plateInput.value = driver.plate ?? '';

        modal.style.display = 'flex';
    }

    function closeEditDriverModal() {
        const modal = document.getElementById('editDriverModal');
        if (modal) modal.style.display = 'none';
    }

    function toggleDriverPasswordVisibility() {
        const passwordField = document.getElementById('registrationDriverPassword');
        const slashIcon = document.getElementById('eyeWithSlashIcon');
        const openIcon = document.getElementById('eyeOpenIcon');
        const toggleBtn = document.getElementById('passwordToggleBtn');
        if (!passwordField || !slashIcon || !openIcon) return;

        const isHidden = passwordField.type === 'password';
        passwordField.type = isHidden ? 'text' : 'password';
        slashIcon.style.display = isHidden ? 'none' : 'block';
        openIcon.style.display = isHidden ? 'block' : 'none';
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        }
    }

    function toggleAdminPasswordVisibility(inputId, buttonElement) {
        const targetInput = document.getElementById(inputId);
        if (!targetInput || !buttonElement) return;

        const slashIcon = buttonElement.querySelector('.slash-icon');
        const openIcon = buttonElement.querySelector('.open-icon');
        const isHidden = targetInput.type === 'password';

        targetInput.type = isHidden ? 'text' : 'password';
        if (slashIcon) slashIcon.style.display = isHidden ? 'none' : 'block';
        if (openIcon) openIcon.style.display = isHidden ? 'block' : 'none';
    }

    function openReceiptModal(imagePath) {
        const img = document.getElementById('modalImage');
        const modal = document.getElementById('receiptModal');
        if (img) img.src = imagePath;
        if (modal) modal.style.display = 'flex';
    }

    function closeReceiptModal() {
        const modal = document.getElementById('receiptModal');
        if (modal) modal.style.display = 'none';
    }

    function openDeliveryProofModal(imagePath, trackingNumber) {
        const img = document.getElementById('proofImageTarget');
        const modal = document.getElementById('deliveryProofModal');
        if (img) img.src = imagePath;
        setElText('proofTrackingLabel', '#' + trackingNumber);
        if (modal) modal.style.display = 'flex';
    }

    function closeDeliveryProofModal() {
        const modal = document.getElementById('deliveryProofModal');
        const img = document.getElementById('proofImageTarget');
        if (modal) modal.style.display = 'none';
        if (img) img.src = '';
    }

    function openDriverModal(orderId) {
        const modal = document.getElementById('driverModal');
        const form = document.getElementById('assignDriverForm');
        if (form) form.action = `/admin/orders/${orderId}/assign-driver`;
        if (modal) modal.style.display = 'flex';
    }

    function closeDriverModal() {
        const modal = document.getElementById('driverModal');
        if (modal) modal.style.display = 'none';
    }

    function createOrderItemRow(item) {
        const card = document.createElement('div');
        card.className = 'modal-item-card';
        card.style.cssText = 'display: flex; align-items: center; justify-content: space-between; padding: 10px; background: #fdfdfd; border: 1px solid #eeeeee; border-radius: 8px; gap: 12px;';

        const leftWrap = document.createElement('div');
        leftWrap.style.cssText = 'display: flex; align-items: center; gap: 12px; flex: 1;';

        const img = document.createElement('img');
        img.src = item.image || '/images/placeholder.svg';
        img.alt = item.name || 'Menu item';
        img.style.cssText = 'width: 44px; height: 44px; object-fit: cover; border-radius: 6px; background: #f5f5f5; flex-shrink: 0;';

        const infoWrap = document.createElement('div');
        infoWrap.style.cssText = 'display: flex; flex-direction: column; gap: 2px; text-align: left;';

        const nameSpan = document.createElement('span');
        nameSpan.style.cssText = 'font-weight: 600; font-size: 13.5px; color: #222222;';
        nameSpan.textContent = item.name || '';

        const qtySpan = document.createElement('span');
        qtySpan.style.cssText = 'font-size: 12px; color: #666666;';
        qtySpan.textContent = 'x' + (item.qty ?? 1);

        infoWrap.appendChild(nameSpan);
        infoWrap.appendChild(qtySpan);
        leftWrap.appendChild(img);
        leftWrap.appendChild(infoWrap);

        const priceDiv = document.createElement('div');
        priceDiv.style.cssText = 'font-weight: 700; font-size: 13.5px; color: #333333;';
        priceDiv.textContent = '₱' + (item.price ?? '0.00');

        card.appendChild(leftWrap);
        card.appendChild(priceDiv);
        return card;
    }

    function openOrderDetailsModal(order) {
        if (!order) return;

        setElText('modalOrderTracking', '#' + (order.tracking || ''));
        setElText('modalOrderDate', 'Placed ' + (order.relative_time || ''));
        setElText('modalCustomerName', order.customer || '');
        setElText('modalCustomerPhone', order.phone || '');
        setElText('modalCustomerAddress', order.address || '');
        setElText('modalCustomerLandmark', order.landmark || 'None');
        setElText('modalCustomerDate', order.event_date || '');
        setElText('modalCustomerTime', order.event_time || '');

        const listContainer = document.getElementById('modalItemsList');
        if (listContainer) {
            while (listContainer.firstChild) {
                listContainer.removeChild(listContainer.firstChild);
            }
            (Array.isArray(order.items) ? order.items : []).forEach((item) => {
                listContainer.appendChild(createOrderItemRow(item));
            });
        }

        setElText('modalSubtotal', '₱' + (order.subtotal || '0.00'));
        setElText('modalDeliveryFee', '₱' + (order.delivery_fee || '0.00'));
        setElText('modalGrandTotal', '₱' + (order.total || '0.00'));

        const rejectForm = document.getElementById('modalRejectForm');
        const refundFields = document.getElementById('simultaneousRefundFields');
        if (rejectForm) {
            rejectForm.style.display = 'none';
            rejectForm.reset();
        }
        if (refundFields) refundFields.style.display = 'none';

        const footerContainer = document.getElementById('modalDynamicFooter');
        const newSection = document.getElementById('newOrderActions');
        const prepSection = document.getElementById('preparingOrderActions');
        const readySection = document.getElementById('readyOrderActions');

        if (footerContainer) footerContainer.style.display = 'none';
        if (newSection) newSection.style.display = 'none';
        if (prepSection) prepSection.style.display = 'none';
        if (readySection) readySection.style.display = 'none';

        const status = String(order.status || '').toLowerCase().trim();

        if (status === 'new' && footerContainer && newSection) {
            footerContainer.style.display = 'flex';
            newSection.style.display = 'flex';
            const acceptForm = document.getElementById('modalAcceptForm');
            if (acceptForm) acceptForm.action = `/admin/orders/${order.id}/accept`;
            if (rejectForm) rejectForm.action = `/admin/orders/${order.id}/reject`;
        } else if (status === 'preparing' && footerContainer && prepSection) {
            footerContainer.style.display = 'flex';
            prepSection.style.display = 'flex';
            const readyForm = document.getElementById('modalReadyForm');
            if (readyForm) readyForm.action = `/admin/orders/${order.id}/ready`;
        } else if (status === 'ready' && footerContainer && readySection) {
            footerContainer.style.display = 'flex';
            readySection.style.display = 'flex';

            const modalDeliveryForm = document.getElementById('modalDeliveryForm');
            const modalDeliveryBtn = document.getElementById('modalStartDeliveryBtn');
            const modalAssignBtn = document.getElementById('modalReadyAssignBtn');

            if (modalDeliveryForm && modalDeliveryBtn && modalAssignBtn) {
                if (order.delivery_type === 'pickup') {
                    modalAssignBtn.style.display = 'none';
                    modalDeliveryForm.style.width = '100%';
                    modalDeliveryForm.action = `/admin/orders/${order.id}/complete`;

                    modalDeliveryBtn.removeAttribute('disabled');
                    modalDeliveryBtn.style.opacity = '1';
                    modalDeliveryBtn.style.cursor = 'pointer';
                    modalDeliveryBtn.style.background = '#16a34a';
                    setButtonIconAndLabel(
                        modalDeliveryBtn,
                        '0 0 512 512',
                        'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z',
                        'Complete Order (Picked Up)'
                    );
                } else {
                    modalAssignBtn.style.display = 'inline-flex';
                    modalDeliveryForm.style.width = '';
                    modalDeliveryForm.action = `/admin/orders/${order.id}/start-delivery`;
                    modalDeliveryBtn.style.background = '#2563eb';
                    setButtonIconAndLabel(
                        modalDeliveryBtn,
                        '0 0 640 512',
                        'M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z',
                        'Start Delivery'
                    );

                    const hasDriver = Boolean(order.driver_id || (order.driver && order.driver.id));
                    if (hasDriver) {
                        modalDeliveryBtn.removeAttribute('disabled');
                        modalDeliveryBtn.style.opacity = '1';
                        modalDeliveryBtn.style.cursor = 'pointer';
                    } else {
                        modalDeliveryBtn.setAttribute('disabled', 'true');
                        modalDeliveryBtn.style.opacity = '0.5';
                        modalDeliveryBtn.style.cursor = 'not-allowed';
                    }

                    modalAssignBtn.onclick = function () {
                        closeOrderDetailsModal();
                        openDriverModal(order.id);
                    };
                }
            }
        }

        const modal = document.getElementById('orderDetailsModal');
        if (modal) modal.style.display = 'flex';
    }

    function closeOrderDetailsModal() {
        const modal = document.getElementById('orderDetailsModal');
        if (modal) modal.style.display = 'none';
    }

    function toggleRejectionFields() {
        const rejectForm = document.getElementById('modalRejectForm');
        if (!rejectForm) return;
        rejectForm.style.display = rejectForm.style.display === 'none' || rejectForm.style.display === '' ? 'flex' : 'none';
    }

    function handleRejectionTypeChange(type) {
        const refundFields = document.getElementById('simultaneousRefundFields');
        const refInput = document.getElementById('refundRefInput');
        const imgInput = document.getElementById('refundImgInput');
        if (!refundFields || !refInput || !imgInput) return;

        if (type === 'full') {
            refundFields.style.display = 'flex';
            refInput.required = true;
            imgInput.required = true;
        } else {
            refundFields.style.display = 'none';
            refInput.required = false;
            imgInput.required = false;
            refInput.value = '';
            imgInput.value = '';
        }
    }

    function openManualOrderModal() {
        const modal = document.getElementById('manualOrderModal');
        const form = document.getElementById('manualOrderMasterForm');
        const rushInput = document.getElementById('modalRushFeeInput');
        if (!modal) return;

        manualBasket = {};
        if (form) form.reset();
        if (rushInput) rushInput.value = '0.00';
        rebuildManualBasketTableGrid();
        modal.style.display = 'flex';
    }

    function closeManualOrderModal() {
        const modal = document.getElementById('manualOrderModal');
        if (modal) modal.style.display = 'none';
    }

    function addManualOrderItemToList() {
        const dropdown = document.getElementById('modalItemDropdown');
        const qtyInput = document.getElementById('modalItemQty');
        if (!dropdown || !qtyInput) return;

        const itemName = dropdown.value;
        const itemQty = parseInt(qtyInput.value, 10);

        if (!itemName || !Number.isFinite(itemQty) || itemQty < 1) {
            window.alert('Please select a valid catering food dish and type a positive quantity.');
            return;
        }

        const selectedOption = dropdown.options[dropdown.selectedIndex];
        const priceCents = toCents(selectedOption ? selectedOption.getAttribute('data-price') : 0);

        if (manualBasket[itemName]) {
            manualBasket[itemName].quantity += itemQty;
        } else {
            manualBasket[itemName] = {
                name: itemName,
                priceCents,
                quantity: itemQty,
            };
        }

        dropdown.selectedIndex = 0;
        qtyInput.value = '1';
        rebuildManualBasketTableGrid();
    }

    function removeManualBasketRow(itemName) {
        if (Object.prototype.hasOwnProperty.call(manualBasket, itemName)) {
            delete manualBasket[itemName];
            rebuildManualBasketTableGrid();
        }
    }

    function rebuildManualBasketTableGrid() {
        const tableBody = document.getElementById('modalBasketTableBody');
        const basketTable = document.getElementById('modalBasketTable');
        const emptyMessage = document.getElementById('basketEmptyMessage');
        const masterForm = document.getElementById('manualOrderMasterForm');
        if (!tableBody || !basketTable || !emptyMessage || !masterForm) return;

        masterForm.querySelectorAll('.basket-hidden-input').forEach((el) => el.remove());
        while (tableBody.firstChild) {
            tableBody.removeChild(tableBody.firstChild);
        }

        const keys = Object.keys(manualBasket);
        if (keys.length === 0) {
            basketTable.style.display = 'none';
            emptyMessage.style.display = 'block';
            calculateManualGrandTotalSum();
            return;
        }

        emptyMessage.style.display = 'none';
        basketTable.style.display = 'table';

        keys.forEach((key, index) => {
            const item = manualBasket[key];
            const subtotalCents = item.priceCents * item.quantity;

            const tr = document.createElement('tr');
            tr.style.borderBottom = '1px solid #f1f5f9';

            const nameTd = document.createElement('td');
            nameTd.style.cssText = 'padding: 6px; font-weight: 600; color: #1e293b;';
            nameTd.textContent = item.name;

            const qtyTd = document.createElement('td');
            qtyTd.style.cssText = 'padding: 6px; text-align: center; font-weight: bold; color: #475569;';
            qtyTd.textContent = String(item.quantity);

            const subtotalTd = document.createElement('td');
            subtotalTd.style.cssText = 'padding: 6px; text-align: right; color: #0f172a; font-weight: 700;';
            subtotalTd.textContent = formatPesoFromCents(subtotalCents);

            const actionTd = document.createElement('td');
            actionTd.style.cssText = 'padding: 6px; text-align: center;';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.style.cssText = 'background: none; border: none; color: #ef4444; font-weight: bold; cursor: pointer; font-size: 14px;';
            removeBtn.textContent = '×';
            removeBtn.setAttribute('aria-label', `Remove ${item.name}`);
            removeBtn.addEventListener('click', () => removeManualBasketRow(item.name));

            actionTd.appendChild(removeBtn);
            tr.appendChild(nameTd);
            tr.appendChild(qtyTd);
            tr.appendChild(subtotalTd);
            tr.appendChild(actionTd);
            tableBody.appendChild(tr);

            const nameInput = document.createElement('input');
            nameInput.type = 'hidden';
            nameInput.className = 'basket-hidden-input';
            nameInput.name = `items[${index}][name]`;
            nameInput.value = item.name;

            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.className = 'basket-hidden-input';
            qtyInput.name = `items[${index}][quantity]`;
            qtyInput.value = String(item.quantity);

            masterForm.appendChild(nameInput);
            masterForm.appendChild(qtyInput);
        });

        calculateManualGrandTotalSum();
    }

    function calculateManualGrandTotalSum() {
        let foodSumCents = 0;
        Object.keys(manualBasket).forEach((key) => {
            const item = manualBasket[key];
            foodSumCents += item.priceCents * item.quantity;
        });

        const rushFeeInput = document.getElementById('modalRushFeeInput');
        const rushFeeCents = rushFeeInput ? toCents(rushFeeInput.value) : 0;
        const totalCents = foodSumCents + Math.max(0, rushFeeCents);

        setElText('textBasketFoodTotal', formatPesoFromCents(foodSumCents));
        setElText('textBasketGrandTotal', formatPesoFromCents(totalCents));
    }

    function initRevenueLedger() {
        const grossSalesCard = document.getElementById('btnGrossSalesCard');
        const revenueSection = document.getElementById('revenueBreakdownSection');
        const closeBtn = document.getElementById('btnCloseRevenueBreakdown');
        if (!grossSalesCard || !revenueSection) return;

        function toggleLedger(open) {
            const isHidden = revenueSection.style.display === 'none' || revenueSection.style.display === '';
            const shouldOpen = open !== undefined ? open : isHidden;

            if (shouldOpen) {
                revenueSection.style.display = 'block';
                grossSalesCard.classList.add('is-active');
                grossSalesCard.setAttribute('aria-expanded', 'true');
                revenueSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            } else {
                revenueSection.style.display = 'none';
                grossSalesCard.classList.remove('is-active');
                grossSalesCard.setAttribute('aria-expanded', 'false');
            }
        }

        grossSalesCard.addEventListener('click', () => toggleLedger());
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleLedger(false);
            });
        }
    }

    function initCalendarTooltips() {
        const dayBoxes = document.querySelectorAll('.calendar-day-box');
        let lastClickedBox = null;

        dayBoxes.forEach((box) => {
            const tooltip = box.querySelector('.calendar-tooltip-panel');

            if (tooltip) {
                box.addEventListener('mouseenter', () => {
                    box.style.zIndex = '99999';
                    tooltip.style.display = 'block';
                });

                box.addEventListener('mouseleave', () => {
                    box.style.zIndex = 'auto';
                    tooltip.style.display = 'none';
                });
            }

            box.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    box.click();
                }
            });

            box.addEventListener('click', (e) => {
                e.stopPropagation();
                const dateValue = box.getAttribute('data-date');

                if ((lastClickedBox === box || !tooltip) && dateValue) {
                    const searchInput = document.getElementById('adminOrderSearchInput')
                        || document.querySelector('input[name="search"]');
                    if (searchInput) {
                        searchInput.value = dateValue;
                        const filterForm = searchInput.closest('form');
                        if (filterForm) {
                            filterForm.submit();
                            return;
                        }
                    }
                    window.location.href = '/admin?search=' + encodeURIComponent(dateValue);
                    return;
                }

                document.querySelectorAll('.calendar-tooltip-panel').forEach((panel) => {
                    panel.style.display = 'none';
                    const parentBox = panel.closest('.calendar-day-box');
                    if (parentBox) parentBox.style.zIndex = 'auto';
                });

                if (tooltip) {
                    box.style.zIndex = '99999';
                    tooltip.style.display = 'block';
                }
                lastClickedBox = box;
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.calendar-tooltip-panel').forEach((panel) => {
                panel.style.display = 'none';
                const parentBox = panel.closest('.calendar-day-box');
                if (parentBox) parentBox.style.zIndex = 'auto';
            });
            lastClickedBox = null;
        });
    }

    function initDelegatedListeners() {
        document.addEventListener('click', (e) => {
            const detailsBtn = e.target.closest('.view-details-btn[data-order]');
            if (detailsBtn) {
                try {
                    openOrderDetailsModal(JSON.parse(detailsBtn.dataset.order));
                } catch (_) {
                    // Ignore malformed payload
                }
                return;
            }

            const editMenuBtn = e.target.closest('.menu-edit-btn[data-menu-item]');
            if (editMenuBtn) {
                try {
                    openEditMenuModal(JSON.parse(editMenuBtn.dataset.menuItem));
                } catch (_) {
                    // Ignore malformed payload
                }
                return;
            }

            const editAreaBtn = e.target.closest('.area-edit-btn[data-area]');
            if (editAreaBtn) {
                try {
                    openEditAreaModal(JSON.parse(editAreaBtn.dataset.area));
                } catch (_) {
                    // Ignore malformed payload
                }
                return;
            }

            const editDriverBtn = e.target.closest('.driver-edit-btn[data-driver]');
            if (editDriverBtn) {
                try {
                    openEditDriverModal(JSON.parse(editDriverBtn.dataset.driver));
                } catch (_) {
                    // Ignore malformed payload
                }
                return;
            }

            const receiptThumb = e.target.closest('.receipt-thumb');
            if (receiptThumb) {
                openReceiptModal(receiptThumb.src);
                return;
            }

            const driverModal = document.getElementById('driverModal');
            if (driverModal && e.target === driverModal) {
                closeDriverModal();
            }
        });
    }

    function initFlashBanners() {
        if (window.IlaAnjuUI && typeof window.IlaAnjuUI.initFlashAutoDismiss === 'function') {
            window.IlaAnjuUI.initFlashAutoDismiss();
            return;
        }
        document.querySelectorAll('.flash-alert-banner:not([data-persist="true"])').forEach((banner) => {
            setTimeout(() => {
                banner.style.transition = 'opacity 0.6s ease, transform 0.6s ease, margin 0.4s ease';
                banner.style.opacity = '0';
                banner.style.transform = 'translateY(-15px)';
                setTimeout(() => banner.remove(), 600);
            }, 3000);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const activeTab = params.get('tab');

        if (activeTab && document.getElementById(activeTab)) {
            showSection(activeTab);
        } else {
            showSection('orders');
        }

        if (activeTab === 'orders' || !activeTab) {
            const defaultBtn = document.querySelector('.order-tabs button');
            filterOrders('all', defaultBtn);
        }

        initRevenueLedger();
        initCalendarTooltips();
        initDelegatedListeners();
        initFlashBanners();
    });

    Object.assign(window, {
        showSection,
        filterOrders,
        applyMenuFilters,
        filterMenu,
        searchMenu,
        openAddModal,
        closeAddModal,
        openEditMenuModal,
        closeEditMenuModal,
        openAddCategoryModal,
        closeAddCategoryModal,
        openEditAreaModal,
        closeEditAreaModal,
        openAddAreaModal,
        closeAddAreaModal,
        openCapacityModal,
        closeCapacityModal,
        openBlackoutModal,
        closeBlackoutModal,
        openEditDriverModal,
        closeEditDriverModal,
        toggleDriverPasswordVisibility,
        toggleAdminPasswordVisibility,
        openReceiptModal,
        openReceipt: openReceiptModal,
        closeReceiptModal,
        openDeliveryProofModal,
        closeDeliveryProofModal,
        openDriverModal,
        closeDriverModal,
        openOrderDetailsModal,
        closeOrderDetailsModal,
        toggleRejectionFields,
        handleRejectionTypeChange,
        openManualOrderModal,
        closeManualOrderModal,
        addManualOrderItemToList,
        removeManualBasketRow,
        calculateManualGrandTotalSum,
    });
})();
