<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\PlaceOrderController;
use App\Http\Controllers\Customer\TrackerController;
use App\Http\Controllers\Driver\DriverDashboardController;
use App\Http\Controllers\Shared\AccountProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminDashboardController::class, 'index']);

    Route::post('/admin/categories', [MenuController::class, 'storeCategory']);
    Route::post('/admin/menu', [MenuController::class, 'store']);
    Route::post('/admin/menu/{menuItem}/toggle', [MenuController::class, 'toggle']);
    Route::post('/admin/menu/{menuItem}/update', [MenuController::class, 'update']);
    Route::post('/admin/menu/{menuItem}/delete', [MenuController::class, 'destroy']);

    Route::post('/admin/orders/{order}/accept', [OrderController::class, 'accept']);
    Route::post('/admin/orders/{order}/reject', [OrderController::class, 'reject']);
    Route::post('/admin/orders/{order}/ready', [OrderController::class, 'ready']);
    Route::post('/admin/orders/{order}/start-delivery', [OrderController::class, 'startDelivery']);
    Route::post('/admin/orders/{order}/complete', [OrderController::class, 'completeOrder']);
    Route::post('/admin/orders/{order}/assign-driver', [OrderController::class, 'assignDriver']);
    Route::post('/admin/orders/{order}/process-customer-refund', [OrderController::class, 'processCustomerRefund']);
    Route::post('/admin/manual-orders/store', [OrderController::class, 'storeManualOrder']);

    Route::post('/admin/drivers', [DriverController::class, 'store']);
    Route::post('/admin/drivers/{driver}/update', [DriverController::class, 'update']);
    Route::post('/admin/drivers/{driver}/toggle-status', [DriverController::class, 'toggleStatus']);
    Route::post('/admin/drivers/{driver}/delete', [DriverController::class, 'destroy']);

    Route::post('/admin/settings/business', [SettingsController::class, 'updateBusiness']);
    Route::post('/admin/settings/gcash', [SettingsController::class, 'updateGcash']);
    Route::post('/admin/settings/capacity/update', [SettingsController::class, 'updateCapacity']);
    Route::post('/admin/settings/blackout', [SettingsController::class, 'storeBlackoutDate']);
    Route::post('/admin/settings/blackout/{id}/delete', [SettingsController::class, 'deleteBlackoutDate']);
    Route::post('/admin/delivery-areas', [SettingsController::class, 'addArea']);
    Route::post('/admin/delivery-areas/{deliveryArea}/update', [SettingsController::class, 'updateArea']);
    Route::post('/admin/delivery-areas/{deliveryArea}/delete', [SettingsController::class, 'deleteArea']);

    Route::post('/admin/profile/update-identity', [AccountProfileController::class, 'updateIdentity']);
    Route::post('/admin/profile/update-password', [AccountProfileController::class, 'updatePassword']);
});

Route::middleware(['auth', 'customer', 'verified'])->group(function () {
    Route::get('/customer', [CustomerDashboardController::class, 'index']);

    Route::post('/cart/add/{menuItem}', [CartController::class, 'add']);
    Route::post('/cart/increase/{cartItem}', [CartController::class, 'increase']);
    Route::post('/cart/decrease/{cartItem}', [CartController::class, 'decrease']);
    Route::post('/cart/remove/{cartItem}', [CartController::class, 'remove']);

    Route::post('/customer/place-order', [PlaceOrderController::class, 'store']);
    Route::post('/customer/orders/{order}/cancel-reservation', [TrackerController::class, 'cancelReservation']);

    Route::post('/customer/profile/update-identity', [AccountProfileController::class, 'updateIdentity']);
    Route::post('/customer/profile/update-password', [AccountProfileController::class, 'updatePassword']);
});

Route::middleware(['auth', 'driver'])->group(function () {
    Route::get('/driver', [DriverDashboardController::class, 'index']);
    Route::post('/driver/orders/{order}/complete', [DriverDashboardController::class, 'completeDelivery']);
    Route::post('/driver/profile/update-identity', [AccountProfileController::class, 'updateIdentity']);
    Route::post('/driver/profile/update-password', [AccountProfileController::class, 'updatePassword']);
});

require __DIR__.'/auth.php';
