<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductWebhookReceived implements ShouldBroadcast
{
    public $product;
    public $shopId;

    public function __construct($shopId, $product)
    {
        $this->shopId = $shopId;
        $this->product = $product;
    }

    public function broadcastOn()
    { 
        \Log::info("Broadcasting on channel shop.$this->shopId");

        return new PrivateChannel("shop.{$this->shopId}");
    }

    public function broadcastAs()
    {
        return 'product.created';
    }
    
}
