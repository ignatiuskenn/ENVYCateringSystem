@php
    $customerName = $order->customerDisplayName();
    $customerPhone = $order->customerDisplayPhone();
    $foodSubtotal = $order->total_amount - ($order->delivery_fee ?? 0);

    $orderPayload = [
        'id' => $order->id,
        'tracking' => $order->tracking_number,
        'status' => $order->order_status,
        'delivery_type' => $order->delivery_type,
        'driver_id' => $order->driver_id,
        'relative_time' => $order->created_at->diffForHumans(),
        'customer' => $customerName,
        'phone' => $customerPhone,
        'address' => $order->address,
        'landmark' => $order->landmark ?? 'None',
        'event_date' => $order->pickup_date,
        'event_time' => $order->pickup_time,
        'subtotal' => number_format($foodSubtotal, 2),
        'delivery_fee' => number_format($order->delivery_fee ?? 0, 2),
        'total' => number_format($order->total_amount, 2),
        'items' => $order->items->map(function ($item) use ($menuImagesByName) {
            $imagePath = $item->menuItem?->image_path ?? ($menuImagesByName[$item->item_name] ?? null);

            return [
                'name' => $item->item_name,
                'qty' => $item->quantity ?? 1,
                'price' => number_format($item->price ?? 0, 2),
                'image' => $imagePath ? asset('storage/' . $imagePath) : asset('images/placeholder.svg'),
            ];
        })->values()->all(),
    ];
@endphp

