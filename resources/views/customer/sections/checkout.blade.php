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
            <p>Add food trays from the menu before scheduling pickup or delivery checkout.</p>
            <button type="button" class="proceed-checkout-btn checkout-browse-btn" onclick="showCustomerTab('menu')">
                Browse Menu
            </button>
        </div>
    @else
        <form method="POST" action="/customer/place-order" enctype="multipart/form-data" class="checkout-container" data-prevent-double-submit>
            @csrf

            <div class="checkout-important-notice-box" role="note">
                <h2 class="checkout-notice-title">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                        <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480L40 480c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .3-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/>
                    </svg>
                    Important Booking Notice
                </h2>

                @if (isset($setting) && !empty($setting->checkout_policy_notice))
                    <p class="checkout-notice-copy">{{ $setting->checkout_policy_notice }}</p>
                @else
                    <ul class="checkout-notice-list">
                        <li>
                            <strong>Payment Rule:</strong> Send <strong>food total only</strong> via GCash. Pay the delivery fee <strong>in cash directly to the rider</strong> on arrival.
                        </li>
                        <li>
                            <strong>Refunds and Changes:</strong> Cancellations must be made at least <strong>5 days</strong> before the event. For urgent requests, call <strong>{{ $contactNumber }}</strong>.
                        </li>
                    </ul>
                @endif
            </div>

            <div class="checkout-main">
                <div class="checkout-card">
                    <h3>Event Schedule</h3>

                    <div class="checkout-field-grid two-col">
                        <div class="form-group">
                            <label for="checkoutEventDate">Select Event Date</label>
                            <input type="date" name="pickup_date" id="checkoutEventDate" value="{{ old('pickup_date') }}" required onchange="checkDateCapacity(this.value)">
                            <div id="calendarCapacityNotice" class="capacity-notice-box" style="display: none;" role="status" aria-live="polite"></div>
                        </div>

                        <div class="form-group">
                            <label for="checkoutEventTime">Select Pickup / Delivery Time</label>
                            <input type="time" id="checkoutEventTime" name="pickup_time" value="{{ old('pickup_time') }}" required>
                        </div>
                    </div>
                </div>

                <div class="checkout-card">
                    <h3>Fulfillment Method</h3>
                    <div class="order-type-grid">
                        <label class="order-type-option">
                            <input type="radio" name="order_type" value="pickup" @checked($selectedOrderType === 'pickup') onclick="handleOrderTypeChange('pickup')">
                            <span>Store Pickup ({{ $pickupAddress }})</span>
                        </label>
                        <label class="order-type-option">
                            <input type="radio" name="order_type" value="delivery" @checked($selectedOrderType === 'delivery') onclick="handleOrderTypeChange('delivery')">
                            <span>Local Rider Delivery</span>
                        </label>
                    </div>
                </div>

                <div class="checkout-card">
                    <h3>Recipient Details</h3>

                    <div class="checkout-field-grid two-col">
                        <div class="form-group">
                            <label for="recipient_name">Full Name</label>
                            <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" placeholder="Recipient full name" required>
                        </div>

                        <div class="form-group">
                            <label for="recipient_contact">Contact Number</label>
                            <input type="text" id="recipient_contact" name="recipient_contact" value="{{ old('recipient_contact', auth()->user()->phone ?? '') }}" placeholder="09XX XXX XXXX" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Complete Address</label>
                        <textarea id="address" name="address" placeholder="Street Name, Barangay, Municipality, Province" @if ($selectedOrderType === 'delivery') required @endif>{{ old('address', auth()->user()->address ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="landmark">Landmark</label>
                        <input type="text" id="landmark" name="landmark" value="{{ old('landmark', auth()->user()->landmark ?? '') }}" placeholder="Nearest landmark or house color" @if ($selectedOrderType === 'delivery') required @endif>
                    </div>
                </div>

                <div class="checkout-card">
                    <h3>Delivery Area</h3>
                    <div class="form-group">
                        <label for="deliveryArea">Barangay / Municipality Zone</label>
                        <select id="deliveryArea" name="delivery_area_id" onchange="updateDeliveryFee()" @if ($selectedOrderType === 'delivery') required @endif>
                            <option value="">Select Area</option>
                            @foreach ($deliveryAreas as $area)
                                <option value="{{ $area->id }}" data-fee="{{ $area->delivery_fee }}" @selected((string) old('delivery_area_id') === (string) $area->id)>
                                    {{ $area->area_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <aside class="checkout-side">
                <div class="checkout-card checkout-summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Food Total</span>
                        <strong>&#8369;{{ number_format($cartTotal, 2) }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <strong id="deliveryFee">&#8369;0.00</strong>
                    </div>
                    <div class="summary-row total">
                        <span>Grand Total</span>
                        <span id="grandTotal">&#8369;{{ number_format($cartTotal, 2) }}</span>
                    </div>
                </div>

                <div class="checkout-card">
                    <h3>GCash Payment</h3>

                    @if ($setting && $setting->gcash_qr_image)
                        <img src="{{ asset('storage/' . $setting->gcash_qr_image) }}" alt="GCash QR Code" class="checkout-qr" width="180" height="180" loading="lazy">
                    @endif

                    <div class="gcash-info-card">
                        <span class="gcash-account-caption">Account Name</span>
                        <strong class="gcash-account-name">{{ $setting?->gcash_name ?? 'Ila Anju Foods' }}</strong>
                        <div class="gcash-account-number-row">
                            <span class="gcash-account-number">{{ $setting?->gcash_number ?? $contactNumber }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reference_number">GCash Reference Number</label>
                        <input type="text" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="Type the 13-digit reference number" required autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="premiumReceiptFile">Upload Payment Receipt</label>

                        <div class="receipt-upload-field">
                            <input type="file" name="receipt_image" id="premiumReceiptFile" class="sr-only" accept="image/*" required onchange="handleReceiptUploadPreview(this)">

                            <label for="premiumReceiptFile" id="premiumUploadLabel" class="receipt-upload-zone">
                                <svg id="premiumUploadIcon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" aria-hidden="true">
                                    <path d="M64 0C28.7 0 0 28.7 0 64V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V160H256c-17.7 0-32-14-32-31.7V0H64zM256 0V128H384L256 0zM216 288H280c13.3 0 24 10.7 24 24s-10.7 24-24 24H216v64c0 13.3-10.7 24-24 24s-24-10.7-24-24V336H104c-13.3 0-24-10.7-24-24s10.7-24 24-24h64V224c0-13.3 10.7-24 24-24s24 10.7 24 24v64z"/>
                                </svg>
                                <span id="premiumUploadText" class="receipt-upload-title">Tap to Upload Receipt Slip</span>
                                <span id="premiumUploadSubtext" class="receipt-upload-subtext">JPG, PNG, or screenshot images accepted</span>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="place-order-btn">
                    Place Booking Order
                </button>
                <p class="checkout-secure-note">Double-check your event date, contact details, and GCash receipt before submitting.</p>
            </aside>
        </form>
    @endif
</div>
