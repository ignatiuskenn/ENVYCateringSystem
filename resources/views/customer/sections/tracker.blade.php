<div id="trackerScreen" style="display:none;">
    <div class="tracker-container">
        <div class="tracker-active-section">
            <h2 class="tracker-section-title">Active Trackers</h2>

            @forelse (($activeOrders ?? ($orders ?? collect())) as $order)
                <article class="tracker-card">
                    <div class="tracker-header">
                        <h3 class="tracker-item-heading">
                            @foreach ($order->items as $item)
                                {{ $item->item_name }}@if (!$loop->last)<br>@endif
                            @endforeach
                        </h3>
                        <span class="tracker-status">
                            {{ strtoupper($order->order_status) }}
                        </span>
                    </div>

                    <div class="customer-card-tracking-line">
                        <span class="tracker-code-pill">
                            #{{ $order->tracking_number }}
                        </span>
                    </div>

                    <div class="tracker-info">
                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->pickup_date)->format('M d, Y') }}</p>
                        <p><strong>Total:</strong> &#8369;{{ number_format($order->total_amount, 2) }}</p>
                    </div>

                    @if ($order->order_status === 'rejected' || $order->order_status === 'cancelled')
                        @php $isRefundComplete = $order->payment_status === 'refunded' && $order->order_status !== 'rejected'; @endphp
                        <div class="customer-rejection-alert {{ $isRefundComplete ? 'is-refunded' : 'is-cancelled' }}">
                            <p class="rejection-alert-title">
                                @if ($order->order_status === 'rejected' && $order->payment_status === 'refunded')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    <span>Date Full</span>
                                @elseif ($order->order_status === 'rejected')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    <span>Rejected</span>
                                @elseif ($order->payment_status === 'refunded')
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <span>Refund Completed</span>
                                @else
                                    <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                    <span>Cancelled</span>
                                @endif
                            </p>

                            <p class="rejection-alert-copy">
                                @if ($order->order_status === 'rejected')
                                    {{ $order->rejection_reason ?? 'We are sorry, but our kitchen is already full for this date. We sent your GCash refund back.' }}
                                @elseif ($order->payment_status === 'refunded')
                                    Refund completed. Please check your refund receipt slip below.
                                @else
                                    {{ $order->rejection_reason ?? 'Your reservation was cancelled. Please wait for admin to send your refund.' }}
                                @endif
                            </p>

                            @if ($order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image))
                                <div class="refund-slip-wrap">
                                    <span class="refund-ref-label">
                                        Refund Ref: {{ $order->refund_reference_number }}
                                    </span>
                                    <button
                                        type="button"
                                        class="view-refund-slip-btn"
                                        onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')"
                                    >
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                        <span>View Refund Slip</span>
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
                                    <span>Enjoy Your Food</span>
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
                                    <span>Enjoy Your Food</span>
                                </div>
                            @endif
                        </div>

                        @if ($order->canBeCancelledByCustomer())
                            <div class="tracker-cancel-action-row">
                                <form method="POST" action="/customer/orders/{{ $order->id }}/cancel-reservation" data-prevent-double-submit onsubmit="return confirm('Are you sure you want to cancel this catering reservation? Your order will be cancelled immediately, and our admin team will process your GCash refund.')">
                                    @csrf
                                    <button type="submit" class="customer-cancel-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM175 175c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                                        <span>Cancel Catering Reservation</span>
                                    </button>
                                </form>
                            </div>
                        @elseif (in_array($order->order_status, ['new', 'preparing'], true))
                            <div class="tracker-lockout-notice-box">
                                <p>
                                    <strong class="lockout-heading">
                                        <svg class="tracker-inline-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                        Locked
                                    </strong>
                                    Cannot cancel within {{ config('ilaanju.cancellation_lock_days', 5) }} days of the event. Please call or text <strong>{{ $setting->contact_number ?? config('ilaanju.default_contact_number') }}</strong> to coordinate changes.
                                </p>
                            </div>
                        @endif
                    @endif
                </article>
            @empty
                <div class="tracker-empty-card">
                    <h3>No active orders right now</h3>
                    <p>When you place a food tray booking or delivery order, its live status will appear here.</p>
                    <button type="button" class="tracker-browse-btn" onclick="showCustomerTab('menu')">Browse Menu</button>
                </div>
            @endforelse
        </div>

        @if (($historicalOrders ?? collect())->isNotEmpty())
            <div class="tracker-history-section">
                <h2 class="tracker-history-heading">Order History</h2>

                <div class="tracker-history-list">
                    @foreach ($historicalOrders as $order)
                        <div class="history-item-row">
                            <div>
                                <div class="history-item-title">
                                    @foreach ($order->items as $item)
                                        {{ $item->item_name }}@if (!$loop->last), @endif
                                    @endforeach
                                </div>

                                <span class="history-item-date">
                                    @if ($order->order_status === 'completed')
                                        {{ $order->delivery_type === 'pickup' ? 'Picked up on' : 'Delivered on' }}
                                    @elseif ($order->order_status === 'rejected')
                                        Rejected on
                                    @else
                                        Cancelled on
                                    @endif
                                    {{ \Carbon\Carbon::parse($order->updated_at)->format('M d, Y h:i A') }}
                                </span>

                                <span class="history-tracking-pill">
                                    #{{ $order->tracking_number }}
                                </span>
                            </div>

                            <div class="history-item-right">
                                <strong class="history-amount {{ in_array($order->order_status, ['rejected', 'cancelled'], true) ? 'is-muted' : 'is-success' }}">
                                    &#8369;{{ number_format($order->total_amount, 2) }}
                                </strong>

                                @if ($order->order_status === 'completed')
                                    <span class="history-badge is-completed">Completed</span>
                                @elseif ($order->order_status === 'cancelled')
                                    @php $hasRefundSlip = $order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image); @endphp
                                    @if ($hasRefundSlip)
                                        <button type="button" class="history-badge is-cancelled is-interactive" onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')">
                                            <span>Cancelled</span>
                                            <svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                        </button>
                                    @else
                                        <span class="history-badge is-cancelled">Cancelled</span>
                                    @endif
                                @elseif ($order->payment_status === 'refunded' && ! \App\Models\Order::isImagePurged($order->refund_receipt_image))
                                    <button type="button" class="history-badge is-full is-interactive" onclick="openReceipt('{{ asset('storage/' . $order->refund_receipt_image) }}')">
                                        <span>Date Full</span>
                                        <svg class="history-badge-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                    </button>
                                @else
                                    <span class="history-badge is-cancelled">Rejected</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
