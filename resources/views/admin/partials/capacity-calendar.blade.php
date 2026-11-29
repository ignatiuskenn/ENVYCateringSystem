@php
    $maxCapLimit = $setting?->dailyCapacity() ?? ($setting->max_orders_per_day ?? config('ilaanju.default_max_orders_per_day', 5));
@endphp

<div class="capacity-calendar-card" style="background: #ffffff; border: 1px solid #EAE2D8; border-radius: 12px; padding: 20px; margin-bottom: 24px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02); text-align: left; box-sizing: border-box; width: 100%;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 2px solid #F6F2EC; padding-bottom: 10px; flex-wrap: wrap; gap: 8px;">
        <h3 class="orders-calendar-title" style="margin: 0;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            {{ \Carbon\Carbon::create($year, $month, 1)->format('F Y') }}
        </h3>
        <span style="font-size: 11.5px; font-weight: 600; color: #4A4440; background: #F6F2EC; padding: 3px 10px; border-radius: 20px; border: 1px solid #DDD5CC;">
            Cap Limit: <strong>{{ $maxCapLimit }} Orders</strong>
        </span>
    </div>

    <div class="calendar-container-grid" style="text-align: center; font-weight: 700; color: #4A4440; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; background: #F6F2EC; border-radius: 6px;">
        <div class="calendar-header-day">Sun</div>
        <div class="calendar-header-day">Mon</div>
        <div class="calendar-header-day">Tue</div>
        <div class="calendar-header-day">Wed</div>
        <div class="calendar-header-day">Thu</div>
        <div class="calendar-header-day">Fri</div>
        <div class="calendar-header-day">Sat</div>
    </div>

    <div class="calendar-container-grid">
        @for($i = 0; $i < $firstDayOfWeek; $i++)
            <div style="background: #F6F2EC; border-radius: 6px; opacity: 0.5;"></div>
        @endfor

        @for($day = 1; $day <= $daysInMonth; $day++)
            @php
                $formattedDateKey = sprintf('%04d-%02d-%02d', $year, $month, $day);
                $dayOrdersCollection = $calendarOrders->get($formattedDateKey) ?: collect();
                $activeKitchenLoadCount = $dayOrdersCollection->filter(function ($ord) {
                    return !in_array($ord->order_status, ['cancelled', 'rejected'], true);
                })->count();
                $isFullBooked = $activeKitchenLoadCount >= $maxCapLimit;
            @endphp

            <div class="calendar-day-box"
                tabindex="0"
                role="button"
                aria-label="{{ \Carbon\Carbon::parse($formattedDateKey)->format('F j, Y') }}: {{ $activeKitchenLoadCount }} active {{ \Illuminate\Support\Str::plural('order', $activeKitchenLoadCount) }}"
                style="border-radius: 6px; position: relative; border: 1px solid #DDD5CC; cursor: pointer; display: flex; flex-direction: column; justify-content: space-between; box-sizing: border-box;
                        background: {{ $activeKitchenLoadCount === 0 ? '#ffffff' : ($isFullBooked ? '#FEF2F2' : '#FEF3C7') }};
                        border-color: {{ $activeKitchenLoadCount === 0 ? '#DDD5CC' : ($isFullBooked ? '#FECACA' : '#F59E0B') }};"
                data-date="{{ $formattedDateKey }}">

                <span style="font-weight: 700; color: {{ $isFullBooked ? '#991B1B' : '#1C1917' }};">
                    {{ $day }}
                </span>

                @if($activeKitchenLoadCount > 0)
                    <div class="calendar-badge-indicator"
                        style="font-weight: 700; border-radius: 4px; text-align: center;
                                background: {{ $isFullBooked ? '#B91C1C' : '#B45309' }}; color: #ffffff;">
                        {{ $activeKitchenLoadCount }}{{ $activeKitchenLoadCount === 1 ? ' Ord' : ' Ords' }}
                    </div>
                @endif

                @if($dayOrdersCollection->count() > 0)
                    <div class="calendar-tooltip-panel" style="display: none; position: absolute; bottom: 105%; left: 50%; transform: translateX(-50%); width: 280px; background: #ffffff; border: 1px solid #DDD5CC; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.18); border-radius: 12px; padding: 14px; z-index: 99999; box-sizing: border-box;">
                        <h4 style="margin: 0 0 8px 0; font-size: 12px; text-transform: uppercase; color: #800000; font-weight: 700; border-bottom: 1px dashed #DDD5CC; padding-bottom: 4px; letter-spacing: 0.3px; display: flex; align-items: center; gap: 6px;">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13"/><path d="M3 6h.01M3 12h.01M3 18h.01"/></svg>
                            Bookings Summary
                        </h4>
                        <div style="display: flex; flex-direction: column; gap: 8px; max-height: 200px; overflow-y: auto;">
                            @foreach($dayOrdersCollection as $ord)
                                <div style="font-size: 11.5px; border-bottom: 1px solid #F6F2EC; padding-bottom: 8px; margin-bottom: 4px; line-height: 1.4;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; margin-bottom: 2px;">
                                        <strong style="color: #1C1917;">&bull; {{ $ord->customerDisplayName() }}</strong>

                                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 3px;">
                                            <span style="font-size: 9px; font-weight: 800; padding: 1px 5px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.3px;
                                                        background: {{ $ord->delivery_type === 'pickup' ? '#EFF6FF' : '#ECFDF5' }};
                                                        color: {{ $ord->delivery_type === 'pickup' ? '#1E40AF' : '#065F46' }};">
                                                {{ $ord->delivery_type === 'pickup' ? 'PICKUP' : 'DELIVERY' }}
                                            </span>

                                            <span style="font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.2px; display: inline-flex; align-items: center; gap: 4px;
                                                        color: {{ $ord->order_status === 'completed' ? '#065F46' : (in_array($ord->order_status, ['cancelled','rejected'], true) ? '#991B1B' : '#92400E') }};">
                                                @if($ord->order_status === 'new') New
                                                @elseif($ord->order_status === 'preparing') Preparing
                                                @elseif($ord->order_status === 'ready') Ready
                                                @elseif($ord->order_status === 'delivery') Delivering
                                                @elseif($ord->order_status === 'completed') Completed
                                                @elseif($ord->order_status === 'cancelled') Cancelled
                                                @elseif($ord->order_status === 'rejected') Rejected
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <div style="color: #5C544E; font-family: monospace; font-size: 10.5px; font-weight: 600; margin-bottom: 4px;">#{{ $ord->tracking_number }}</div>

                                    <div style="background: #F6F2EC; padding: 4px 6px; border-radius: 4px; border: 1px solid #EAE2D8; color: #4A4440; font-size: 11px;">
                                        @foreach($ord->items as $itm)
                                            <div style="display: flex; justify-content: space-between;">
                                                <span>{{ $itm->item_name }}</span>
                                                <strong style="color: #1C1917;">x{{ $itm->quantity }}</strong>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endfor
    </div>
</div>
