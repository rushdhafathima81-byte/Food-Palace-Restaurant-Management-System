<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone_number',
        'address',
        'city',
        'order_type',
        'payment_method',
        'payment_status',
        'status',
        'subtotal',
        'discount',
        'delivery_fee',
        'service_charge',
        'tax',
        'total',
        'notes',
        'number_of_guests',
        'table_number',
        'pickup_time',
        'delivery_address',
        'delivery_instructions',
        'reservation_date',
        'reservation_time',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}