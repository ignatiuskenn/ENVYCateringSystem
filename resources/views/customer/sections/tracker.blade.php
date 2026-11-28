<div id="trackerScreen" style="display:none;">
    <div class="tracker-container" style="max-width: 1200px; margin: 0 auto; padding: 15px; box-sizing: border-box; display: flex; flex-direction: column; gap: 20px;">
        <div class="tracker-active-section">
            <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 15px; font-weight: 700; color: #800000; text-align: left; text-transform: uppercase; letter-spacing: 0.5px;">Active Trackers</h3>

            @forelse (($activeOrders ?? ($orders ?? collect())) as $order)
                <div class="tracker-card" style="margin-bottom: 15px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); text-align: left;">
                    <div class="tracker-header" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                        <h3 style="margin: 0; font-size: 15px; color: #1a202c; font-weight: 700; line-height: 1.4;">
                            @foreach ($order->items as $item)
                                {{ $item->item_name }}
                                @if (!$loop->last)<br>@endif
                            @endforeach
                        </h3>
                        <span class="tracker-status" style="font-size: 11px; font-weight: 700; padding: 4px 8px; border-radius: 6px; background: #f1f5f9; color: #475569;">
                            {{ strtoupper($order->order_status) }}
                        </span>
                    </div>

                    <div class="customer-card-tracking-line" style="margin-bottom: 12px; text-align: left;">
                        <span style="font-size: 11.5px; background: #f8fafc; border: 1px solid #e2e8f0; color: #800000; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-family: monospace; display: inline-block; letter-spacing: 0.5px;">
                            #{{ $order->tracking_number }}
                        </span>
                    </div>

                    <div class="tracker-info" style="margin-bottom: 14px; font-size: 13px; color: #4a5568;">
                        <p style="margin: 4px 0;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->pickup_date)->format('M d, Y') }}</p>
                        <p style="margin: 4px 0;"><strong>Total:</strong> &#8369;{{ number_format($order->total_amount, 2) }}</p>
                    </div>

                    @if ($order->order_status === 'rejected' || $order->order_status === 'cancelled')
                        <div
                            class="customer-rejection-alert"
                            style="margin: 14px 0; padding: 14px; border-radius: 10px; box-sizing: border-box; text-align: left;
                                   background: {{ ($order->payment_status === 'refunded' && $order->order_status !== 'rejected') ? '#f0fdf4' : '#fff5f5' }};
                                   border: 1px solid {{ ($order->payment_status === 'refunded' && $order->order_status !== 'rejected') ? '#bbf7d0' : '#fecaca' }};"
                        >
                            <p style="margin: 0 0 6px 0; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 6px;
                                      color: {{ ($order->payment_status === 'refunded' && $order->order_status !== 'rejected') ? '#16a34a' : '#dc2626' }};">
                                @if ($order->order_status === 'rejected' && $order->payment_status === 'refunded')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg> Date Full
                                @elseif ($order->order_status === 'rejected')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Rejected
                                @elseif ($order->payment_status === 'refunded')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Refund Completed
                                @else
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Cancelled
                                @endif
                            </p>

                            <p style="margin: 0; font-size: 12.5px; color: #4b5563; line-height: 1.4;">
                                @if ($order->order_status === 'rejected')
                                    {{ $order->rejection_reason ?? 'We are sorry, but our kitchen is already full for this date. We sent your GCash refund back.' }}
                                @elseif ($order->payment_status === 'refunded')
                                    Refund completed. Please check your receipt below.
                                @else
                                    {{ $order->rejection_reason ?? 'Your reservation was cancelled. Please wait for admin to send your refund.' }}
                                @endif
                            </p>

                            @if ($order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image))
                                <div style="border-top: 1px dashed {{ ($order->order_status !== 'rejected') ? '#86efac' : '#fca5a5' }}; padding-top: 10px; margin-top: 10px;">
                                    <span style="font-size: 11px; color: #718096; display: block; margin-bottom: 6px; font-weight: 600;">
                                        Refund Ref: {{ $order->refund_reference_number }}
                                    </span>
                                    <button
                                        type="button"
                                        class="view-refund-slip-btn"
                                        style="width: 100%; border: none; background: #800000; color: #ffffff; font-weight: 700; font-size: 12px; padding: 10px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;"
                                        onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')"
                                    >
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg> View Refund Slip
                                    </button>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="tracker-progress">
                            @if ($order->delivery_type === 'pickup')
                                <div class="tracker-step {{ in_array($order->order_status, ['new', 'preparing', 'ready', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                                    <span>Verifying Payment</span>
                                </div>
                                <div class="tracker-line {{ in_array($order->order_status, ['preparing', 'ready', 'completed'], true) ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ in_array($order->order_status, ['preparing', 'ready', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg></div>
                                    <span>Kitchen Prep</span>
                                </div>
                                <div class="tracker-line {{ in_array($order->order_status, ['ready', 'completed'], true) ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ in_array($order->order_status, ['ready', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                                    <span>Ready for Pickup</span>
                                </div>
                                <div class="tracker-line {{ $order->order_status === 'completed' ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ $order->order_status === 'completed' ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
                                    <span>Enjoy Your Food!</span>
                                </div>
                            @else
                                <div class="tracker-step {{ in_array($order->order_status, ['new', 'preparing', 'ready', 'delivery', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                                    <span>Verifying Payment</span>
                                </div>
                                <div class="tracker-line {{ in_array($order->order_status, ['preparing', 'ready', 'delivery', 'completed'], true) ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ in_array($order->order_status, ['preparing', 'ready', 'delivery', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg></div>
                                    <span>Kitchen Prep</span>
                                </div>
                                <div class="tracker-line {{ in_array($order->order_status, ['ready', 'delivery', 'completed'], true) ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ in_array($order->order_status, ['ready', 'delivery', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></div>
                                    <span>Ready</span>
                                </div>
                                <div class="tracker-line {{ in_array($order->order_status, ['delivery', 'completed'], true) ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ in_array($order->order_status, ['delivery', 'completed'], true) ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg></div>
                                    <span>Out For Delivery</span>
                                </div>
                                <div class="tracker-line {{ $order->order_status === 'completed' ? 'active' : '' }}"></div>

                                <div class="tracker-step {{ $order->order_status === 'completed' ? 'active' : '' }}">
                                    <div class="tracker-circle"><svg class="tracker-step-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg></div>
                                    <span>Enjoy Your Food!</span>
                                </div>
                            @endif
                        </div>

                        @if ($order->canBeCancelledByCustomer())
                            <div class="tracker-cancel-action-row" style="margin-top: 18px; width: 100%;">
                                <form method="POST" action="/customer/orders/{{ $order->id }}/cancel-reservation" data-prevent-double-submit onsubmit="return confirm('Are you sure you want to cancel this catering reservation? Your order will be cancelled immediately, and our admin team will process your GCash refund.')">
                                    @csrf
                                    <button type="submit" class="customer-cancel-btn" style="width: 100%; border: 1px solid #fecaca; background: #fff5f5; color: #dc2626; padding: 12px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="width: 14px; height: 14px; fill: #dc2626;" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                                        Cancel Catering Reservation
                                    </button>
                                </form>
                            </div>
                        @elseif (in_array($order->order_status, ['new', 'preparing'], true))
                            <div class="tracker-lockout-notice-box" style="margin-top: 18px; width: 100%; background: #fffbeb; border: 1px solid #fde68a; border-radius: 10px; padding: 14px; box-sizing: border-box;">
                                <p style="margin: 0; font-size: 12.5px; color: #78350f; font-weight: 500; line-height: 1.5;">
                                    <strong style="color: #b45309; font-size: 13.5px; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;"><svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg> Locked</strong>
                                    Cannot cancel within {{ config('ilaanju.cancellation_lock_days', 5) }} days of the event. Please call or text <strong>{{ $setting->contact_number ?? config('ilaanju.default_contact_number') }}</strong> to talk to us.
                                </p>
                            </div>
                        @endif
                    @endif
                </div>
            @empty
                <div class="empty-card" style="background: #ffffff; border: 1px dashed #cccccc; padding: 24px; text-align: center; border-radius: 12px; color: #666; font-size: 14px;">
                    No active delivery orders currently tracking.
                </div>
            @endforelse
        </div>

        @if (($historicalOrders ?? collect())->isNotEmpty())
            <div class="tracker-history-section" style="margin-top: 10px; margin-bottom: 80px;">
                <h3 style="margin-top: 0; margin-bottom: 12px; font-size: 15px; font-weight: 700; color: #555555; text-align: left; text-transform: uppercase; letter-spacing: 0.5px;">Order History</h3>

                <div class="tracker-history-list">
                    @foreach ($historicalOrders as $order)
                        <div class="history-item-row" style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.02); text-align: left;">
                            <div>
                                <div style="font-weight: 700; color: #2d3748; font-size: 14px; margin-bottom: 3px; line-height: 1.3;">
                                    @foreach ($order->items as $item)
                                        {{ $item->item_name }}@if (!$loop->last), @endif
                                    @endforeach
                                </div>

                                <span style="font-size: 12px; color: #718096; display: block; margin-bottom: 2px;">
                                    @if ($order->order_status === 'completed')
                                        {{ $order->delivery_type === 'pickup' ? 'Picked up on' : 'Delivered on' }}
                                    @elseif ($order->order_status === 'rejected')
                                        Rejected on
                                    @else
                                        Cancelled on
                                    @endif
                                    {{ \Carbon\Carbon::parse($order->updated_at)->format('M d, Y h:i A') }}
                                </span>

                                <span style="font-size: 11px; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 6px; font-weight: 600;">
                                    #{{ $order->tracking_number }}
                                </span>
                            </div>

                            <div style="text-align: right; flex-shrink: 0; padding-left: 10px; display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
                                <strong style="color: {{ in_array($order->order_status, ['rejected', 'cancelled'], true) ? '#64748b' : '#16a34a' }}; font-size: 15px; display: block;">
                                    &#8369;{{ number_format($order->total_amount, 2) }}
                                </strong>

                                @if ($order->order_status === 'completed')
                                    <span style="font-size: 10px; background: #d1fae5; color: #065f46; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase;">Completed</span>
                                @elseif ($order->order_status === 'cancelled')
                                    @php $hasRefundSlip = $order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image); @endphp
                                    <span
                                        style="font-size: 10px; background: #fee2e2; color: #b91c1c; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase; display: inline-flex; align-items: center; gap: 4px; {{ $hasRefundSlip ? 'cursor: pointer;' : '' }}"
                                        @if ($hasRefundSlip) onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')" @endif
                                    >
                                        Cancelled
                                        @if ($hasRefundSlip)
                                            <svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                        @endif
                                    </span>
                                @elseif ($order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image))
                                    <span
                                        style="font-size: 10px; background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;"
                                        onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')"
                                    >
                                        Date Full
                                        <svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                    </span>
                                @else
                                    <span style="font-size: 10px; background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 20px; font-weight: 700; text-transform: uppercase;">Rejected</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
