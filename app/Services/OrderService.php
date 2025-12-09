<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function saveFromWebhook($shop, $payload)
    { 
        
        return Order::updateOrCreate(
            ['order_id' => $payload['id']],
            [
                'shop_id' => $shop->id,
                'total_price' => $payload['total_price'] ?? null,
                'currency' => $payload['currency'] ?? null,
                'customer_email' => $payload['customer']['email'] ?? null,
                'payload' => $payload
            ]
        );
    }
}
