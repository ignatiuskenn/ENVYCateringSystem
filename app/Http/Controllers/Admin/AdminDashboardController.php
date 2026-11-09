<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Driver;
use App\Models\MenuItem;
use App\Models\Category;
use App\Models\Setting;
use App\Models\DeliveryArea;
use App\Models\User;
use App\Models\BlackoutDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Master Administration Terminal Portal Endpoint Router.
     */
    public function index()
    {
        $menuItems = MenuItem::with('category')->latest()->get();
        $categories = Category::all();

        $newOrdersToday = Order::whereDate('created_at', today())->count();
        $kitchenOrders = Order::where('order_status', 'preparing')->count();

        $revenueToday = Order::where('payment_status', 'verified')
            ->whereDate('created_at', today())
            ->get()
            ->sum(function($order) {
                return $order->total_amount - ($order->delivery_fee ?? 0);
            });

        $reservations = Order::where('order_type', 'reservation')
            ->whereNotIn('order_status', ['completed', 'cancelled', 'rejected'])
            ->count();
            
        // =========================================================================
        // 🕒 30-DAY ROLLING QUEUE COUNTERS MATRIX
        // =========================================================================
        // Active orders stay forever; historical finalized items are counted only within the 30-day window
        $cutoffDate = now()->subDays(30)->toDateString();

        $allOrdersCount = Order::where(function($query) use ($cutoffDate) {
            $query->whereNotIn('order_status', ['completed', 'cancelled', 'rejected'])
                  ->orWhere(function($sub) use ($cutoffDate) {
                      $sub->whereIn('order_status', ['completed', 'cancelled', 'rejected'])
                          ->whereDate('updated_at', '>=', $cutoffDate);
                  });
        })->count();

        $newOrdersCount = Order::where('order_status', 'new')->count();
        $preparingOrdersCount = Order::where('order_status', 'preparing')->count();
        $readyOrdersCount = Order::where('order_status', 'ready')->count();
        $deliveryOrdersCount = Order::where('order_status', 'delivery')->count();

        // Sync tab counter tallies to match the 30-day visual filter exactly
        $completedOrdersCount = Order::where('order_status', 'completed')
            ->whereDate('updated_at', '>=', $cutoffDate)
            ->count();

        $drivers = Driver::with('user')->latest()->get();

        // ⏰ GLOBAL ADMIN RESET ENGINE: Inject this right beneath your driver query line!
        // Automatically checks every driver row. If a new day has started, it clears their daily counter 
        // in the database instantly so the admin sees a pristine dashboard layout cards grid!
        foreach ($drivers as $driver) {
            if ($driver->updated_at && !$driver->updated_at->isToday()) {
                $driver->update([
                    'daily_deliveries' => 0
                ]);
            }
        }
        
        // =========================================================================
        // 📋 30-DAY ROLLING QUEUE MAIN DASHBOARD QUERY FILTER
        // =========================================================================
        $orders = Order::with(['customer', 'items', 'payment', 'driver.user'])
            ->where(function ($masterQueueQuery) use ($cutoffDate) {
                $masterQueueQuery->whereNotIn('order_status', ['completed', 'cancelled', 'rejected'])
                    ->orWhere(function ($historicalQuery) use ($cutoffDate) {
                        $historicalQuery->whereIn('order_status', ['completed', 'cancelled', 'rejected'])
                            ->whereDate('updated_at', '>=', $cutoffDate);
                    });
            });

        // UPGRADED MASTER SEARCH ENGINE (Maintains query support across filtered logs)
        if (request('search')) {
            $orders->where(function ($masterSubQuery) {
                $searchTerm = trim(request('search'));
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $searchTerm)) {
                    $masterSubQuery->whereDate('pickup_date', $searchTerm);
                } else {
                    $masterSubQuery->where('tracking_number', 'like', '%' . $searchTerm . '%')
                        ->orWhereHas('customer', function ($query) use ($searchTerm) {
                            $query->where('name', 'like', '%' . $searchTerm . '%');
                        });
                }
            });
        }

        if(request('date')) {
            $orders->whereDate('pickup_date', request('date'));
        }

        $orders = $orders->latest()->get();
        $setting = Setting::first();
        $deliveryAreas = DeliveryArea::latest()->get();
        
        // Load active calendar blackout dates list collection for settings layouts
        $blackoutDates = BlackoutDate::orderBy('blockout_date', 'asc')->get();

        // CUSTOM CAPACITY CALENDAR CORE BUILDER ENGINE
        $currentMonthDate = now();
        $year = $currentMonthDate->year;
        $month = $currentMonthDate->month;
        $daysInMonth = $currentMonthDate->daysInMonth;
        $firstDayOfWeek = \Carbon\Carbon::create($year, $month, 1)->dayOfWeek;

        $calendarOrders = Order::with(['customer', 'items'])
            ->whereYear('pickup_date', $year)
            ->whereMonth('pickup_date', $month)
            ->get()
            ->groupBy('pickup_date');

        // =========================================================================
        // 📈 UPGRADED INTERACTIVE ANALYTICS FILTER REQUEST ENGINE
        // =========================================================================
        $filterMonth = request('filter_month', now()->month);
        $filterYear = request('filter_year', now()->year);

        $analyticsQuery = Order::where('order_status', 'completed')
            ->whereYear('pickup_date', $filterYear);
            
        if ($filterMonth !== 'all') {
            $analyticsQuery->whereMonth('pickup_date', $filterMonth);
        }

        $filteredOrders = $analyticsQuery->get();

        // 💰 CARD 1: Pure Gross Food Sales
        $analyticsGrossSales = $filteredOrders->sum(function($ord) {
            return $ord->total_amount - ($ord->delivery_fee ?? 0);
        });

        // 📦 CARD 2: Total Completed Orders Count
        $analyticsTicketCount = $filteredOrders->count();

        // 🗺️ CARD 3: FIXED TOP DELIVERY AREA HOTSPOT ENGINE WITH RELATION TABLE JOIN
        $topAreaRecord = DB::table('orders')
            ->join('delivery_areas', 'orders.delivery_area_id', '=', 'delivery_areas.id')
            ->select('delivery_areas.area_name', DB::raw('COUNT(*) as total_runs'))
            ->where('orders.order_status', 'completed')
            ->where('orders.delivery_type', 'delivery')
            ->whereYear('orders.pickup_date', $filterYear)
            ->when($filterMonth !== 'all', function($q) use ($filterMonth) {
                return $q->whereMonth('orders.pickup_date', $filterMonth);
            })
            ->groupBy('delivery_areas.area_name')
            ->orderBy('total_runs', 'desc')
            ->first();

        $analyticsTopAreaLabel = $topAreaRecord ? trim($topAreaRecord->area_name) : 'None';
        $analyticsTopAreaRuns = $topAreaRecord ? $topAreaRecord->total_runs : 0;

        // 👥 CARD 4: UNIQUE NEW CUSTOMERS GAINED ACCOUNT GROWTH TALLY
        $analyticsNewCustomersCount = User::where('role', 'customer')
            ->whereHas('orders', function($q) use ($filterYear, $filterMonth) {
                $q->where('order_status', 'completed')
                  ->whereYear('pickup_date', $filterYear);
                if ($filterMonth !== 'all') {
                    $q->whereMonth('pickup_date', $filterMonth);
                }
            })
            ->get()
            ->filter(function($customerUser) use ($filterYear, $filterMonth) {
                $firstOrderDate = $customerUser->orders()->where('order_status', 'completed')->min('pickup_date');
                if (!$firstOrderDate) return false;
                
                $carbonFirstDate = \Carbon\Carbon::parse($firstOrderDate);
                if ($filterMonth === 'all') {
                    return $carbonFirstDate->year == $filterYear;
                }
                return $carbonFirstDate->year == $filterYear && $carbonFirstDate->month == $filterMonth;
            })
            ->count();

        // Left Panel Ratio Splits
        $analyticsDeliveryCount = $filteredOrders->where('delivery_type', 'delivery')->count();
        $analyticsPickupCount = $filteredOrders->where('delivery_type', 'pickup')->count();
        $analyticsReserveCount = $filteredOrders->where('order_type', 'reservation')->count();
        $analyticsRegularCount = $filteredOrders->where('order_type', 'regular')->count();

        // 6-Months Rolling Continuous Sales Waves Matrix Track
        $sixMonthsRevenueData = [];
        $sixMonthsLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $targetDate = now()->subMonths($i);
            $monthTotal = Order::where('order_status', 'completed')
                ->whereYear('pickup_date', $targetDate->year)
                ->whereMonth('pickup_date', $targetDate->month)
                ->get()
                ->sum(function($ord) {
                    return $ord->total_amount - ($ord->delivery_fee ?? 0);
                });
                
            $sixMonthsRevenueData[] = $monthTotal;
            $sixMonthsLabels[] = $targetDate->format('M Y');
        }

        // Leaderboard Matrix Ranking Query
        $topSellingItems = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->select('order_items.item_name', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->where('orders.order_status', 'completed')
            ->whereYear('orders.pickup_date', $filterYear);
            
        if ($filterMonth !== 'all') {
            $topSellingItems->whereMonth('orders.pickup_date', $filterMonth);
        }
        
        $topSellingItems = $topSellingItems->groupBy('order_items.item_name')
            ->orderBy('total_qty', 'desc')
            ->take(5)
            ->get();

        // Intercepts and activates custom spreadsheet document streams download immediately
        if (request('download_csv') == 'true') {
            return $this->exportAnalyticsCSV($filteredOrders, $filterMonth, $filterYear);
        }

        return view(view()->exists('admin.admindashboard') ? 'admin.admindashboard' : 'admin.dashboard', compact(
            'newOrdersToday', 'kitchenOrders', 'revenueToday', 'reservations', 'drivers', 'orders',
            'allOrdersCount', 'newOrdersCount', 'preparingOrdersCount', 'readyOrdersCount', 'deliveryOrdersCount', 'completedOrdersCount',
            'menuItems', 'categories', 'setting', 'deliveryAreas', 'daysInMonth', 'firstDayOfWeek', 'calendarOrders', 'year', 'month',
            
            // Analytics Variable Pipeline Passed to Front Layer
            'analyticsGrossSales', 'analyticsTicketCount', 'analyticsTopAreaLabel', 'analyticsTopAreaRuns', 'analyticsNewCustomersCount',
            'analyticsDeliveryCount', 'analyticsPickupCount', 'analyticsReserveCount', 'analyticsRegularCount', 
            'sixMonthsRevenueData', 'sixMonthsLabels', 'topSellingItems', 'filterMonth', 'filterYear',
            
            // New E-Commerce Settings variables passed down to frontend layers safely
            'blackoutDates'
        ));
    } // Closes public function index()

    // =========================================================================
    // ⚙️ NEW CONTROLLER ACTION: UPGRADED BUSINESS INFO & POLICIES SAVER METHOD
    // =========================================================================
    /**
     * Store and update corporate profiles, email notification targets, and checkout notices.
     */
    public function updateBusinessSettings(Request $request)
    {
        $request->validate([
            'business_name'          => 'required|string|max:255',
            'contact_number'         => 'nullable|string|max:50',
            'notification_email'     => 'nullable|email|max:255',
            'business_address'       => 'nullable|string',
            'checkout_policy_notice' => 'nullable|string',
        ]);

        // Automatically fetch or create a fresh singular config record link row
        $setting = Setting::first() ?: new Setting();

        $setting->business_name          = trim($request->business_name);
        $setting->contact_number         = trim($request->contact_number);
        $setting->notification_email     = trim($request->notification_email);
        $setting->business_address       = trim($request->business_address);
        $setting->checkout_policy_notice = trim($request->checkout_policy_notice);
        $setting->save();

        return back()->with('with', '⚙️ Corporate configuration settings updated successfully!');
    }

    // =========================================================================
    // 🛑 NEW CONTROLLER ACTION: CALENDAR BLACKOUT MANAGER STORAGE METHOD
    // =========================================================================
    /**
     * Store an absolute scheduling hard lock barrier entry inside database logs.
     */
    public function storeBlackoutDate(Request $request)
    {
        $request->validate([
            'blockout_date'       => 'required|date|unique:blackout_dates,blockout_date',
            'transparency_reason' => 'required|string|max:255'
        ]);

        BlackoutDate::create([
            'blockout_date'       => $request->blockout_date,
            'transparency_reason' => trim($request->transparency_reason)
        ]);

        return back()->with('success', '🛑 Calendar blackout date registered and locked successfully!');
    }

    /**
     * Remove an absolute scheduling hard lock barrier entry from database logs.
     */
    public function deleteBlackoutDate($id)
    {
        $blackout = BlackoutDate::findOrFail($id);
        $blackout->delete();

        return back()->with('success', '🔓 Calendar blackout date unlocked and reopened successfully!');
    }

    /**
     * Save brand-new menu categories securely.
     */
    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Category::create(['name' => trim($request->name), 'slug' => \Illuminate\Support\Str::slug($request->name)]);
        return back()->with('success', '📁 New menu category created successfully!');
    }

    /**
     * Update the administrator's display name signature and system login email.
     */
    public function updateProfileIdentity(Request $request)
    {
        $adminUser = auth()->user();
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $adminUser->id,
        ]);

        $adminUser->update([
            'name'  => trim($request->name),
            'email' => trim($request->email),
        ]);

        // 🚀 REWRITE THIS RETURN: Updates your browser URL parameters on redirect
        return redirect('/admin?tab=profile')->with('success', '⚙️ Administrative identity credentials updated successfully!');
    }

    /**
     * Verify old security tokens and update the master login password layer.
     */
    public function updateProfilePassword(Request $request)
    {
        $adminUser = auth()->user();
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $adminUser->password)) {
            return redirect('/admin?tab=profile')->with('error', '❌ Change Password Failed: Current password input is incorrect.');
        }

        $adminUser->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        // 🚀 REWRITE THIS RETURN: Updates your browser URL parameters on redirect
        return redirect('/admin?tab=profile')->with('success', '✅ Changes Success: Password updated successfully!');
    }

     /**
     * Stream compile filtered spreadsheet data sheet logs for local bookkeeping download.
     */
    private function exportAnalyticsCSV($orders, $month, $year)
    {
        $fileName = 'ila_anju_sales_report_month_' . $month . '_year_' . $year . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Tracking Number', 'Customer Name', 'Fulfillment Style', 'Booking Type', 'Event Date', 'Net Food Revenue'];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($orders as $order) {
                $netFoodRevenue = $order->total_amount - ($order->delivery_fee ?? 0);
                fputcsv($file, [
                    $order->tracking_number,
                    $order->customer->name ?? 'Walk-In Customer',
                    ucfirst($order->delivery_type),
                    ucfirst($order->order_type),
                    $order->pickup_date,
                    'PHP ' . number_format($netFoodRevenue, 2)
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Process and record a multi-item phone call order with automatic pricing and manual rush surcharges.
     */
    public function storeManualOrder(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'recipient_name'    => 'required|string|max:255',
            'recipient_contact' => 'required|string|max:255',
            'delivery_type'     => 'required|in:pickup,delivery',
            'pickup_date'       => 'required|date',
            'pickup_time'       => 'required',
            'address'           => 'required|string',
            'landmark'          => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.name'      => 'required|string',
            'items.*.quantity'  => 'required|integer|min:1',
            'rush_fee'          => 'required|numeric|min:0',
            'reference_number'  => 'nullable|string'
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $trackingNumber = 'CALL-' . now()->format('Ymd') . rand(1000, 9999);
            
            // Calculate food totals dynamically straight from your authentic MenuItem pricing parameters
            $foodTotal = 0;
            $compiledOrderItems = [];

            foreach ($request->items as $itemData) {
                $menuItem = \App\Models\MenuItem::where('name', $itemData['name'])->firstOrFail();
                $subtotal = $menuItem->price * $itemData['quantity'];
                $foodTotal += $subtotal;

                $compiledOrderItems[] = [
                    'item_name' => $menuItem->name,
                    'capacity'  => $menuItem->capacity ?? 'Standard Tray',
                    'price'     => $menuItem->price,
                    'quantity'  => $itemData['quantity'],
                    'subtotal'  => $subtotal
                ];
            }

            $grandTotal = $foodTotal + (float)$request->rush_fee;

            // 1. Create the Master Order
            $order = \App\Models\Order::create([
                'tracking_number'   => $trackingNumber,
                'customer_id'       => auth()->id(), 
                'delivery_type'     => $request->delivery_type,
                'pickup_date'       => $request->pickup_date,
                'pickup_time'       => $request->pickup_time,
                'recipient_name'    => $request->recipient_name,
                'recipient_contact' => $request->recipient_contact,
                'address'           => $request->address,
                'landmark'          => $request->landmark ?? 'None',
                'delivery_fee'      => 0.00, 
                'order_type'        => 'regular',
                'total_amount'      => $grandTotal,
                'payment_status'    => 'verified', 
                'order_status'      => 'preparing' 
            ]);

            // 2. Loop and attach every single selected item line into your order items database ledger
            foreach ($compiledOrderItems as $compiledItem) {
                $compiledItem['order_id'] = $order->id;
                \App\Models\OrderItem::create($compiledItem);
            }

            // 3. Log Payment Transaction Entry for Revenue Ledgers
            \App\Models\Payment::create([
                'order_id'         => $order->id,
                'reference_number' => $request->reference_number ?? 'PHONE_CALL_ORDER',
                'receipt_image'    => 'images/placeholder.jpg', 
                'status'           => 'verified'
            ]);
        });

        return back()->with('success', '🎉 Multi-item phone order recorded successfully! Routed straight to the kitchen queue.');
    }

} // Closes class AdminDashboardController

