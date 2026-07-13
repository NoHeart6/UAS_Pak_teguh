<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ShippingZoneController;
use App\Http\Controllers\Admin\KontraktorController;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/configurator', 'configurator')->name('configurator');
    Route::get('/tracking', 'tracking')->name('tracking');
    Route::get('/about', 'about')->name('about');
    Route::get('/testimonials', 'testimonials')->name('testimonials');
});

$shippingCostHandler = function (string $city) {
    $zone = \App\Models\ShippingZone::whereRaw('LOWER(city_name) = ?', [strtolower($city)])->first();
    if (!$zone) {
        return response()->json(['error' => 'City not found'], 404);
    }
    return response()->json([
        'city_name'  => $zone->city_name,
        'zone'       => $zone->zone,
        'base_cost'  => (float) $zone->base_cost,
        'cost_per_kg'=> (float) $zone->cost_per_kg,
        'total'      => (float) $zone->base_cost + (float) $zone->cost_per_kg,
    ]);
};

Route::get('/api/shipping-cost/{city}', $shippingCostHandler)->name('api.shipping-cost');
Route::get('/shipping-cost/{city}', $shippingCostHandler);

Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::post('/tracking/lookup', [OrderController::class, 'lookup'])->name('tracking.lookup');
Route::get('/tracking/{order}', [OrderController::class, 'show'])->name('tracking.show');

// Admin Auth
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [AdminOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('/orders/{order}/resi', [AdminOrderController::class, 'updateResi'])->name('orders.update-resi');
        Route::post('/orders/{order}/tracking', [AdminOrderController::class, 'addTracking'])->name('orders.add-tracking');
        Route::delete('/orders/{order}/tracking/{trackingUpdate}', [AdminOrderController::class, 'destroyTracking'])->name('orders.destroy-tracking');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
        Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
        Route::post('/testimonials/{testimonial}/toggle-publish', [TestimonialController::class, 'togglePublish'])->name('testimonials.toggle-publish');

        Route::get('/shipping', [ShippingZoneController::class, 'index'])->name('shipping.index');
        Route::post('/shipping', [ShippingZoneController::class, 'store'])->name('shipping.store');
        Route::put('/shipping/{shippingZone}', [ShippingZoneController::class, 'update'])->name('shipping.update');
        Route::delete('/shipping/{shippingZone}', [ShippingZoneController::class, 'destroy'])->name('shipping.destroy');

        Route::get('/pricing', [\App\Http\Controllers\Admin\PricingController::class, 'index'])->name('pricing.index');
        Route::put('/pricing', [\App\Http\Controllers\Admin\PricingController::class, 'update'])->name('pricing.update');
    });
});

// Kontraktor routes
Route::prefix('kontraktor')->name('kontraktor.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [KontraktorController::class, 'dashboard'])->name('dashboard');
});
