<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookHmac
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $hmacHeader = $request->header('X-Shopify-Hmac-Sha256');
        $data = $request->getContent(); 
        $secret = env('SHOPIFY_API_SECRET');
        $calculated = base64_encode(hash_hmac('sha256', $data, $secret, true));
        if (!hash_equals($hmacHeader, $calculated)) {
            abort(401, 'Invalid webhook HMAC');
        }

        return $next($request);
    }
}
