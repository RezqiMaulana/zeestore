<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [

        'customer_name',
        'whatsapp',
        'game_username',
        'product_name',
        'price',
        'notes',
        'status'

    ];
}
