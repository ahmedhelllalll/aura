<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'first_name',
        'last_name',
        'email',
        'address',
        'city',
        'phone',
        'total_price',
        'items',
        'status'
    ];
}
