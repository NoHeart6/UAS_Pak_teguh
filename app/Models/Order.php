<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'resi', 'customer_name', 'email', 'phone',
        'shipping_address', 'city', 'shipping_cost', 'total_amount',
        'dp_amount', 'status', 'notes',
    ];

    protected $casts = [
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'dp_amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
            if (empty($order->resi)) {
                $order->resi = static::generateResi();
            }
        });
    }

    private static function generateOrderNumber(): string
    {
        return DB::transaction(function () {
            $year = now()->format('Y');
            $prefix = "MM/{$year}/";

            $lastSequence = static::where('order_number', 'like', $prefix . '%')
                ->lockForUpdate()
                ->pluck('order_number')
                ->map(function (string $orderNumber): int {
                    return preg_match('/^MM\/\d{4}\/(\d+)$/', $orderNumber, $matches)
                        ? (int) $matches[1]
                        : 0;
                })
                ->max() ?? 0;

            $seq = str_pad($lastSequence + 1, 4, '0', STR_PAD_LEFT);
            return "MM/{$year}/{$seq}";
        });
    }

    /**
     * Resi / waybill — short, human-readable tracking code.
     * Format: MM{YYMMDD}{4-char alphanumeric} e.g. MM250604A1B2
     */
    private static function generateResi(): string
    {
        $date = now()->format('ymd');
        // 4-char random suffix (uppercase, no ambiguous chars)
        $suffix = strtoupper(Str::random(4));
        $candidate = "MM{$date}{$suffix}";

        // Ensure uniqueness (very unlikely collision, but be safe)
        $attempts = 0;
        while (static::where('resi', $candidate)->exists() && $attempts < 5) {
            $suffix = strtoupper(Str::random(4));
            $candidate = "MM{$date}{$suffix}";
            $attempts++;
        }

        return $candidate;
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function trackingUpdates()
    {
        return $this->hasMany(TrackingUpdate::class)->orderBy('created_at');
    }
}
