<?php

namespace App\Services;

use App\Enums\DeliveryType;
use App\Enums\OrderPaymentStatus;
use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\BlackoutDate;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\Driver;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Setting;
use App\Support\Money;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminAnalyticsService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function buildDashboardData(array $filters = []): array
    {
        $now = now();
        $year = (int) ($filters['year'] ?? $now->year);
        $month = (int) ($filters['month'] ?? $now->month);
        $filterMonth = $filters['filter_month'] ?? $now->month;
        $filterYear = (int) ($filters['filter_year'] ?? $now->year);
        $search = isset($filters['search']) ? trim((string) $filters['search']) : '';
        $dateFilter = isset($filters['date']) ? trim((string) $filters['date']) : '';

        $cutoffDate = $now->copy()->subDays((int) config('ilaanju.rolling_queue_days', 30))->toDateString();
        $terminalStatuses = OrderStatus::terminalValues();

        $newOrdersToday = Order::whereDate('created_at', today())->count();
        $kitchenOrders = Order::whereIn('order_status', [OrderStatus::Preparing->value, OrderStatus::Ready->value])->count();
        $reservations = Order::where('order_type', OrderType::Reservation->value)
            ->whereNotIn('order_status', $terminalStatuses)
            ->count();

        $revenueTodayRaw = Order::where('payment_status', OrderPaymentStatus::Verified->value)
            ->whereDate('created_at', today())
            ->selectRaw('COALESCE(SUM(total_amount - COALESCE(delivery_fee, 0)), 0) as net_total')
            ->value('net_total');
        $revenueToday = (float) Money::fromCentavos(Money::toCentavos($revenueTodayRaw));

        $queueBaseQuery = fn (): Builder => Order::where(function (Builder $query) use ($cutoffDate, $terminalStatuses): void {
            $query->whereNotIn('order_status', $terminalStatuses)
                ->orWhere(function (Builder $historical) use ($cutoffDate, $terminalStatuses): void {
                    $historical->whereIn('order_status', $terminalStatuses)
                        ->whereDate('updated_at', '>=', $cutoffDate);
                });
        });

        $allOrdersCount = $queueBaseQuery()->count();
        $statusCounts = Order::selectRaw('order_status, COUNT(*) as aggregate')
            ->whereNotIn('order_status', $terminalStatuses)
            ->groupBy('order_status')
            ->pluck('aggregate', 'order_status');

        $newOrdersCount = (int) ($statusCounts[OrderStatus::New->value] ?? 0);
        $preparingOrdersCount = (int) ($statusCounts[OrderStatus::Preparing->value] ?? 0);
        $readyOrdersCount = (int) ($statusCounts[OrderStatus::Ready->value] ?? 0);
        $deliveryOrdersCount = (int) ($statusCounts[OrderStatus::Delivery->value] ?? 0);
        $completedOrdersCount = Order::where('order_status', OrderStatus::Completed->value)
            ->whereDate('updated_at', '>=', $cutoffDate)
            ->count();

        $ordersQuery = $queueBaseQuery()->with(['customer', 'items.menuItem', 'payment', 'driver.user']);

        if ($search !== '') {
            $ordersQuery->where(function (Builder $subQuery) use ($search): void {
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $subQuery->whereDate('pickup_date', $search);
                } else {
                    $subQuery->where('tracking_number', 'like', '%'.$search.'%')
                        ->orWhere('recipient_name', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', function (Builder $customerQuery) use ($search): void {
                            $customerQuery->where('name', 'like', '%'.$search.'%');
                        });
                }
            });
        }

        if ($dateFilter !== '') {
            $ordersQuery->whereDate('pickup_date', $dateFilter);
        }

        $orders = $ordersQuery->latest()->get();

        $drivers = Driver::with('user')
            ->withCount([
                'orders as active_deliveries_count' => fn (Builder $query) => $query->where('order_status', OrderStatus::Delivery->value),
                'orders as completed_today_count' => fn (Builder $query) => $query->where('order_status', OrderStatus::Completed->value)->whereDate('updated_at', today()),
            ])
            ->latest()
            ->get();

        $menuItems = MenuItem::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        $menuImagesByName = $menuItems->pluck('image_path', 'name')->all();

        $setting = Setting::first() ?? new Setting([
            'business_name' => 'Ila Anju Foods',
            'contact_number' => config('ilaanju.default_contact_number'),
            'notification_email' => config('ilaanju.fallback_notification_email'),
            'business_address' => config('ilaanju.default_pickup_address'),
            'max_orders_per_day' => (int) config('ilaanju.default_max_orders_per_day', 5),
        ]);

        $deliveryAreas = DeliveryArea::orderBy('area_name')->get();
        $blackoutDates = BlackoutDate::orderBy('blockout_date', 'asc')->get();

        $monthStart = Carbon::create($year, $month, 1);
        $daysInMonth = $monthStart->daysInMonth;
        $firstDayOfWeek = $monthStart->dayOfWeek;

        $calendarOrders = Order::with(['customer', 'items'])
            ->whereYear('pickup_date', $year)
            ->whereMonth('pickup_date', $month)
            ->get()
            ->groupBy('pickup_date');

        $completedPeriodQuery = fn (): Builder => Order::where('order_status', OrderStatus::Completed->value)
            ->whereYear('pickup_date', $filterYear)
            ->when($filterMonth !== 'all', fn (Builder $q) => $q->whereMonth('pickup_date', (int) $filterMonth));

        $analyticsSummary = $completedPeriodQuery()
            ->selectRaw('
                COALESCE(SUM(total_amount - COALESCE(delivery_fee, 0)), 0) as gross_sales,
                COUNT(*) as ticket_count,
                SUM(CASE WHEN delivery_type = ? THEN 1 ELSE 0 END) as delivery_count,
                SUM(CASE WHEN delivery_type = ? THEN 1 ELSE 0 END) as pickup_count,
                SUM(CASE WHEN order_type = ? THEN 1 ELSE 0 END) as reserve_count,
                SUM(CASE WHEN order_type = ? THEN 1 ELSE 0 END) as regular_count
            ', [
                DeliveryType::Delivery->value,
                DeliveryType::Pickup->value,
                OrderType::Reservation->value,
                OrderType::Regular->value,
            ])
            ->first();

        $analyticsGrossSales = (float) Money::fromCentavos(Money::toCentavos($analyticsSummary?->gross_sales ?? 0));
        $analyticsTicketCount = (int) ($analyticsSummary?->ticket_count ?? 0);
        $analyticsDeliveryCount = (int) ($analyticsSummary?->delivery_count ?? 0);
        $analyticsPickupCount = (int) ($analyticsSummary?->pickup_count ?? 0);
        $analyticsReserveCount = (int) ($analyticsSummary?->reserve_count ?? 0);
        $analyticsRegularCount = (int) ($analyticsSummary?->regular_count ?? 0);

        $topAreaRecord = DB::table('orders')
            ->join('delivery_areas', 'orders.delivery_area_id', '=', 'delivery_areas.id')
            ->select('delivery_areas.area_name', DB::raw('COUNT(*) as total_runs'))
            ->where('orders.order_status', OrderStatus::Completed->value)
            ->where('orders.delivery_type', DeliveryType::Delivery->value)
            ->whereYear('orders.pickup_date', $filterYear)
            ->when($filterMonth !== 'all', fn ($q) => $q->whereMonth('orders.pickup_date', (int) $filterMonth))
            ->groupBy('delivery_areas.area_name')
            ->orderByDesc('total_runs')
            ->first();

        $analyticsTopAreaLabel = $topAreaRecord ? trim((string) $topAreaRecord->area_name) : 'None';
        $analyticsTopAreaRuns = (int) ($topAreaRecord->total_runs ?? 0);

        $firstOrderSubquery = DB::table('orders')
            ->select('customer_id', DB::raw('MIN(pickup_date) as first_pickup_date'))
            ->where('order_status', OrderStatus::Completed->value)
            ->whereNotNull('customer_id')
            ->groupBy('customer_id');

        $analyticsNewCustomersCount = DB::query()
            ->fromSub($firstOrderSubquery, 'customer_first_orders')
            ->whereYear('first_pickup_date', $filterYear)
            ->when($filterMonth !== 'all', fn ($q) => $q->whereMonth('first_pickup_date', (int) $filterMonth))
            ->count();

        $sixMonthsRevenueData = [];
        $sixMonthsLabels = [];

        for ($i = 5; $i >= 0; $i--) {
            $targetDate = $now->copy()->subMonths($i);
            $monthTotalRaw = Order::where('order_status', OrderStatus::Completed->value)
                ->whereYear('pickup_date', $targetDate->year)
                ->whereMonth('pickup_date', $targetDate->month)
                ->selectRaw('COALESCE(SUM(total_amount - COALESCE(delivery_fee, 0)), 0) as net_total')
                ->value('net_total');

            $sixMonthsRevenueData[] = (float) Money::fromCentavos(Money::toCentavos($monthTotalRaw));
            $sixMonthsLabels[] = $targetDate->format('M Y');
        }

        $topSellingItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select('order_items.item_name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->where('orders.order_status', OrderStatus::Completed->value)
            ->whereYear('orders.pickup_date', $filterYear)
            ->when($filterMonth !== 'all', fn ($q) => $q->whereMonth('orders.pickup_date', (int) $filterMonth))
            ->groupBy('order_items.item_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $ledgerOrders = $completedPeriodQuery()
            ->with(['customer', 'items'])
            ->orderByDesc('pickup_date')
            ->get();

        $chartMetrics = $this->buildChartMetrics($sixMonthsRevenueData);
        $analyticsRatios = $this->buildAnalyticsRatios(
            $analyticsDeliveryCount,
            $analyticsPickupCount,
            $analyticsReserveCount,
            $analyticsRegularCount
        );

        return compact(
            'newOrdersToday',
            'kitchenOrders',
            'revenueToday',
            'reservations',
            'drivers',
            'orders',
            'allOrdersCount',
            'newOrdersCount',
            'preparingOrdersCount',
            'readyOrdersCount',
            'deliveryOrdersCount',
            'completedOrdersCount',
            'menuItems',
            'categories',
            'menuImagesByName',
            'setting',
            'deliveryAreas',
            'daysInMonth',
            'firstDayOfWeek',
            'calendarOrders',
            'year',
            'month',
            'analyticsGrossSales',
            'analyticsTicketCount',
            'analyticsTopAreaLabel',
            'analyticsTopAreaRuns',
            'analyticsNewCustomersCount',
            'analyticsDeliveryCount',
            'analyticsPickupCount',
            'analyticsReserveCount',
            'analyticsRegularCount',
            'sixMonthsRevenueData',
            'sixMonthsLabels',
            'topSellingItems',
            'ledgerOrders',
            'chartMetrics',
            'analyticsRatios',
            'filterMonth',
            'filterYear',
            'blackoutDates'
        );
    }

    public function streamAnalyticsCsv(string|int $filterMonth, int $filterYear): StreamedResponse
    {
        $orders = Order::with('customer')
            ->where('order_status', OrderStatus::Completed->value)
            ->whereYear('pickup_date', $filterYear)
            ->when($filterMonth !== 'all', fn (Builder $q) => $q->whereMonth('pickup_date', (int) $filterMonth))
            ->orderByDesc('pickup_date')
            ->get();

        $fileName = sprintf('ila_anju_sales_report_month_%s_year_%d.csv', $filterMonth, $filterYear);
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Tracking Number', 'Customer Name', 'Fulfillment Style', 'Booking Type', 'Event Date', 'Net Food Revenue'];

        return response()->stream(function () use ($orders, $columns): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $this->sanitizeCsvCell((string) $order->tracking_number),
                    $this->sanitizeCsvCell($order->customerDisplayName()),
                    $this->sanitizeCsvCell(ucfirst((string) $order->delivery_type)),
                    $this->sanitizeCsvCell(ucfirst((string) $order->order_type)),
                    $this->sanitizeCsvCell((string) $order->pickup_date),
                    $this->sanitizeCsvCell(Money::format($order->foodSubtotal())),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    private function sanitizeCsvCell(string $value): string
    {
        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }

    /**
     * @param  list<float>  $series
     * @return array<string, mixed>
     */
    private function buildChartMetrics(array $series): array
    {
        $rawMax = count($series) > 0 ? max($series) : 0;
        $maxRevenue = $rawMax > 0 ? (float) $rawMax : 1000.0;
        $xCoords = [60, 180, 300, 420, 540, 660];
        $points = [];

        foreach ($xCoords as $index => $x) {
            $val = (float) ($series[$index] ?? 0);
            $ratio = $maxRevenue > 0 ? ($val / $maxRevenue) : 0;
            $y = round(160 - ($ratio * 130), 2);
            $points[] = ['x' => $x, 'y' => $y, 'val' => $val];
        }

        $linePath = 'M '.$points[0]['x'].' '.$points[0]['y'];
        for ($i = 0; $i < count($points) - 1; $i++) {
            $cx = ($points[$i]['x'] + $points[$i + 1]['x']) / 2;
            $linePath .= sprintf(
                ' C %s %s, %s %s, %s %s',
                $cx,
                $points[$i]['y'],
                $cx,
                $points[$i + 1]['y'],
                $points[$i + 1]['x'],
                $points[$i + 1]['y']
            );
        }

        $last = end($points);
        $areaPath = $linePath.' L '.$last['x'].' 170 L '.$points[0]['x'].' 170 Z';

        return [
            'maxRevenue' => $maxRevenue,
            'points' => $points,
            'linePath' => $linePath,
            'areaPath' => $areaPath,
        ];
    }

    /**
     * @return array<string, int>
     */
    private function buildAnalyticsRatios(int $delivery, int $pickup, int $reserve, int $regular): array
    {
        $fulfillmentTotal = $delivery + $pickup;
        $bookingTotal = $reserve + $regular;

        return [
            'deliveryPct' => $fulfillmentTotal > 0 ? (int) round(($delivery / $fulfillmentTotal) * 100) : 0,
            'pickupPct' => $fulfillmentTotal > 0 ? (int) round(($pickup / $fulfillmentTotal) * 100) : 0,
            'reservePct' => $bookingTotal > 0 ? (int) round(($reserve / $bookingTotal) * 100) : 0,
            'regularPct' => $bookingTotal > 0 ? (int) round(($regular / $bookingTotal) * 100) : 0,
        ];
    }
}
