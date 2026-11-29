<div id="orders" class="dashboard-section">
    @include('admin.partials.capacity-calendar')

    <div class="orders-management-header">
        <div>
            <h2 class="orders-management-title">Order Management</h2>
            <p class="orders-management-caption">Review incoming orders and track fulfillment progress.</p>
        </div>

        <button type="button" class="orders-add-call-btn" onclick="openManualOrderModal()" style="background: #800000; color: #ffffff; border: none; border-radius: 8px; padding: 10px 14px; font-weight: 700; font-size: 13px; display: flex; align-items: center; gap: 6px; cursor: pointer;">
            <svg style="width: 14px; height: 14px; fill: #ffffff;" viewBox="0 0 448 512" aria-hidden="true"><path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z"/></svg>
            Add Call Order
        </button>
    </div>

    <form method="GET" action="/admin" class="order-filters">
        <input type="text" id="adminOrderSearchInput" name="search" placeholder="Search customer or tracking..." value="{{ request('search') }}" aria-label="Search orders">
        <input type="date" name="date" value="{{ request('date') }}" aria-label="Filter by event date">
        <button type="submit">Search / Filter</button>

        <div style="display: flex; align-items: center; gap: 12px;">
            <a href="/admin" class="clear-filter-btn">Clear Filters</a>
        </div>
    </form>

    <div class="order-tabs" role="group" aria-label="Order status filters">
        <button type="button" class="active" aria-pressed="true" onclick="filterOrders('all', this)">All Active</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('new', this)">New ({{ $newOrdersCount }})</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('preparing', this)">Preparing ({{ $preparingOrdersCount }})</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('ready', this)">Ready ({{ $readyOrdersCount }})</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('delivery', this)">Delivering ({{ $deliveryOrdersCount }})</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('completed', this)">Completed ({{ $completedOrdersCount }})</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('cancelled', this)">Cancelled ({{ config('ilaanju.rolling_queue_days', 30) }} Days)</button>
        <button type="button" aria-pressed="false" onclick="filterOrders('rejected', this)">Rejected ({{ config('ilaanju.rolling_queue_days', 30) }} Days)</button>
    </div>

    <div class="order-grid">
        @forelse ($orders as $order)
            @include('admin.partials.order-card', ['order' => $order])
        @empty
            <div class="orders-empty-state" role="status">
                <strong>No orders match your current search</strong>
                Try clearing filters or switching order status tabs.
            </div>
        @endforelse

        <div id="ordersEmptyState" role="status" style="display: none;">
            <strong>No orders in this queue</strong>
            Switch tabs or clear active search filters to inspect other orders.
        </div>
    </div>
</div>
