<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class VerifyShopifyHmac
{
    public function handle($request, Closure $next)
    {
        $hmac = $request->hmac;
        $data = $request->except(['hmac', 'signature']);

        ksort($data);

        $computed = hash_hmac('sha256', urldecode(http_build_query($data)), env('SHOPIFY_API_SECRET'));

        if (!hash_equals($hmac, $computed)) {
            Log::warning("Invalid HMAC attempted", ['ip'=>$request->ip()]);
            return response("Unauthorized request - HMAC verification failed", 401);
        }

        return $next($request);
    }
}
