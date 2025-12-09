<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\OrderService;
use App\Events\ProductWebhookReceived;

class WebhookController extends Controller
{
    protected $orders;

    public function __construct(OrderService $orders)
    {
        $this->orders = $orders;
    }

    public function product(Request $request)
    {
        $shop = $request->shop;
        $payload = $request->all();
        Log::info("Webhook: Product Created", [
            'data' => $request->all()
        ]);
        $data = json_decode($request->getContent(), true);
        event(new ProductWebhookReceived(
            $shop->id,
            $data
        ));
        \Log::info("Event dispatched for shop {$shop->id}");

        return response('OK', 200);
    }

    public function order(Request $request)
    {
        $shop = $request->shop;
        $payload = $request->all();
         Log::info("Webhook: order Created", [
            'data' => $request->all()
        ]);
        $this->orders->saveFromWebhook($shop, $payload);

        return response('OK', 200);
    }
}
