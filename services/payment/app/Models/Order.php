<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'total_price', 'status', 'payment_id', 'payment_url'])]
class Order extends Model
{
    protected $casts = [
        'total_price' => 'decimal:2'
    ];

    public function products()
    {
        return $this->hasMany(OrderProduct::class);
    }
}
