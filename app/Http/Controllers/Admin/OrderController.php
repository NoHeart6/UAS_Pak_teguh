<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingZone;
use App\Models\TrackingUpdate;
use App\Services\PriceCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(private PriceCalculatorService $calculator) {}

    public function index(Request $request)
    {
        $query = Order::with('items');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('resi', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        $statuses = $this->statuses();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function create()
    {
        $statuses = $this->statuses();
        $cities = ShippingZone::orderBy('city_name')->pluck('city_name');
        return view('admin.orders.create', compact('statuses', 'cities'));
    }

    /**
     * Store a new order from admin panel.
     * If order_number is provided by admin, keep it; otherwise auto-generate.
     * If resi is provided, keep it; otherwise auto-generate.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'      => 'required|string|max:255',
            'email'              => 'required|email|max:255',
            'phone'              => 'required|string|max:20',
            'shipping_address'   => 'required|string',
            'city'               => 'required|string|max:100',
            'product_type'       => 'required|in:cabinet,door',
            'length_cm'          => 'required|numeric|min:10|max:300',
            'width_cm'           => 'required|numeric|min:10|max:200',
            'thickness_cm'       => 'required|numeric|min:1|max:10',
            'material'           => 'required|in:teak,mahogany',
            'finishing'          => 'required|in:natural,duco,melamine',
            'quantity'           => 'sometimes|integer|min:1|max:100',
            'notes'              => 'sometimes|nullable|string',
            'status'             => 'sometimes|in:pending,materials,cutting,finishing,qc,ready,shipped,delivered',
            'order_number'       => 'sometimes|nullable|string|max:32|unique:orders,order_number',
            'resi'               => 'sometimes|nullable|string|max:32|unique:orders,resi',
            'initial_photo'      => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'initial_description' => 'sometimes|nullable|string|max:1000',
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
            'order_number'     => $validated['order_number'] ?? null,
            'resi'             => $validated['resi'] ?? null,
            'customer_name'    => $validated['customer_name'],
            'email'            => $validated['email'],
            'phone'            => $validated['phone'],
            'shipping_address' => $validated['shipping_address'],
            'city'             => $validated['city'],
            'shipping_cost'    => $shippingCost,
            'total_amount'     => $totalAmount,
            'dp_amount'        => $dpAmount,
            'status'           => $validated['status'] ?? 'pending',
            'notes'            => $validated['notes'] ?? null,
        ]);

        $item = OrderItem::create([
            'order_id'      => $order->id,
            'product_type'  => $validated['product_type'],
            'length_cm'     => $validated['length_cm'],
            'width_cm'      => $validated['width_cm'],
            'thickness_cm'  => $validated['thickness_cm'],
            'material'      => $validated['material'],
            'finishing'     => $validated['finishing'],
            'quantity'      => $quantity,
            'unit_price'    => $priceData['unit_price'],
            'subtotal'      => $priceData['subtotal'],
        ]);

        // Handle initial photo upload (if any)
        $photoUrl = null;
        if ($request->hasFile('initial_photo')) {
            $file = $request->file('initial_photo');
            $ext  = $file->getClientOriginalExtension();
            $name = 'tracking_' . $order->id . '_' . now()->format('Ymd_His') . '_' . Str::random(4) . '.' . $ext;
            $path = $file->storeAs('tracking', $name, 'public');
            $photoUrl = Storage::url($path);
        }

        // Build initial description: prefer admin-supplied text, else auto-generate
        $description = trim((string) ($validated['initial_description'] ?? ''));
        if ($description === '') {
            $description = 'Pesanan dibuat oleh admin. ' . sprintf(
                '%s %s×%s×%s cm, %s, finishing %s, qty %d.',
                ucfirst($item->product_type),
                rtrim(rtrim($item->length_cm, '0'), '.'),
                rtrim(rtrim($item->width_cm, '0'), '.'),
                rtrim(rtrim($item->thickness_cm, '0'), '.'),
                ucfirst($item->material),
                ucfirst($item->finishing),
                $item->quantity
            );
        }

        TrackingUpdate::create([
            'order_id'    => $order->id,
            'stage'       => $order->status,
            'description' => $description,
            'photo_url'   => $photoUrl,
        ]);

        $msg = "Pesanan #{$order->order_number} berhasil dibuat. Resi: {$order->resi}";
        if ($photoUrl) {
            $msg .= ' Foto awal terlampir.';
        }
        return redirect()->route('admin.orders.show', $order)->with('success', $msg);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'trackingUpdates']);
        $statuses = $this->statuses();
        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Update resi (admin can override / generate).
     * Resi is a customer-facing tracking code, not a workshop production update —
     * so we intentionally do NOT create a TrackingUpdate entry for this change.
     */
    public function updateResi(Request $request, Order $order)
    {
        $validated = $request->validate([
            'resi' => 'required|string|max:32|unique:orders,resi,' . $order->id,
        ]);

        // Sanitize: uppercase, strip spaces
        $resi = strtoupper(preg_replace('/\s+/', '', $validated['resi']));

        $order->update(['resi' => $resi]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Resi berhasil diperbarui menjadi {$resi}.");
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,materials,cutting,finishing,qc,ready,shipped,delivered',
        ]);

        $transitionMap = [
            'pending'   => ['materials'],
            'materials' => ['cutting'],
            'cutting'   => ['finishing'],
            'finishing' => ['qc'],
            'qc'        => ['ready'],
            'ready'     => ['shipped'],
            'shipped'   => ['delivered'],
        ];

        $currentStatus = $order->status;
        $nextAllowed = $transitionMap[$currentStatus] ?? [];

        if ($validated['status'] !== $currentStatus && !in_array($validated['status'], $nextAllowed)) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', 'Status tidak dapat melompat. Urutan: pending → materials → cutting → finishing → qc → ready → shipped → delivered.');
        }

        $oldStatus = $currentStatus;
        $order->update(['status' => $validated['status']]);

        $labels = $this->statuses();
        $oldLabel = $labels[$oldStatus] ?? $oldStatus;
        $newLabel = $labels[$validated['status']] ?? $validated['status'];
        TrackingUpdate::create([
            'order_id'    => $order->id,
            'stage'       => $validated['status'],
            'description' => "Status berubah dari {$oldLabel} ke {$newLabel}",
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Status order berhasil diperbarui.');
    }

    /**
     * Add a tracking update — supports both file upload and external URL.
     */
    public function addTracking(Request $request, Order $order)
    {
        $validated = $request->validate([
            'stage'       => 'required|in:pending,materials,cutting,finishing,qc,ready,shipped,delivered',
            'description' => 'required|string',
            'photo'       => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
            'photo_url'   => 'sometimes|nullable|url',
        ]);

        $photoUrl = null;

        // File upload takes precedence
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $ext = $file->getClientOriginalExtension();
            $name = 'tracking_' . $order->id . '_' . now()->format('Ymd_His') . '_' . Str::random(4) . '.' . $ext;
            $path = $file->storeAs('tracking', $name, 'public');
            $photoUrl = Storage::url($path);
        } elseif (!empty($validated['photo_url'])) {
            $photoUrl = $validated['photo_url'];
        }

        TrackingUpdate::create([
            'order_id'    => $order->id,
            'stage'       => $validated['stage'],
            'description' => $validated['description'],
            'photo_url'   => $photoUrl,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Tracking update berhasil ditambahkan.');
    }

    /**
     * Delete a tracking update (admin only — used when correcting mistakes).
     */
    public function destroyTracking(Order $order, TrackingUpdate $trackingUpdate)
    {
        abort_unless($trackingUpdate->order_id === $order->id, 404);

        // Delete the file if it was uploaded (local storage)
        if ($trackingUpdate->photo_url && str_starts_with($trackingUpdate->photo_url, '/storage/tracking/')) {
            $relative = str_replace('/storage/', '', $trackingUpdate->photo_url);
            Storage::disk('public')->delete($relative);
        }

        $trackingUpdate->delete();

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Update tracking dihapus.');
    }

    /**
     * Permanently delete an order, its items, tracking updates, and any uploaded photos.
     */
    public function destroy(Order $order)
    {
        $number = $order->order_number;
        $resi   = $order->resi;

        // Delete uploaded tracking photos from storage
        foreach ($order->trackingUpdates()->whereNotNull('photo_url')->get() as $t) {
            if ($t->photo_url && str_starts_with($t->photo_url, '/storage/tracking/')) {
                $relative = str_replace('/storage/', '', $t->photo_url);
                Storage::disk('public')->delete($relative);
            }
        }

        // Items + tracking updates cascade via FK on delete
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', "Pesanan #{$number} (resi {$resi}) berhasil dihapus permanen.");
    }

    private function statuses(): array
    {
        return [
            'pending'   => 'Menunggu Konfirmasi',
            'materials' => 'Menunggu Bahan',
            'cutting'   => 'Pemotongan & Perakitan',
            'finishing' => 'Finishing',
            'qc'        => 'Pemeriksaan Kualitas',
            'ready'     => 'Siap Kirim',
            'shipped'   => 'Dikirim',
            'delivered' => 'Terkirim',
        ];
    }
}
