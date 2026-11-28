@php
    $pickupAddress = $setting->business_address ?? config('ilaanju.default_pickup_address');
    $contactNumber = $setting->contact_number ?? config('ilaanju.default_contact_number');
    $selectedOrderType = old('order_type', 'pickup');
@endphp

<div id="checkoutScreen" style="display:none;">
    @if ($cartItems->isEmpty())
        <div class="checkout-empty-state">
            <span class="cart-empty-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M3 3h2l2.1 10.1a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 1.9-1.4L22 7H6"></path>
                    <circle cx="10" cy="20" r="1"></circle>
                    <circle cx="18" cy="20" r="1"></circle>
                </svg>
            </span>
            <h2>Your cart is empty</h2>
            <p>Add dishes from our menu before proceeding to checkout.</p>
            <button type="button" class="proceed-checkout-btn checkout-browse-btn" onclick="showCustomerTab('menu')">
                Browse Menu
            </button>
        </div>
    @else
        <form method="POST" action="/customer/place-order" enctype="multipart/form-data" class="checkout-container" data-prevent-double-submit>
            @csrf

            <div class="checkout-important-notice-box" style="background: #fff7ed; border: 1px solid #ffedd5; border-radius: 12px; padding: 16px; text-align: left; box-sizing: border-box; width: 100%;">
                <h4 style="margin: 0 0 8px 0; font-size: 14px; color: #c2410c; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 16px; height: 16px; fill: #c2410c; flex-shrink: 0;" aria-hidden="true">
                        <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480L40 480c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .3-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/>
                    </svg>
                    Important Notice
                </h4>

                @if (isset($setting) && !empty($setting->checkout_policy_notice))
                    <p style="margin: 0; padding-left: 6px; font-size: 12.5px; color: #4b5563; line-height: 1.6; text-align: left; font-weight: 500; white-space: pre-line;">{{ $setting->checkout_policy_notice }}</p>
                @else
                    <ul style="margin: 0; padding-left: 20px; font-size: 12.5px; color: #4b5563; line-height: 1.6; text-align: left;">
                        <li style="margin-top: 4px; color: #b45309;">
                            <strong>Payment Rule:</strong> Send <strong>food price only</strong> via GCash. Pay the delivery fee <strong>directly to the rider</strong> upon arrival.
                        </li>
                        <li style="margin-top: 4px;">
                            <strong>Refunds &amp; Changes:</strong> Cancellations must be made <strong>5 days</strong> before the event. For urgent changes, call <strong>{{ $contactNumber }}</strong>.
                        </li>
                    </ul>
                @endif
            </div>

            <div class="checkout-main">
                <div class="checkout-card" style="text-align: left;">
                    <h3>Event Details</h3>

                    <div class="checkout-field-grid two-col">
                        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; position: relative; width: 100%;">
                            <label for="checkoutEventDate" style="font-size: 13px; font-weight: 700; color: #374151;">Select Event Date</label>
                            <input type="date" name="pickup_date" id="checkoutEventDate" value="{{ old('pickup_date') }}" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required onchange="checkDateCapacity(this.value)">
                            <div id="calendarCapacityNotice" style="display: none; margin-top: 8px; border-radius: 8px; padding: 10px; box-sizing: border-box;"></div>
                        </div>

                        <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; width: 100%;">
                            <label for="checkoutEventTime" style="font-size: 13px; font-weight: 700; color: #374151;">Select Pickup/Delivery Time</label>
                            <input type="time" id="checkoutEventTime" name="pickup_time" value="{{ old('pickup_time') }}" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                        </div>
                    </div>
                </div>

                <div class="checkout-card" style="text-align: left;">
                    <h3>Order Type</h3>
                    <div class="order-type-grid">
                        <label class="order-type-option" style="font-size: 14px; cursor: pointer; color: #374151; font-weight: 600;">
                            <input type="radio" name="order_type" value="pickup" @checked($selectedOrderType === 'pickup') onclick="handleOrderTypeChange('pickup')">
                            <span>Store Pickup ({{ $pickupAddress }})</span>
                        </label>
                        <label class="order-type-option" style="font-size: 14px; cursor: pointer; color: #374151; font-weight: 600;">
                            <input type="radio" name="order_type" value="delivery" @checked($selectedOrderType === 'delivery') onclick="handleOrderTypeChange('delivery')">
                            <span>Delivery</span>
                        </label>
                    </div>
                </div>

                <div class="checkout-card" style="text-align: left;">
                    <h3>Your Information</h3>

                    <div class="checkout-field-grid two-col">
                        <div class="form-group" style="margin-bottom: 12px;">
                            <label for="recipient_name" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Full Name</label>
                            <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" placeholder="e.g., Juan Dela Cruz" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                        </div>

                        <div class="form-group" style="margin-bottom: 12px;">
                            <label for="recipient_contact" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Contact Number</label>
                            <input type="text" id="recipient_contact" name="recipient_contact" value="{{ old('recipient_contact', auth()->user()->phone ?? '') }}" placeholder="e.g., 09171234567" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" required>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 12px;">
                        <label for="address" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Complete Address</label>
                        <textarea id="address" name="address" placeholder="Street Name, Barangay, City, Province" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; min-height: 60px; box-sizing: border-box; font-family: inherit;" @if ($selectedOrderType === 'delivery') required @endif>{{ old('address', auth()->user()->address ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="landmark" style="font-size: 13px; font-weight: 700; color: #374151; display: block; margin-bottom: 4px;">Landmark</label>
                        <input type="text" id="landmark" name="landmark" value="{{ old('landmark', auth()->user()->landmark ?? '') }}" placeholder="e.g., Near Sogod Central School / Blue House" style="padding: 10px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; box-sizing: border-box;" @if ($selectedOrderType === 'delivery') required @endif>
                    </div>
                </div>

                <div class="checkout-card" style="text-align: left;">
                    <h3>Delivery Area</h3>
                    <select id="deliveryArea" name="delivery_area_id" onchange="updateDeliveryFee()" style="padding: 11px; border: 1px solid #cccccc; border-radius: 8px; font-size: 14px; width: 100%; background: #ffffff;" @if ($selectedOrderType === 'delivery') required @endif>
                        <option value="">Select Area</option>
                        @foreach ($deliveryAreas as $area)
                            <option value="{{ $area->id }}" data-fee="{{ $area->delivery_fee }}" @selected((string) old('delivery_area_id') === (string) $area->id)>
                                {{ $area->area_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <aside class="checkout-side">
                <div class="checkout-card checkout-summary-card" style="text-align: left;">
                    <h3>Order Summary</h3>
                    <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #4b5563;">
                        <span>Food Total</span>
                        <strong>&#8369;{{ number_format($cartTotal, 2) }}</strong>
                    </div>
                    <div class="summary-row" style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; color: #4b5563;">
                        <span>Delivery Fee</span>
                        <strong id="deliveryFee">&#8369;0.00</strong>
                    </div>
                    <div class="summary-row total" style="display: flex; justify-content: space-between; font-size: 16px; font-weight: 700; padding-top: 10px; border-top: 1px solid #e2e8f0; color: #800000;">
                        <span>Grand Total</span>
                        <span id="grandTotal">&#8369;{{ number_format($cartTotal, 2) }}</span>
                    </div>
                </div>

                <div class="checkout-card" style="text-align: left; background: #ffffff; padding: 18px; border-radius: 14px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.01); border: 1px solid #e2e8f0; box-sizing: border-box; width: 100%;">
                    <h3>GCash Payment</h3>

                    @if ($setting && $setting->gcash_qr_image)
                        <img src="{{ asset('storage/' . $setting->gcash_qr_image) }}" alt="GCash QR Code" class="checkout-qr" style="max-width: 180px; display: block; margin: 0 auto 14px auto; border-radius: 10px; border: 1px solid #e2e8f0; padding: 4px; background: #ffffff;">
                    @endif

                    <div class="gcash-info" style="text-align: center; background: #f8fafc; border: 1px dashed #cbd5e1; padding: 14px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; color: #1e293b; box-sizing: border-box;">
                        <span style="font-weight: 500; color: #475569; display: block; margin-bottom: 2px;">Account Name</span>
                        <strong style="font-size: 15px; color: #0f172a;">{{ $setting?->gcash_name ?? 'Ila Anju Foods' }}</strong>
                        <div style="margin-top: 6px; padding-top: 6px; border-top: 1px dashed #e2e8f0;">
                            <span style="font-weight: 700; color: #2563eb; font-size: 16px; font-family: monospace; letter-spacing: 0.5px;">{{ $setting?->gcash_number ?? $contactNumber }}</span>
                        </div>
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; width: 100%; box-sizing: border-box;">
                        <label for="reference_number" style="font-size: 12.5px; font-weight: 700; color: #475569; text-align: left; padding-left: 2px;">GCash Reference Number</label>
                        <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" style="width: 100%; padding: 12px 16px; border: 1.5px solid #cbd5e1; border-radius: 10px; font-size: 14px; font-weight: 600; color: #1e293b; outline: none; background: #ffffff; box-sizing: border-box;" placeholder="Type the 13-digit reference number" required autocomplete="off">
                    </div>

                    <div class="form-group" style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; width: 100%; box-sizing: border-box;">
                        <label for="premiumReceiptFile" style="font-size: 12.5px; font-weight: 700; color: #475569; text-align: left; padding-left: 2px;">Upload Payment Receipt</label>

                        <div style="width: 100%; position: relative; box-sizing: border-box;">
                            <input type="file" name="receipt_image" id="premiumReceiptFile" style="display: none;" accept="image/*" required onchange="handleReceiptUploadPreview(this)">

                            <label for="premiumReceiptFile" id="premiumUploadLabel" style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 20px 16px; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; cursor: pointer; box-sizing: border-box; transition: all 0.2s ease-in-out;">
                                <svg id="premiumUploadIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="width: 24px; height: 24px; fill: #64748b;" aria-hidden="true">
                                    <path d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14-32-31.7V0H64zM256 0V128H384L256 0zM216 288H280c13.3 0 24 10.7 24 24s-10.7 24-24 24H216v64c0 13.3-10.7 24-24 24s-24-10.7-24-24V336H104c-13.3 0-24-10.7-24-24s10.7-24 24-24h64V224c0-13.3 10.7-24 24-24s24 10.7 24 24v64z"/>
                                </svg>
                                <span id="premiumUploadText" style="font-size: 13.5px; font-weight: 700; color: #475569;">Tap to Upload Receipt Slip</span>
                                <span id="premiumUploadSubtext" style="font-size: 11px; color: #94a3b8; font-weight: 500;">JPG, PNG, or Screenshot images accepted</span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="place-order-btn" style="width: 100%; background: #800000; color: white; border: none; padding: 14px; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; transition: background 0.15s ease; box-shadow: 0 4px 12px rgba(128,0,25,0.15);">
                    Place Order
                </button>
                <p class="checkout-secure-note">Double-check your event date, contact details, and GCash receipt before placing your order.</p>
            </aside>
        </form>
    @endif
</div>
