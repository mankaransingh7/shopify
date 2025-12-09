<?php

namespace App\Services;

use App\Models\Shop;

class ShopService
{
    public function findByDomain($domain)
    {
        return Shop::where('domain', $domain)->first();
    }

    public function saveShop($domain, $accessToken, $data = [])
    {
        return Shop::updateOrCreate(
            ['domain' => $domain],
            array_merge(['access_token' => $accessToken], $data)
        );
    }

    public function deactivateShop($domain)
    {
        $shop = $this->findByDomain($domain);
        if ($shop) {
            $shop->access_token = null;
            $shop->save();
        }
        return $shop;
    }

    public function find($id)
    {
        return Shop::find($id);
    }
}
