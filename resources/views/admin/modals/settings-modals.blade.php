<div id="capacitySettingsModal" class="settings-modal-backdrop-layer" onclick="closeCapacityModal()" role="dialog" aria-modal="true" aria-labelledby="capacityModalTitle">
    <div class="settings-modal-content-card" onclick="event.stopPropagation();">
        <button type="button" class="settings-modal-close-x" aria-label="Close capacity modal" onclick="closeCapacityModal()">&times;</button>

        <form method="POST" action="/admin/settings/capacity/update" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;" data-prevent-double-submit>
            @csrf
            <div style="padding-right: 40px;">
                <h3 id="capacityModalTitle" style="margin: 0; font-size: 16px; color: #1C1917; font-weight: 800;">Adjust Daily Kitchen Capacity</h3>
                <p style="margin: 4px 0 0; font-size: 12px; color: #5C544E;">Set maximum orders your kitchen can comfortably fulfill in a single day.</p>
            </div>

            <div class="settings-input-group">
                <label for="capacity_max_orders" class="settings-label">Max Orders Per Day Limit</label>
                <input type="number" id="capacity_max_orders" name="max_orders_per_day" class="settings-input-field" value="{{ $setting?->dailyCapacity() ?? config('ilaanju.default_max_orders_per_day', 5) }}" min="1" required>
            </div>

            <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                Save Capacity Settings
            </button>
        </form>
    </div>
</div>

<div id="addBlackoutModal" class="settings-modal-backdrop-layer" onclick="closeBlackoutModal()" role="dialog" aria-modal="true" aria-labelledby="blackoutModalTitle">
    <div class="settings-modal-content-card" onclick="event.stopPropagation();">
        <button type="button" class="settings-modal-close-x" aria-label="Close blackout modal" onclick="closeBlackoutModal()">&times;</button>

        <form method="POST" action="/admin/settings/blackout" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;" data-prevent-double-submit>
            @csrf
            <div style="padding-right: 40px;">
                <h3 id="blackoutModalTitle" style="margin: 0; font-size: 16px; color: #1C1917; font-weight: 800;">Block Calendar Date</h3>
                <p style="margin: 4px 0 0; font-size: 12px; color: #5C544E;">Lock calendar dates on checkout to prevent customer bookings.</p>
            </div>

            <div class="settings-input-group">
                <label for="blackout_date_input" class="settings-label">Select Closed Date</label>
                <input type="date" id="blackout_date_input" name="blockout_date" class="settings-input-field" required>
            </div>

            <div class="settings-input-group">
                <label for="blackout_reason_input" class="settings-label">Transparency Notice Message</label>
                <input type="text" id="blackout_reason_input" name="transparency_reason" class="settings-input-field" placeholder="Reason shown to customers on checkout" required>
            </div>

            <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                Enforce Calendar Lockout
            </button>
        </form>
    </div>
</div>

<div id="addAreaModal" class="settings-modal-backdrop-layer" onclick="closeAddAreaModal()" role="dialog" aria-modal="true" aria-labelledby="addAreaModalTitle">
    <div class="settings-modal-content-card" onclick="event.stopPropagation();">
        <button type="button" class="settings-modal-close-x" aria-label="Close add delivery area modal" onclick="closeAddAreaModal()">&times;</button>

        <form method="POST" action="/admin/delivery-areas" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;" data-prevent-double-submit>
            @csrf
            <div style="padding-right: 40px;">
                <h3 id="addAreaModalTitle" style="margin: 0; font-size: 16px; color: #1C1917; font-weight: 800;">Add New Delivery Area</h3>
                <p style="margin: 4px 0 0; font-size: 12px; color: #5C544E;">Specify supported barangay or zone name and its fixed courier rate.</p>
            </div>

            <div class="settings-input-group">
                <label for="add_area_name" class="settings-label">Barangay / Zone Name</label>
                <input type="text" id="add_area_name" name="area_name" class="settings-input-field" placeholder="Enter barangay or zone name" required>
            </div>

            <div class="settings-input-group">
                <label for="add_area_fee" class="settings-label">Delivery Courier Fee (&#8369;)</label>
                <input type="number" step="0.01" min="0" id="add_area_fee" name="delivery_fee" class="settings-input-field" placeholder="0.00 (Enter 0 for Free Delivery)" required>
            </div>

            <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                Save Delivery Area
            </button>
        </form>
    </div>
</div>

<div id="editAreaModal" class="settings-modal-backdrop-layer" onclick="closeEditAreaModal()" role="dialog" aria-modal="true" aria-labelledby="editAreaModalTitle">
    <div class="settings-modal-content-card" onclick="event.stopPropagation();">
        <button type="button" class="settings-modal-close-x" aria-label="Close edit delivery area modal" onclick="closeEditAreaModal()">&times;</button>

        <form id="editAreaForm" method="POST" style="margin: 0; display: flex; flex-direction: column; gap: 14px; width: 100%;" data-prevent-double-submit>
            @csrf
            <div style="padding-right: 40px;">
                <h3 id="editAreaModalTitle" style="margin: 0; font-size: 16px; color: #1C1917; font-weight: 800;">Edit Delivery Area</h3>
                <p style="margin: 4px 0 0; font-size: 12px; color: #5C544E;">Update zone name or courier fee.</p>
            </div>

            <div class="settings-input-group">
                <label for="editAreaName" class="settings-label">Area / Barangay Name</label>
                <input type="text" id="editAreaName" name="area_name" class="settings-input-field" required>
            </div>

            <div class="settings-input-group">
                <label for="editAreaFee" class="settings-label">Delivery Courier Fee (&#8369;)</label>
                <input type="number" step="0.01" min="0" id="editAreaFee" name="delivery_fee" class="settings-input-field" required>
            </div>

            <button type="submit" class="settings-primary-btn" style="margin-top: 6px;">
                Update Delivery Area
            </button>
        </form>
    </div>
</div>
