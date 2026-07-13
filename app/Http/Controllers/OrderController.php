<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingZone;
use App\Services\PriceCalculatorService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private PriceCalculatorService $calculator) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city' => 'required|string|max:100',
            'product_type' => 'required|in:cabinet,door',
            'length_cm' => 'required|numeric|min:10|max:300',
            'width_cm' => 'required|numeric|min:10|max:200',
            'thickness_cm' => 'required|numeric|min:1|max:10',
            'material' => 'required|in:teak,mahogany',
            'finishing' => 'required|in:natural,duco,melamine',
            'quantity' => 'sometimes|integer|min:1|max:100',
            'notes' => 'sometimes|nullable|string',
        ]);

        $quantity = $validated['quantity'] ?? 1;

        $priceData = $this->calculator->calculatePrice(
            $validated['product_type'],
            (float) $validated['length_cm'],
            (float) $validated['width_cm'],
            $validated['material'],
            $validated['finishing'],
            $quantity
        );

        $shippingZone = ShippingZone::where('city_name', $validated['city'])->first();
        $shippingCost = $shippingZone ? $shippingZone->base_cost : (ShippingZone::first()->base_cost ?? 75000);

        $totalAmount = $priceData['subtotal'] + $shippingCost;
        $dpAmount = (int) round($totalAmount * 0.5);

        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'shipping_address' => $validated['shipping_address'],
            'city' => $validated['city'],
            'shipping_cost' => $shippingCost,
            'total_amount' => $totalAmount,
            'dp_amount' => $dpAmount,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_type' => $validated['product_type'],
            'length_cm' => $validated['length_cm'],
            'width_cm' => $validated['width_cm'],
            'thickness_cm' => $validated['thickness_cm'],
            'material' => $validated['material'],
            'finishing' => $validated['finishing'],
            'quantity' => $quantity,
            'unit_price' => $priceData['unit_price'],
            'subtotal' => $priceData['subtotal'],
        ]);

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => $order->total_amount,
            'dp_amount' => $order->dp_amount,
        ]);
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
        ]);

        $query = trim($request->input('query'));

        $order = Order::with(['items', 'trackingUpdates'])
            ->where('order_number', $query)
            ->orWhere('resi', $query)
            ->orWhere('phone', $query)
            ->first();

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan. Pastikan nomor order, resi, atau nomor HP benar.'], 404);
        }

        return response()->json([
            'success' => true,
            'order' => $order,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'trackingUpdates']);

        $stages = [
            'pending' => ['label' => 'Menunggu Bahan', 'icon' => 'inventory_2'],
            'materials' => ['label' => 'Menunggu Bahan', 'icon' => 'inventory_2'],
            'cutting' => ['label' => 'Pemotongan & Perakitan', 'icon' => 'handyman'],
            'finishing' => ['label' => 'Finishing', 'icon' => 'brush'],
            'qc' => ['label' => 'Pemeriksaan Kualitas', 'icon' => 'fact_check'],
            'ready' => ['label' => 'Siap Kirim', 'icon' => 'inventory'],
            'shipped' => ['label' => 'Dikirim', 'icon' => 'local_shipping'],
            'delivered' => ['label' => 'Terkirim', 'icon' => 'check_circle'],
        ];

        return view('tracking', compact('order', 'stages'));
    }
}
