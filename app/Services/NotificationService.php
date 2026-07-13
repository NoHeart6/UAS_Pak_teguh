<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Send order confirmation notification to the customer.
     *
     * In production: send email / WhatsApp using a third-party API.
     * For now: log the event.
     *
     * @param Order $order
     * @return void
     */
    public function sendOrderConfirmation(Order $order): void
    {
        Log::info('[NotificationService] Order confirmation', [
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
            'customer'     => $order->customer_name,
            'email'        => $order->email,
            'phone'        => $order->phone,
            'total'        => $order->total_amount,
            'dp'           => $order->dp_amount,
        ]);

        // Simulate: log in dev so artisan serve logs show it
        Log::info('[NotificationService] Order confirmation sent', [
            'order_number' => $order->order_number,
            'customer' => $order->customer_name,
        ]);
    }

    /**
     * Send status-update notification when an order progresses to a new stage.
     *
     * In production: send email / WhatsApp with tracking link.
     * For now: log the event.
     *
     * @param Order $order
     * @param string $stage  e.g. 'production', 'qc', 'ready', 'shipped', 'delivered'
     * @return void
     */
    public function sendStatusUpdate(Order $order, string $stage): void
    {
        $stageLabels = [
            'pending'   => 'Menunggu Pembayaran',
            'production' => 'Produksi',
            'qc'        => 'Quality Check',
            'ready'     => 'Siap Kirim',
            'shipped'   => 'Dikirim',
            'delivered' => 'Selesai',
        ];

        $label = $stageLabels[$stage] ?? ucfirst($stage);

        Log::info('[NotificationService] Status update', [
            'order_id'     => $order->id,
            'order_number' => $order->order_number,
            'stage'        => $stage,
            'label'        => $label,
            'customer'     => $order->customer_name,
        ]);

        Log::info('[NotificationService] Status update sent', [
            'order_number' => $order->order_number,
            'stage' => $stage,
            'customer' => $order->customer_name,
        ]);
    }
}
