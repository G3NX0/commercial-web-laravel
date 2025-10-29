<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_name', 'phone', 'email',
        'province', 'city', 'district', 'zip', 'address', 'note',
        'courier_provider', 'courier_service', 'courier_eta',
        'payment_method',
        'subtotal', 'shipping_cost', 'discount', 'total',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

