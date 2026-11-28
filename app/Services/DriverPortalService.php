<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Driver;
use App\Models\Order;
use App\Models\User;

class DriverPortalService
{
    /**
     * @return array<string, mixed>
     */
    public function buildDashboardData(User $user): array
    {
        $driver = Driver::with('user')->where('user_id', $user->id)->firstOrFail();

        $activeJobs = Order::with(['customer', 'items'])
            ->where('driver_id', $driver->id)
            ->where('order_status', OrderStatus::Delivery->value)
            ->orderBy('pickup_date')
            ->orderBy('pickup_time')
            ->get();

        $activeJob = $activeJobs->first();

        $completedToday = Order::with(['customer', 'items'])
            ->where('driver_id', $driver->id)
            ->where('order_status', OrderStatus::Completed->value)
            ->whereDate('updated_at', today())
            ->latest('updated_at')
            ->get();

        $deliveriesTodayCount = $completedToday->count();

        return compact(
            'driver',
            'activeJobs',
            'activeJob',
            'completedToday',
            'deliveriesTodayCount'
        );
    }
}
