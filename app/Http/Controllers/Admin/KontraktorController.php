<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class KontraktorController extends Controller
{
    public function dashboard()
    {
        // Sederhana: ambil semua order, fokus ke status produksi
        // TODO: tambah filter contractor_id jika relasi sudah ada
        $orders = Order::with('items')->latest()->paginate(20);

        $stats = Order::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status IN ('materials','cutting','finishing') THEN 1 ELSE 0 END) as production,
            SUM(CASE WHEN status = 'qc' THEN 1 ELSE 0 END) as qc,
            SUM(CASE WHEN status = 'ready' THEN 1 ELSE 0 END) as ready,
            SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered
        ")->first()->toArray();

        return view('admin.kontraktor.dashboard', compact('orders', 'stats'));
    }
}
