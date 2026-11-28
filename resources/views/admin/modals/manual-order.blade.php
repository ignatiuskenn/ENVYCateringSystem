<div id="manualOrderModal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); backdrop-filter: blur(3px); padding: 10px; box-sizing: border-box; align-items: center; justify-content: center;" role="dialog" aria-modal="true" aria-labelledby="manualOrderModalTitle">
    <div style="background-color: #ffffff; margin: auto; padding: 20px; border-radius: 12px; width: 100%; max-width: 620px; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); box-sizing: border-box; font-family: inherit; position: relative; text-align: left;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px; margin-bottom: 16px;">
            <h3 id="manualOrderModalTitle" style="color: #800000; margin: 0; font-size: 16px;">Add Phone / Messenger Call Order</h3>
            <button type="button" onclick="closeManualOrderModal()" aria-label="Close manual order modal" style="background: none; border: none; font-size: 22px; font-weight: bold; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>

        <form method="POST" action="/admin/manual-orders/store" id="manualOrderMasterForm" style="display: flex; flex-direction: column; gap: 12px;" data-prevent-double-submit>
            @csrf

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_recipient_name" style="font-size: 11.5px; font-weight: 700; color: #475569;">Customer Full Name</label>
                    <input type="text" id="manual_recipient_name" name="recipient_name" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
                <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_recipient_contact" style="font-size: 11.5px; font-weight: 700; color: #475569;">Contact Phone Number</label>
                    <input type="text" id="manual_recipient_contact" name="recipient_contact" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <div style="flex: 2; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_address" style="font-size: 11.5px; font-weight: 700; color: #475569;">Customer Address</label>
                    <input type="text" id="manual_address" name="address" placeholder="Street name, barangay, or pickup details" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
                <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_landmark" style="font-size: 11.5px; font-weight: 700; color: #475569;">Landmark</label>
                    <input type="text" id="manual_landmark" name="landmark" placeholder="Near church, school, etc." style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_delivery_type" style="font-size: 11.5px; font-weight: 700; color: #475569;">Fulfillment Type</label>
                    <select id="manual_delivery_type" name="delivery_type" required style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #ffffff; width: 100%; box-sizing: border-box;">
                        <option value="pickup">Store Pickup</option>
                        <option value="delivery">Home Delivery</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 150px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_pickup_date" style="font-size: 11.5px; font-weight: 700; color: #475569;">Event Date</label>
                    <input type="date" id="manual_pickup_date" name="pickup_date" required style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
                <div style="flex: 1; min-width: 120px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_pickup_time" style="font-size: 11.5px; font-weight: 700; color: #475569;">Fulfillment Time</label>
                    <input type="time" id="manual_pickup_time" name="pickup_time" required style="padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; box-sizing: border-box; display: flex; flex-direction: column; gap: 10px;">
                <span style="font-size: 11.5px; font-weight: 800; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">Add Selected Menu Items</span>

                <div style="display: flex; flex-wrap: wrap; gap: 8px; align-items: flex-end;">
                    <div style="flex: 2; min-width: 220px;">
                        <select id="modalItemDropdown" aria-label="Select menu dish" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; background: #ffffff; width: 100%; box-sizing: border-box;">
                            <option value="" disabled selected>Choose Menu Tray Item...</option>
                            @foreach ($menuItems as $menu)
                                <option value="{{ $menu->name }}" data-price="{{ $menu->price }}">{{ $menu->name }} (&#8369;{{ number_format($menu->price, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex: 1; min-width: 80px;">
                        <input type="number" id="modalItemQty" min="1" value="1" aria-label="Item quantity" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                    </div>
                    <div style="min-width: 100px;">
                        <button type="button" onclick="addManualOrderItemToList()" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 11px 14px; font-weight: 700; font-size: 12px; cursor: pointer; width: 100%; box-sizing: border-box;">
                            ADD MENU
                        </button>
                    </div>
                </div>

                <div id="modalBasketContainer" style="max-height: 140px; overflow-y: auto; overflow-x: auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 6px; box-sizing: border-box; width: 100%;">
                    <p id="basketEmptyMessage" style="margin: 10px 0; font-size: 12px; color: #94a3b8; text-align: center; font-style: italic;">No items added to basket yet.</p>
                    <table id="modalBasketTable" style="width: 100%; border-collapse: collapse; display: none; font-size: 12.5px; text-align: left; min-width: 400px;">
                        <thead>
                            <tr style="border-bottom: 2px solid #cbd5e1; color: #475569; font-weight: bold;">
                                <th style="padding: 4px;">Menu Item</th>
                                <th style="padding: 4px; text-align: center; width: 50px;">Qty</th>
                                <th style="padding: 4px; text-align: right; width: 90px;">Subtotal</th>
                                <th style="padding: 4px; text-align: center; width: 40px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="modalBasketTableBody"></tbody>
                    </table>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="modalRushFeeInput" style="font-size: 11.5px; font-weight: 700; color: #475569;">Additional Rush Fee (&#8369;)</label>
                    <input type="number" step="0.01" name="rush_fee" id="modalRushFeeInput" value="0.00" min="0" oninput="calculateManualGrandTotalSum()" style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
                <div style="flex: 1; min-width: 240px; display: flex; flex-direction: column; gap: 4px;">
                    <label for="manual_ref_number" style="font-size: 11.5px; font-weight: 700; color: #475569;">GCash Reference Number</label>
                    <input type="text" id="manual_ref_number" name="reference_number" placeholder="e.g. 40381..." style="padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; width: 100%; box-sizing: border-box;">
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; justify-content: flex-end; align-items: center; gap: 16px; background: #f1f5f9; padding: 10px; border-radius: 8px; margin-top: 4px; font-size: 13px; width: 100%; box-sizing: border-box;">
                <span style="font-weight: bold; color: #475569;">Food Total: <span style="color: #1e293b;" id="textBasketFoodTotal">&#8369;0.00</span></span>
                <span style="font-weight: bold; color: #800000; font-size: 14px;">Grand Total: <span id="textBasketGrandTotal">&#8369;0.00</span></span>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 4px; width: 100%; box-sizing: border-box;">
                <button type="button" onclick="closeManualOrderModal()" style="background: #f1f5f9; color: #475569; border: none; border-radius: 8px; padding: 10px 16px; font-weight: 700; font-size: 13px; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 10px 20px; font-weight: 700; font-size: 13px; cursor: pointer; text-transform: uppercase;">Save &amp; Add Order</button>
            </div>
        </form>
    </div>
</div>
