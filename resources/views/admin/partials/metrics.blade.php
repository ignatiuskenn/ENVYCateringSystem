<div class="metrics-grid">
    <div class="metric-card">
        <h3>New Orders Today</h3>
        <h2>{{ $newOrdersToday }}</h2>
    </div>

    <div class="metric-card">
        <h3>Kitchen Orders</h3>
        <h2>{{ $kitchenOrders }}</h2>
    </div>

    <div class="metric-card">
        <h3>Revenue Today</h3>
        <h2>₱{{ number_format($revenueToday, 2) }}</h2>
    </div>

    <div class="metric-card">
        <h3>Reservations</h3>
        <h2>{{ $reservations }}</h2>
    </div>
</div>
