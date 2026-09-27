<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Customer\PlaceOrderController;
use App\Http\Controllers\Customer\TrackerController;

Route::get('/', function () {
    return view('landing');
});

Route::middleware('admin')->group(function () {

    Route::post(
        '/admin/menu',
        [MenuController::class,'store']
    );

    Route::post(
        '/admin/menu/{menuItem}/toggle',
        [MenuController::class,'toggle']
    );

    Route::post(
        '/admin/menu/{menuItem}/update',
        [MenuController::class,'update']
    );

    Route::post(
        '/admin/menu/{menuItem}/delete',
        [MenuController::class,'destroy']
    );

    Route::post(
        '/admin/orders/{order}/accept',
        [OrderController::class,'accept']
    );

    Route::post(
        '/admin/orders/{order}/reject',
        [OrderController::class,'reject']
    );

    Route::post(
        '/admin/orders/{order}/ready',
        [OrderController::class,'ready']
    );

    Route::post(
        '/admin/orders/{order}/start-delivery',
        [OrderController::class,'startDelivery']
    );

    Route::post(
        '/admin/orders/{order}/complete',
        [OrderController::class, 'completeOrder']
    );

    Route::post(
        '/admin/orders/{order}/assign-driver',
        [OrderController::class,'assignDriver']
    );

    Route::post('/admin/drivers', [DriverController::class, 'store']);

    Route::post('/admin/drivers/{id}/update', [DriverController::class, 'update']);
    Route::post('/admin/drivers/{id}/toggle-status', [DriverController::class, 'toggleStatus']);
    Route::post('/admin/drivers/{id}/delete', [DriverController::class, 'destroy']);

    Route::get(
        '/admin',
        [AdminDashboardController::class,'index']
    );

    Route::post(
        '/admin/settings/business',
        [SettingsController::class,'updateBusiness']
    );

    Route::post(
        '/admin/settings/gcash',
        [SettingsController::class,'updateGcash']
    );

    Route::post(
        '/admin/delivery-areas',
        [SettingsController::class,'addArea']
    );

    Route::post(
        '/admin/delivery-areas/{deliveryArea}/delete',
        [SettingsController::class,'deleteArea']
    );

    Route::post(
        '/admin/delivery-areas/{deliveryArea}/update',
        [SettingsController::class,'updateArea']
    );

    Route::post(
        '/admin/settings/capacity/update', 
        [App\Http\Controllers\Admin\SettingsController::class, 'updateCapacity']);

    Route::post(
        '/admin/orders/{order}/process-customer-refund', 
        [App\Http\Controllers\Admin\OrderController::class, 'processCustomerRefund']);

    Route::post('/admin/categories', [App\Http\Controllers\Admin\AdminDashboardController::class, 'storeCategory']);

    Route::post('/admin/settings/blackout', [AdminDashboardController::class, 'storeBlackoutDate']);

    Route::post('/admin/settings/blackout/{id}/delete', [AdminDashboardController::class, 'deleteBlackoutDate']);

    // 👤 STANDALONE ROOT ADMIN PROFILE CREDENTIALS & ACCOUNT SECURITY ENDPOINTS
    Route::post('/admin/profile/update-identity', [AdminDashboardController::class, 'updateProfileIdentity']);

    Route::post('/admin/profile/update-password', [AdminDashboardController::class, 'updateProfilePassword']);

    Route::post('/admin/manual-orders/store', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'storeManualOrder']);

});

Route::middleware(['customer', 'verified'])->group(function () {

    Route::get(
        '/customer',
        [CustomerDashboardController::class,'index']
    );

    Route::post(
        '/cart/add/{menuItem}',
        [CartController::class,'add']
    );

    Route::post(
        '/cart/increase/{cartItem}',
        [CartController::class,'increase']
    );

    Route::post(
        '/cart/decrease/{cartItem}',
        [CartController::class,'decrease']
    );

    Route::post(
        '/cart/remove/{cartItem}',
        [CartController::class,'remove']
    );

    Route::post(
        '/customer/place-order',
        [PlaceOrderController::class,'store']
    )->middleware('auth');

    Route::post(
        '/customer/orders/{order}/cancel-reservation', 
        [TrackerController::class, 'cancelReservation']
    );

    Route::post(
        '/customer/profile/update-identity',
        [CustomerDashboardController::class, 'updateProfileIdentity']
    );

    Route::post(
        '/customer/profile/update-password',
        [CustomerDashboardController::class, 'updateProfilePassword']
    );

});

Route::middleware('driver')->group(function () {

    // Mounts their primary active jobs mobile interface portal view
    Route::get('/driver', [\App\Http\Controllers\Driver\DriverDashboardController::class, 'index']);
    
    // Processes the compressed photo submission file write loops
    Route::post('/driver/orders/{id}/complete', [\App\Http\Controllers\Driver\DriverDashboardController::class, 'completeDelivery']);

    Route::post('/driver/profile/update-identity', [\App\Http\Controllers\Driver\DriverDashboardController::class, 'updateProfileIdentity']);

    Route::post('/driver/profile/update-password', [\App\Http\Controllers\Driver\DriverDashboardController::class, 'updateProfilePassword']);

});


require __DIR__.'/auth.php';