<div class="order-card"
    data-status="{{ $order->order_status }}"
    data-expired="{{ ($order->order_status === 'completed' && $order->updated_at->lt(now()->subDays(config('ilaanju.rolling_queue_days', 30)))) ? 'true' : 'false' }}"
    data-customer-name="{{ strtolower($customerName) }}"
    data-tracking-number="{{ strtolower($order->tracking_number) }}">

    <div class="order-header">
        <div>
            <h4>#{{ $order->tracking_number }}</h4>
            <small>{{ $order->created_at->diffForHumans() }}</small>
        </div>

        <span class="status-badge status-{{ $order->order_status }}">
            {{ strtoupper($order->order_status) }}
        </span>
    </div>

    <div class="customer-summary" style="margin-bottom: 12px;">
        <div class="customer-avatar" aria-hidden="true">{{ strtoupper(substr($customerName, 0, 1)) }}</div>
        <div style="text-align: left;">
            <strong class="orders-customer-name">{{ $customerName }}</strong>
            <span class="orders-customer-meta">
                {{ $order->items->count() }} Items &bull; &#8369;{{ number_format($order->total_amount, 2) }}
            </span>
            <div class="orders-fulfillment-type" style="background: {{ $order->delivery_type === 'pickup' ? '#EFF6FF' : '#ECFDF5' }}; color: {{ $order->delivery_type === 'pickup' ? '#1E40AF' : '#065F46' }};">
                @if($order->delivery_type === 'pickup')
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10h18l-1.5-6h-15L3 10ZM5 10v10h14V10M9 20v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/></svg>
                    <span>Store Pickup</span>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/></svg>
                    <span>Home Delivery</span>
                @endif
            </div>
        </div>
    </div>

    <div class="progress-section">
        <div class="progress-top">
            <span>Preparation Status</span>
            <span>{{ ucfirst($order->order_status) }}</span>
        </div>
        <div class="mini-progress">
            <div class="progress-fill progress-{{ $order->order_status }}"></div>
        </div>
    </div>

    <div class="payment-preview">
        <small>Ref: {{ optional($order->payment)->reference_number }}</small>

        @if($order->isManualCallOrder())
            <div style="background: #F6F2EC; border: 2px dashed #7D7168; border-radius: 12px; height: 110px; display: flex; align-items: center; justify-content: center; padding: 12px; box-sizing: border-box; margin-top: 6px;">
                <span class="receipt-purged-text" style="display: block; font-size: 12px; color: #4A4440; font-weight: 700; text-align: center; line-height: 1.4;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                        <svg class="orders-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3h3l1.5 4-2 1.5a15 15 0 0 0 6.4 6.4l1.5-2 4 1.5v3c0 1.1-.9 2-2 2A16 16 0 0 1 4.6 5c0-1.1.9-2 2-2Z"/></svg>
                        Phone Call Order
                    </span><br>
                    <span style="font-weight: 500; font-size: 11px; color: #5C544E;">No receipt image</span>
                </span>
            </div>
        @elseif($order->payment)
            @if(!\App\Models\Order::isImagePurged($order->payment->receipt_image))
                <button
                    type="button"
                    class="receipt-thumb-btn"
                    aria-label="View GCash payment receipt for #{{ $order->tracking_number }}"
                    onclick="openReceiptModal('{{ asset('storage/' . $order->payment->receipt_image) }}')"
                >
                    <img
                        src="{{ asset('storage/' . $order->payment->receipt_image) }}"
                        alt="GCash payment receipt for #{{ $order->tracking_number }}"
                        width="280"
                        height="120"
                        loading="lazy"
                        class="receipt-thumb">
                </button>
            @else
                <span class="receipt-purged-text" style="display: block; font-size: 11px; color: #5C544E; font-style: italic; margin-top: 4px;">Receipt image deleted to save space</span>
            @endif
        @endif
    </div>

    @if($order->order_status === 'completed' && $order->delivery_type === 'delivery')
        <div style="margin-top: 10px; margin-bottom: 4px; width: 100%;">
            @if(!\App\Models\Order::isImagePurged($order->delivery_receipt_image))
                <button type="button"
                        class="order-proof-view-btn"
                        onclick="openDeliveryProofModal('{{ asset('storage/' . $order->delivery_receipt_image) }}', '{{ $order->tracking_number }}')">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 13px; height: 13px; fill: currentColor; flex-shrink: 0;" aria-hidden="true">
                        <path d="M149.1 64.8L138.7 96H64C28.7 96 0 124.7 0 160V416c0 35.3 28.7 64 64 64H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H373.3L362.9 64.8C356.4 45.2 338.1 32 317.4 32H194.6c-20.7 0-39 13.2-45.5 32.8zM256 384c-53 0-96-43-96-96s43-96 96-96s96 43 96 96s-43 96-96 96z"/>
                    </svg>
                    View Delivery Proof
                </button>
            @elseif($order->delivery_receipt_image && ($order->delivery_receipt_image === config('ilaanju.purged_image_sentinel', 'purged_to_save_space.jpg') || str_contains($order->delivery_receipt_image, '[PURGED]')))
                <div style="width: 100%; background: #F6F2EC; border: 1px solid #DDD5CC; border-radius: 8px; padding: 10px; font-size: 12px; color: #5C544E; font-weight: 700; text-align: center; box-sizing: border-box;">
                    Delivery proof deleted to save storage
                </div>
            @else
                <div style="width: 100%; background: #F6F2EC; border: 1px dashed #7D7168; border-radius: 8px; padding: 10px; font-size: 12px; color: #5C544E; font-weight: 600; text-align: center; box-sizing: border-box;">
                    <span style="display: inline-flex; align-items: center; justify-content: center; gap: 5px;">
                        <svg class="orders-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="m21 15-5-5L5 19"/></svg>
                        No photo uploaded yet
                    </span>
                </div>
            @endif
        </div>
    @endif

    <div class="card-footer">
        <div class="footer-actions">
            @if($order->order_status === 'preparing')
                <form method="POST" action="/admin/orders/{{ $order->id }}/ready" class="action-form-row" style="margin: 0; padding: 0; width: 100%; display: flex;">
                    @csrf
                    <button type="submit" class="ready-btn" style="width: 100%;">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="btn-icon" aria-hidden="true">
                            <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                        </svg>
                        Mark As Ready
                    </button>
                </form>
            @endif

            @if($order->order_status === 'ready')
                @if($order->delivery_type === 'delivery')
                    @if($order->driver_id)
                        <div class="assigned-driver-indicator-box" style="background: #F6F2EC; border: 1px solid #DDD5CC; padding: 10px; border-radius: 8px; font-size: 13px; color: #1C1917; text-align: left; display: flex; align-items: center; gap: 8px; box-sizing: border-box; width: 100%;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="width: 14px; height: 14px; fill: #800000; flex-shrink: 0;" aria-hidden="true">
                                <path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                            </svg>
                            <div style="line-height: 1.3;">
                                <span style="color: #5C544E; font-size: 11px; display: block; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px;">Assigned Rider</span>
                                <strong style="color: #1C1917;">{{ $order->driver?->user?->name ?? 'Assigned Courier' }}</strong>
                                <span style="color: #4A4440; font-size: 12px; font-weight: 500;">({{ $order->driver?->phone_number ?? 'No Phone' }})</span>
                            </div>
                        </div>
                    @else
                        <button type="button" class="assign-btn" onclick="openDriverModal({{ $order->id }})" style="width: 100%; background: #1D4ED8; color: #ffffff; border: none; padding: 10px; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="btn-icon" fill="#ffffff" style="width: 14px; height: 14px;" aria-hidden="true">
                                <path d="M19.5 14c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm-15 0c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zm14.12-4.14l-1.92-3.43c-.45-.81-1.3-1.32-2.23-1.32H11.5c-.32 0-.61.18-.76.46l-1.5 2.72L5.8 6.72c-.22-.32-.65-.41-.98-.19L3.13 7.64c-.32.22-.41.65-.19.98l2 2.9c-.16.51-.11 1.07.16 1.54l1.32 2.37c.36.65.99 1.1 1.71 1.25.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71h3.33c.13-.96.95-1.71 1.94-1.71s1.81.75 1.94 1.71H21v-1.15c0-1.75-1.09-3.3-2.76-3.88zM14.5 8h-2l1-1.82L14.5 8z"/>
                            </svg>
                            Assign Driver
                        </button>
                    @endif

                    <form method="POST" action="/admin/orders/{{ $order->id }}/start-delivery" class="action-form-row" style="width: 100%; margin: 0; padding: 0;">
                        @csrf
                        <button type="submit" class="delivery-btn"
                                style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 6px; {{ !$order->driver_id ? 'opacity: 0.55; cursor: not-allowed;' : '' }}"
                                {{ !$order->driver_id ? 'disabled' : '' }}>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" class="btn-icon" aria-hidden="true">
                                <path d="M48 0C21.5 0 0 21.5 0 48V368c0 26.5 21.5 48 48 48H64c0 53 43 96 96 96s96-43 96-96H384c0 53 43 96 96 96s96-43 96-96h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V288 256 237.3c0-17-6.7-33.3-18.7-45.3L512 97.4c-12-12-28.3-18.7-45.3-18.7H416V48c0-26.5-21.5-48-48-48H48zM416 224V144h50.7L512 189.3V224H416zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z"/>
                            </svg>
                            Start Delivery
                        </button>
                    </form>
                @else
                    <form method="POST" action="/admin/orders/{{ $order->id }}/complete" class="action-form-row" style="width: 100%; margin: 0; padding: 0;">
                        @csrf
                        <button type="submit" class="ready-btn" style="width: 100%; background: #15803D; color: #ffffff;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="btn-icon" style="fill: #ffffff;" aria-hidden="true">
                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                            </svg>
                            Complete Order (Picked Up)
                        </button>
                    </form>
                @endif
            @endif

            @if($order->order_status === 'delivery' && $order->delivery_type !== 'delivery')
                <form method="POST" action="/admin/orders/{{ $order->id }}/complete" class="action-form-row">
                    @csrf
                    <button type="submit" class="ready-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="btn-icon" aria-hidden="true">
                            <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                        </svg>
                        Complete Order
                    </button>
                </form>
            @endif

            <button type="button" class="view-details-btn" style="width: 100%;" data-order='@json($orderPayload)'>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" class="btn-icon" style="width: 16px; height: 16px; fill: currentColor; flex-shrink: 0;" aria-hidden="true">
                    <path d="M288 32c-144.8 0-267.8 82.8-320 208 52.2 125.2 175.2 208 320 208s267.8-82.8 320-208C555.8 114.8 432.8 32 288 32zm0 324c-64.1 0-116-51.9-116-116s51.9-116 116-116 116 51.9 116 116-51.9 116-116 116zm0-184c-37.6 0-68 30.4-68 68s30.4 68 68 68 68-30.4 68-68-30.4-68-68-68z"/>
                </svg>
                View Details
            </button>

            @if($order->order_status === 'cancelled')
                <div class="customer-cancelled-action-card" style="margin-top: 4px; display: flex; flex-direction: column; gap: 10px; width: 100%;">
                    @if($order->payment_status === 'refund_pending')
                        <div style="background: #FEF3C7; border: 1px solid #F59E0B; padding: 10px; border-radius: 8px; font-size: 12.5px; color: #92400E; text-align: left; box-sizing: border-box; width: 100%;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 15px; height: 15px; margin-right: 4px; vertical-align: -3px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v4M12 17h.01"/></svg>
                            <strong>Refund Required:</strong> Send money to <strong>{{ $customerPhone }}</strong> via GCash, then upload proof below.
                        </div>

                        <form method="POST" action="/admin/orders/{{ $order->id }}/process-customer-refund" enctype="multipart/form-data" style="margin: 0; display: flex; flex-direction: column; gap: 8px; background: #F6F2EC; border: 1px solid #DDD5CC; padding: 12px; border-radius: 8px; box-sizing: border-box; width: 100%;">
                            @csrf
                            <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                <label for="refund_ref_{{ $order->id }}" style="font-size: 11.5px; font-weight: 700; color: #4A4440;">GCash Return Ref Code (13 Digits)</label>
                                <input type="text" id="refund_ref_{{ $order->id }}" name="refund_reference_number" placeholder="13-digit GCash reference" style="min-height: 44px; padding: 8px 10px; border: 1px solid #7D7168; border-radius: 6px; font-size: 13px;" required>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 4px; text-align: left;">
                                <label for="refund_img_{{ $order->id }}" style="font-size: 11.5px; font-weight: 700; color: #4A4440;">Upload Refund Screenshot</label>
                                <input type="file" id="refund_img_{{ $order->id }}" name="refund_receipt_image" accept="image/jpeg,image/png,image/webp" style="font-size: 12px;" required>
                            </div>
                            <button type="submit" style="min-height: 44px; background: #15803D; color: #ffffff; border: none; border-radius: 6px; padding: 8px 12px; font-size: 12.5px; font-weight: 700; cursor: pointer; margin-top: 4px; width: 100%;">
                                Complete Refund Transfer
                            </button>
                        </form>
                    @else
                        <div style="background: #ECFDF5; border: 1px solid #A7F3D0; padding: 10px; border-radius: 8px; font-size: 12.5px; color: #065F46; text-align: left; font-weight: 600; width: 100%; box-sizing: border-box;">
                            <span style="display: inline-flex; align-items: center; gap: 5px;">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="m5 8 2 2 4-4"/></svg>
                                Refund processed successfully.
                            </span>
                            <span style="font-size: 11px; display: block; color: #065F46; margin-top: 2px; font-weight: 600;">Ref Code: {{ $order->refund_reference_number }}</span>

                            @if(!\App\Models\Order::isImagePurged($order->refund_receipt_image))
                                <button type="button" onclick="openReceiptModal('{{ asset('storage/' . $order->refund_receipt_image) }}')" style="margin-top: 8px; min-height: 44px; width: 100%; background: #ffffff; border: 1px solid #065F46; color: #065F46; padding: 8px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; box-sizing: border-box;">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/></svg>
                                    View Refund Slip
                                </button>
                            @else
                                <span style="display: block; margin-top: 6px; font-size: 11px; color: #065F46; font-style: italic; font-weight: 500;">Refund proof deleted to save storage</span>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
