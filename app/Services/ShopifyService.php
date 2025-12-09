<?php

namespace App\Services;

use PHPShopify\ShopifySDK;
use PHPShopify\AuthHelper;

class ShopifyService
{
    public function clientFor($shop)
{
    
    ShopifySDK::config([
        'ShopUrl'     => $shop->domain,
        'AccessToken' => $shop->access_token,
        'ApiVersion'  => '2024-07',
    ]);

    return new ShopifySDK();
}

   public function getAccessToken($shopDomain)
{
    ShopifySDK::config([
        'ShopUrl'      => $shopDomain,
        'ApiKey'       => env('SHOPIFY_API_KEY'),
        'SharedSecret' => env('SHOPIFY_API_SECRET'),
    ]);

    return AuthHelper::getAccessToken();
}


    public function getShopInfoByDomain($shopDomain, $accessToken)
{
    $sdk = new ShopifySDK([
        'ShopUrl'     => $shopDomain,
        'AccessToken' => $accessToken,
        'ApiVersion' => '2024-07',
    ]);

    return $sdk->Shop->get();
}

    public function getProducts($shop, $params = [])
    {
        return $this->clientFor($shop)->Product->get($params);
    }

    public function getOrders($shop, $params = [])
    {
        return $this->clientFor($shop)->Order->get($params);
    }

    public function createWebhook($shop, $topic, $address)
    {
        return $this->clientFor($shop)->Webhook->post([
            'topic'   => $topic,
            'address' => $address,
            'format'  => 'json',
        ]);
    }

    public function deleteWebhook($shop, $id)
    {
        return $this->clientFor($shop)->Webhook($id)->delete();
    }
}
