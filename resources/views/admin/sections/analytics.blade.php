<div id="analytics" class="dashboard-section" style="display:none;">
    @php
        $totalSixMonths = array_sum($sixMonthsRevenueData);
        $avgSixMonths = count($sixMonthsRevenueData) > 0 ? $totalSixMonths / count($sixMonthsRevenueData) : 0;
        $peakVal = count($sixMonthsRevenueData) > 0 ? max($sixMonthsRevenueData) : 0;
        $peakIndex = array_search($peakVal, $sixMonthsRevenueData, true);
        $peakMonthLabel = $sixMonthsLabels[$peakIndex] ?? 'N/A';
        $maxRevenue = (float) ($chartMetrics['maxRevenue'] ?? 1000);
        $points = $chartMetrics['points'] ?? [];
        $maxDishQty = max(1, (int) ($topSellingItems->max('total_qty') ?? 1));
    @endphp

    <div class="analytics-main-layout">
        <div class="analytics-header-banner">
            <div class="analytics-title-group">
                <h2 class="analytics-heading-title">
                    <span class="title-accent-icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    </span>
                    Business Analytics &amp; Revenue Summary
                </h2>
                <p class="analytics-subheading-caption">Completed sales, fulfillment channels, and top ordered items</p>
            </div>
            <div class="analytics-live-status-pill">
                <span class="analytics-live-pulse-dot" aria-hidden="true"></span>
                <span>Live Data</span>
            </div>
        </div>

        <div class="analytics-control-bar">
            <form method="GET" action="{{ url()->current() }}" class="filter-form-group">
                <input type="hidden" name="tab" value="analytics">

                <div class="filter-input-wrapper">
                    <select name="filter_month" class="analytics-dropdown-select" aria-label="Filter month">
                        <option value="all" @selected((string) $filterMonth === 'all')>All Months</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((string) $filterMonth === (string) $m)>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="filter-input-wrapper">
                    <select name="filter_year" class="analytics-dropdown-select" aria-label="Filter year">
                        @for ($y = (int) date('Y'); $y >= (int) date('Y') - 3; $y--)
                            <option value="{{ $y }}" @selected((int) $filterYear === $y)>Year {{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <button type="submit" class="analytics-filter-submit-btn">
                    Apply Filter
                </button>
            </form>

            <a href="?tab=analytics&filter_month={{ $filterMonth }}&filter_year={{ $filterYear }}&download_csv=true" class="analytics-export-excel-btn">
                Export Spreadsheet (.CSV)
            </a>
        </div>

        <div class="metrics-counters-deck">
            <button
                type="button"
                class="analytics-kpi-card analytics-kpi-btn"
                id="btnGrossSalesCard"
                aria-expanded="false"
                aria-controls="revenueBreakdownSection"
                title="Click to view detailed monthly ledger"
            >
                <div>
                    <div class="kpi-top-row">
                        <span class="kpi-title-caption">Gross Food Sales</span>
                    </div>
                    <div class="kpi-value-text">&#8369;{{ number_format($analyticsGrossSales, 2) }}</div>
                </div>
                <div class="kpi-footer-meta">
                    <span class="kpi-chip-pill" style="background: #F6F2EC; color: #4A4440;">Net of rider fees</span>
                    <span class="kpi-toggle-hint">View Ledger</span>
                </div>
            </button>

            <div class="analytics-kpi-card">
                <div>
                    <div class="kpi-top-row">
                        <span class="kpi-title-caption">Total Completed</span>
                    </div>
                    <div class="kpi-value-text">{{ number_format($analyticsTicketCount) }} <span style="font-size: 16px; font-weight: 600; color: #5C544E;">Orders</span></div>
                </div>
                <div class="kpi-footer-meta">
                    <span class="kpi-chip-pill" style="background: #EFF6FF; color: #1E40AF;">Finalized orders</span>
                    <span style="font-size: 11.5px; color: #5C544E;">Filter period</span>
                </div>
            </div>

            <div class="analytics-kpi-card">
                <div>
                    <div class="kpi-top-row">
                        <span class="kpi-title-caption">Top Delivery Area</span>
                    </div>
                    <div class="kpi-value-text" style="font-size: 21px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $analyticsTopAreaLabel }}">
                        {{ $analyticsTopAreaLabel }}
                    </div>
                </div>
                <div class="kpi-footer-meta">
                    <span class="kpi-chip-pill" style="background: #FEF3C7; color: #92400E;">{{ $analyticsTopAreaRuns }} drop-offs</span>
                    <span style="font-size: 11.5px; color: #5C544E;">Top hotspot</span>
                </div>
            </div>

            <div class="analytics-kpi-card">
                <div>
                    <div class="kpi-top-row">
                        <span class="kpi-title-caption">New Customers</span>
                    </div>
                    <div class="kpi-value-text">+{{ number_format($analyticsNewCustomersCount) }}</div>
                </div>
                <div class="kpi-footer-meta">
                    <span class="kpi-chip-pill" style="background: #FFF5F5; color: #800000;">First-time buyers</span>
                    <span style="font-size: 11.5px; color: #5C544E;">Growth</span>
                </div>
            </div>
        </div>

        <div id="revenueBreakdownSection" style="display: none;">
            <div class="ledger-panel-header">
                <div>
                    <h3 class="ledger-panel-title">Detailed Monthly Sales Ledger</h3>
                    <span style="font-size: 12px; color: #5C544E; font-weight: 500;">Completed order records matching the selected period filter</span>
                </div>
                <button type="button" class="ledger-close-btn" id="btnCloseRevenueBreakdown" title="Close ledger panel">
                    Hide Ledger
                </button>
            </div>

            <div class="ledger-table-wrap">
                <table class="analytics-ledger-table">
                    <thead>
                        <tr>
                            <th>Tracking ID</th>
                            <th>Customer Name</th>
                            <th>Ordered Menu Dishes</th>
                            <th style="text-align: center;">Fulfillment</th>
                            <th style="text-align: right;">Food Sales</th>
                            <th style="text-align: right;">Rider Fee</th>
                            <th style="text-align: right;">Grand Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ledgerOrders as $salesOrder)
                            <tr>
                                <td><span class="tracking-chip">#{{ $salesOrder->tracking_number }}</span></td>
                                <td style="font-weight: 600; color: #1C1917;">{{ $salesOrder->customerDisplayName() }}</td>
                                <td style="max-width: 260px; line-height: 1.4; color: #4A4440;">
                                    @foreach ($salesOrder->items as $salesItem)
                                        <div style="margin-bottom: 2px;">&bull; {{ $salesItem->item_name }} <strong style="color: #1C1917;">(x{{ $salesItem->quantity }})</strong></div>
                                    @endforeach
                                </td>
                                <td style="text-align: center;">
                                    @if ($salesOrder->delivery_type === 'pickup')
                                        <span class="fulfillment-pill" style="background: #EFF6FF; color: #1E40AF; border: 1px solid #BFDBFE;">Store Pickup</span>
                                    @else
                                        <span class="fulfillment-pill" style="background: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;">Home Delivery</span>
                                    @endif
                                </td>
                                <td style="text-align: right; font-weight: 600; color: #1C1917; font-variant-numeric: tabular-nums;">
                                    &#8369;{{ number_format((float) $salesOrder->foodSubtotal(), 2) }}
                                </td>
                                <td style="text-align: right; color: #5C544E; font-variant-numeric: tabular-nums;">
                                    &#8369;{{ number_format($salesOrder->delivery_fee ?? 0, 2) }}
                                </td>
                                <td style="text-align: right; font-weight: 800; color: #800000; font-variant-numeric: tabular-nums;">
                                    &#8369;{{ number_format($salesOrder->total_amount, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding: 32px; color: #5C544E; text-align: center;">
                                    No completed revenue entries found for this period filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="analytics-card-surface">
            <div>
                <div class="card-surface-header">
                    <div class="card-surface-title-group">
                        <h3 class="card-surface-title">How have food sales trended over the last 6 months?</h3>
                        <p class="card-surface-subtitle">Monthly completed food revenue (excluding rider delivery fees)</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="card-header-badge"><strong>Peak:</strong> &#8369;{{ number_format($peakVal, 0) }} ({{ $peakMonthLabel }})</span>
                        <span class="card-header-badge"><strong>Avg:</strong> &#8369;{{ number_format($avgSixMonths, 0) }} / mo</span>
                        <span class="card-header-badge" style="background: #FFF5F5; border-color: #F5C2C2; color: #800000;"><strong>6-Mo Total:</strong> &#8369;{{ number_format($totalSixMonths, 0) }}</span>
                    </div>
                </div>

                <div class="line-chart-stage-box">
                    <svg viewBox="0 0 720 215" class="line-chart-svg-canvas" preserveAspectRatio="xMidYMid meet" role="img" aria-label="6-month food sales line chart">
                        <defs>
                            <linearGradient id="salesAreaGradient" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#800000" stop-opacity="0.22" />
                                <stop offset="80%" stop-color="#800000" stop-opacity="0.03" />
                                <stop offset="100%" stop-color="#800000" stop-opacity="0.00" />
                            </linearGradient>
                            <linearGradient id="salesStrokeGradient" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#991B1B" />
                                <stop offset="50%" stop-color="#800000" />
                                <stop offset="100%" stop-color="#650014" />
                            </linearGradient>
                        </defs>

                        <line x1="55" y1="30" x2="680" y2="30" stroke="#DDD5CC" stroke-dasharray="4,4" stroke-width="1" />
                        <text x="48" y="34" text-anchor="end" font-size="10.5" font-weight="600" fill="#5C544E">&#8369;{{ number_format($maxRevenue, 0) }}</text>

                        <line x1="55" y1="100" x2="680" y2="100" stroke="#EAE2D8" stroke-dasharray="4,4" stroke-width="1" />
                        <text x="48" y="104" text-anchor="end" font-size="10.5" font-weight="600" fill="#5C544E">&#8369;{{ number_format($maxRevenue / 2, 0) }}</text>

                        <line x1="55" y1="170" x2="680" y2="170" stroke="#7D7168" stroke-width="1.5" />
                        <text x="48" y="174" text-anchor="end" font-size="10.5" font-weight="600" fill="#5C544E">&#8369;0</text>

                        <path d="{{ $chartMetrics['areaPath'] ?? '' }}" fill="url(#salesAreaGradient)" />
                        <path d="{{ $chartMetrics['linePath'] ?? '' }}" fill="none" stroke="url(#salesStrokeGradient)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" />

                        @foreach ($points as $idx => $pt)
                            <g class="chart-point-marker">
                                <line x1="{{ $pt['x'] }}" y1="30" x2="{{ $pt['x'] }}" y2="170" stroke="#800000" stroke-width="1.5" stroke-dasharray="3,3" class="marker-guideline" />
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="20" fill="transparent" />
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="5.5" fill="#ffffff" stroke="#800000" stroke-width="3" class="marker-outer-dot" />
                                <g class="marker-tooltip">
                                    <rect x="{{ $pt['x'] - 38 }}" y="{{ $pt['y'] - 32 }}" width="76" height="22" rx="6" fill="#1C1917" />
                                    <polygon points="{{ $pt['x'] - 4 }},{{ $pt['y'] - 10 }} {{ $pt['x'] + 4 }},{{ $pt['y'] - 10 }} {{ $pt['x'] }},{{ $pt['y'] - 6 }}" fill="#1C1917" />
                                    <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 17 }}" fill="#ffffff" font-size="10.5" font-weight="700" text-anchor="middle">&#8369;{{ number_format($pt['val'], 0) }}</text>
                                </g>
                                <text x="{{ $pt['x'] }}" y="192" text-anchor="middle" font-size="11" font-weight="600" fill="#4A4440">{{ $sixMonthsLabels[$idx] ?? '' }}</text>
                            </g>
                        @endforeach
                    </svg>
                </div>
            </div>
        </div>

        <div class="analytics-three-col-grid">
            <div class="analytics-card-surface">
                <div>
                    <div class="card-surface-header">
                        <div class="card-surface-title-group">
                            <h3 class="card-surface-title">Top Best-Selling Menu Items</h3>
                            <p class="card-surface-subtitle">Highest volume ordered dishes</p>
                        </div>
                        <span class="card-header-badge">Top 5</span>
                    </div>

                    <div class="leaderboard-list-stack">
                        @forelse ($topSellingItems as $index => $item)
                            @php
                                $rankClass = match ($index) {
                                    0 => 'rank-gold',
                                    1 => 'rank-silver',
                                    2 => 'rank-bronze',
                                    default => 'rank-default',
                                };
                                $dishPct = ($item->total_qty / $maxDishQty) * 100;
                            @endphp
                            <div class="leaderboard-row-item">
                                <div class="leaderboard-rank-badge {{ $rankClass }}">{{ $index + 1 }}</div>
                                <div class="leaderboard-info-block">
                                    <span class="leaderboard-dish-title" title="{{ $item->item_name }}">{{ $item->item_name }}</span>
                                    <div class="leaderboard-dish-track">
                                        <div class="leaderboard-dish-fill" style="width: {{ $dishPct }}%;"></div>
                                    </div>
                                </div>
                                <span class="leaderboard-qty-pill">{{ $item->total_qty }} trays</span>
                            </div>
                        @empty
                            <div style="text-align: center; color: #5C544E; padding: 32px 16px;">
                                No completed orders logged for this period filter.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="analytics-card-surface">
                <div>
                    <div class="card-surface-header">
                        <div class="card-surface-title-group">
                            <h3 class="card-surface-title">Fulfillment Channels</h3>
                            <p class="card-surface-subtitle">Delivery vs. Pickup split</p>
                        </div>
                        <span class="card-header-badge">{{ $analyticsDeliveryCount + $analyticsPickupCount }} Total</span>
                    </div>

                    <div class="distribution-visual-container">
                        <div class="ratio-segmented-track">
                            <div class="ratio-segment-fill" style="width: {{ $analyticsRatios['deliveryPct'] ?? 0 }}%; background: #1D4ED8;"></div>
                            <div class="ratio-segment-fill" style="width: {{ $analyticsRatios['pickupPct'] ?? 0 }}%; background: #15803D;"></div>
                        </div>

                        <div class="ratio-subcards-deck">
                            <div class="ratio-mini-card">
                                <div class="ratio-card-header-line"><span>Delivery</span><span class="ratio-dot-indicator" style="background: #1D4ED8;"></span></div>
                                <div class="ratio-huge-pct" style="color: #1E40AF;">{{ $analyticsRatios['deliveryPct'] ?? 0 }}%</div>
                                <span class="ratio-sub-count">{{ $analyticsDeliveryCount }} orders</span>
                            </div>

                            <div class="ratio-mini-card">
                                <div class="ratio-card-header-line"><span>Pickup</span><span class="ratio-dot-indicator" style="background: #15803D;"></span></div>
                                <div class="ratio-huge-pct" style="color: #065F46;">{{ $analyticsRatios['pickupPct'] ?? 0 }}%</div>
                                <span class="ratio-sub-count">{{ $analyticsPickupCount }} pickups</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="analytics-card-surface">
                <div>
                    <div class="card-surface-header">
                        <div class="card-surface-title-group">
                            <h3 class="card-surface-title">Booking Types</h3>
                            <p class="card-surface-subtitle">Advance vs. Same-day orders</p>
                        </div>
                        <span class="card-header-badge">{{ $analyticsReserveCount + $analyticsRegularCount }} Total</span>
                    </div>

                    <div class="distribution-visual-container">
                        <div class="ratio-segmented-track">
                            <div class="ratio-segment-fill" style="width: {{ $analyticsRatios['reservePct'] ?? 0 }}%; background: #800000;"></div>
                            <div class="ratio-segment-fill" style="width: {{ $analyticsRatios['regularPct'] ?? 0 }}%; background: #B45309;"></div>
                        </div>

                        <div class="ratio-subcards-deck">
                            <div class="ratio-mini-card">
                                <div class="ratio-card-header-line"><span>Reservation</span><span class="ratio-dot-indicator" style="background: #800000;"></span></div>
                                <div class="ratio-huge-pct" style="color: #800000;">{{ $analyticsRatios['reservePct'] ?? 0 }}%</div>
                                <span class="ratio-sub-count">{{ $analyticsReserveCount }} bookings</span>
                            </div>

                            <div class="ratio-mini-card">
                                <div class="ratio-card-header-line"><span>Instant</span><span class="ratio-dot-indicator" style="background: #B45309;"></span></div>
                                <div class="ratio-huge-pct" style="color: #92400E;">{{ $analyticsRatios['regularPct'] ?? 0 }}%</div>
                                <span class="ratio-sub-count">{{ $analyticsRegularCount }} orders</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
