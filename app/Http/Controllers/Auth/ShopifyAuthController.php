<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\ShopifyService;
use App\Services\ShopService;
use App\Services\WebhookService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\User;

class ShopifyAuthController extends Controller
{
    protected $shopify;
    protected $shops;
    protected $webhooks;

    public function __construct(
        ShopifyService $shopify,
        ShopService $shops,
        WebhookService $webhooks
    ) {
        $this->shopify = $shopify;
        $this->shops = $shops;
        $this->webhooks = $webhooks;
    }

    public function install(Request $request)
    {
        $shop = strtolower($request->query('shop'));

        if (!$shop || !Str::endsWith($shop, '.myshopify.com')) {
            abort(400, 'Invalid shop parameter.');
        }

        $apiKey = env('SHOPIFY_API_KEY');
        $scopes = env('SHOPIFY_SCOPES');
        $redirect = env('SHOPIFY_REDIRECT');

        if (!$apiKey || !$scopes || !$redirect) {
            abort(500, 'Shopify env variables missing.');
        }

        $state = Str::random(40);
        session(['shopify_state' => $state]);

        $oauthUrl = "https://{$shop}/admin/oauth/authorize?" . http_build_query([
            'client_id'     => $apiKey,
            'scope'         => $scopes,
            'redirect_uri'  => $redirect,
            'state'         => $state,
        ]);

        return redirect()->away($oauthUrl);
    }

   public function callback(Request $request)
{
    $shopDomain = strtolower($request->query('shop'));
    $code = $request->query('code');
    $state = $request->query('state');

    if (!$shopDomain || !$code || !$state) {
        abort(400, 'Missing required parameters.');
    }

    if ($state !== session('shopify_state')) {
        abort(400, 'Invalid state');
    }

    $accessToken = $this->shopify->getAccessToken($shopDomain);

    $shopInfo = $this->shopify->getShopInfoByDomain($shopDomain, $accessToken);

    $shopRecord = $this->shops->saveShop($shopDomain, $accessToken, [
        'name'     => $shopInfo['name'] ?? null,
        'email'    => $shopInfo['email'] ?? null,
        'plan'     => $shopInfo['plan_name'] ?? null,
        'country'  => $shopInfo['country'] ?? null,
        'currency' => $shopInfo['currency'] ?? null,
    ]);

    $user = User::firstOrCreate(
        ['email' => $shopInfo['email']],
        [
            'name'     => $shopInfo['name'] ?? $shopDomain,
            'shop_id'  => $shopRecord->id,
            'password' => bcrypt(Str::random(16)),
        ]
    );

    $this->webhooks->registerAll($shopRecord);
    $user->assignRole('store-owner');

    Auth::login($user);
    return redirect('/dashboard');
    /*return response()->json([
        'success' => true,
        'message' => 'Shop installed successfully',
        'shop'    => $shopRecord
    ]);*/
}

}
