<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Shop extends Model
{
    //
    protected $fillable = [
        'domain',
        'access_token',
        'shop_name',
        'email',
        'password'
    ];
    public function user(){
        return $this->hasMany(User::class);
    }
    public function order(){
        return $this->hasMany(Order::class);
    }
}
