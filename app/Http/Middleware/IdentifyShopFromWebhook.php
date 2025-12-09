<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Shop;

class IdentifyShopFromWebhook
{
    public function handle($request, Closure $next)
    {
        $domain = $request->header('X-Shopify-Shop-Domain');

        if (!$domain) {
            return response('Shop domain missing', 400);
        }

        $shop = Shop::where('domain', $domain)->first();

        if (!$shop) {
            return response('Shop not found', 404);
        }

        $request->merge(['shop' => $shop]);

        return $next($request);
    }
}
