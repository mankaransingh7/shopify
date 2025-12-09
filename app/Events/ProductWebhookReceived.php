<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProductWebhookReceived implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $product;
    public $shopId;

    public function __construct($shopId, array $product)
    {
        $this->shopId = $shopId;
        $this->product = $product;
    }

    public function broadcastOn()
    { 
        Log::info("Broadcasting on channel shop.{$this->shopId}");

        return new PrivateChannel("shop.{$this->shopId}");
    }

    public function broadcastAs()
    {
        return 'product.created';
    }

    public function broadcastWith()
    {
        return [
            'product' => $this->product,
        ];
    }
}
