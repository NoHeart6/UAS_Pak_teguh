<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    /**
     * Simulate creating a Midtrans invoice for an order.
     *
     * @param Order $order
     * @return array ['success' => bool, 'invoice_url' => string, 'midtrans_transaction_id' => string|null]
     */
    public function createInvoice(Order $order): array
    {
        // --- Simulate Midtrans API call ---
        // In production: call Midtrans Snap API with order details.
        // For now: generate a fake transaction ID and redirect URL.

        $transactionId = 'MIDTRANS-' . strtoupper(Str::random(12));

        // Log the simulated invoice creation
        Log::info('[PaymentService] createInvoice called', [
            'order_id'        => $order->id,
            'order_number'    => $order->order_number,
            'total_amount'    => $order->total_amount,
            'dp_amount'       => $order->dp_amount,
            'transaction_id'  => $transactionId,
        ]);

        // Create a pending payment record
        Payment::create([
            'order_id'                => $order->id,
            'amount'                  => $order->dp_amount ?? $order->total_amount,
            'payment_type'            => $order->dp_amount ? 'dp' : 'pelunasan',
            'payment_method'          => 'midtrans',
            'status'                  => 'pending',
            'midtrans_transaction_id' => $transactionId,
        ]);

        return [
            'success'                 => true,
            'invoice_url'             => "https://simulate.midtrans.com/invoice/{$transactionId}",
            'midtrans_transaction_id' => $transactionId,
        ];
    }

    /**
     * Process a Midtrans payment callback / webhook payload.
     *
     * Expected payload keys (simulated):
     *   - transaction_id   string   Midtrans transaction ID
     *   - order_id         int      Our internal order ID
     *   - payment_type     string   'dp' | 'pelunasan'
     *   - amount           numeric
     *   - status_code      string   '200' = success, '201' = pending, '202' = failed
     *
     * @param array $payload
     * @return array ['success' => bool, 'message' => string]
     */
    public function processCallback(array $payload): array
    {
        $transactionId = $payload['transaction_id'] ?? null;
        $orderId       = $payload['order_id'] ?? null;
        $statusCode    = $payload['status_code'] ?? '202';

        Log::info('[PaymentService] processCallback received', $payload);

        if (!$transactionId || !$orderId) {
            Log::warning('[PaymentService] Callback missing required fields');
            return ['success' => false, 'message' => 'Missing transaction_id or order_id'];
        }

        // Find the payment record
        $payment = Payment::where('midtrans_transaction_id', $transactionId)->first();
        if (!$payment) {
            Log::warning("[PaymentService] Payment not found for transaction: {$transactionId}");
            return ['success' => false, 'message' => 'Payment record not found'];
        }

        // Map Midtrans status code to our internal status
        $newStatus = match ($statusCode) {
            '200' => 'success',
            '201' => 'pending',
            default => 'failed',
        };

        // Update payment record
        $payment->update([
            'status' => $newStatus,
            'paid_at' => $newStatus === 'success' ? now() : $payment->paid_at,
        ]);

        // If payment succeeded, advance order status
        if ($newStatus === 'success') {
            $order = Order::find($orderId);
            if ($order) {
                if ($payment->payment_type === 'dp') {
                    // DP paid → move to production
                    if ($order->status === 'pending') {
                        $order->update(['status' => 'production']);
                    }
                } elseif ($payment->payment_type === 'pelunasan') {
                    // Full payment → mark as ready (if currently in production/ready)
                    if (in_array($order->status, ['production', 'qc', 'ready'])) {
                        $order->update(['status' => 'ready']);
                    }
                }
            }
        }

        Log::info("[PaymentService] Callback processed: {$transactionId} → {$newStatus}");

        return [
            'success' => true,
            'message' => "Payment {$transactionId} updated to {$newStatus}",
        ];
    }
}
