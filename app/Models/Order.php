<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable=[
        'shop_id',
        'order_id',
        'payload'
    ];
    public function shop(){
        return $this->belongsTo(Shop::class);
    }
}
