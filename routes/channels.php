<?php

use Illuminate\Support\Facades\Broadcast;

/*Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
Broadcast::channel('products', function () {
    return true; 
});*/
/*Broadcast::channel('shop.{shopId}', function ($user, $shopId) {
    return (int) $user->shop_id === (int) $shopId;
    
});*/
Broadcast::channel('shop.{shopId}', function ($user, $shopId) {
    return true; // No authentication required
});

