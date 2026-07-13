<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index()
    {
        $monthExpression = match (Order::query()->getConnection()->getDriverName()) {
            'pgsql' => "to_char(created_at, 'YYYY-MM')",
            'mysql', 'mariadb' => "DATE_FORMAT(created_at, '%Y-%m')",
            default => "strftime('%Y-%m', created_at)",
        };

        $totalOrders = Order::count();

        // Status counts
        $statusCounts = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $pendingOrders = $statusCounts->get('pending', 0);
        $productionOrders = Order::whereIn('status', ['materials', 'cutting', 'finishing'])->count();
        $qcOrders = $statusCounts->get('qc', 0);
        $readyOrders = $statusCounts->get('ready', 0);

        // Revenue MTD (bulan ini)
        $revenueMTD = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // Revenue trend (last 6 months)
        $revenueTrend = Order::selectRaw(
                "{$monthExpression} as month,
                 SUM(total_amount) as revenue,
                 COUNT(*) as order_count"
            )
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Status funnel (for bar chart)
        $statusFunnel = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->orderByRaw("CASE status
                WHEN 'pending' THEN 1 WHEN 'materials' THEN 2
                WHEN 'cutting' THEN 3 WHEN 'finishing' THEN 4
                WHEN 'qc' THEN 5 WHEN 'ready' THEN 6
                WHEN 'shipped' THEN 7 WHEN 'delivered' THEN 8 END")
            ->get();

        // Stalled orders (no update > 3 days, not delivered)
        $stalledOrders = Order::whereNotIn('status', ['delivered'])
            ->where('updated_at', '<', now()->subDays(3))
            ->count();

        // Recent orders
        $recentOrders = Order::with('items')->latest()->take(5)->get();

        // DP collection status
        $totalDP = Order::sum('dp_amount');
        $dpCollected = Order::where('status', '!=', 'pending')->sum('dp_amount'); // simplified
        $dpCollectionRate = $totalDP > 0 ? round(($dpCollected / $totalDP) * 100) : 0;

        // City breakdown
        $cityStats = Order::selectRaw('city, COUNT(*) as order_count, SUM(total_amount) as revenue')
            ->groupBy('city')
            ->orderByDesc('order_count')
            ->get();

        // Product mix
        $productMix = OrderItem::selectRaw('product_type, material, COUNT(*) as item_count, SUM(subtotal) as revenue')
            ->groupBy('product_type', 'material')
            ->get();

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'materials' => 'Menunggu Bahan',
            'cutting' => 'Pemotongan',
            'finishing' => 'Finishing',
            'qc' => 'Quality Check',
            'ready' => 'Siap Kirim',
            'shipped' => 'Dikirim',
            'delivered' => 'Terkirim',
        ];

        return view('admin.dashboard', compact(
            'totalOrders', 'pendingOrders', 'productionOrders',
            'qcOrders', 'readyOrders',
            'revenueMTD', 'revenueTrend',
            'statusFunnel', 'stalledOrders',
            'recentOrders',
            'dpCollectionRate',
            'cityStats', 'productMix',
            'statusLabels'
        ));
    }
}
