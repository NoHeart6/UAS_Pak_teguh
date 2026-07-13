<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;

Route::get('/_test_login_data', function () {
    $o = Order::with(['trackingUpdates', 'items'])
        ->whereIn('status', ['production', 'materials', 'cutting', 'finishing'])
        ->latest('created_at')
        ->first();

    if (!$o) {
        return ['msg' => 'No recent order in production.'];
    }

    return [
        'order_number'  => $o->order_number,
        'customer_name' => $o->customer_name,
        'city'          => $o->city,
        'raw_status'    => $o->status,
        'current_stage' => $o->trackingUpdates->last() ? $o->trackingUpdates->last()->stage : null,
        'item'          => $o->items->first() ? $o->items->first()->toArray() : null,
    ];
});
