<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Order extends Model
{

protected $fillable=[
    'user_id',
    'table_id',
    'order_type',
    'status',
    'total_amount'
];


// Order belongs to customer

public function user()
{
    return $this->belongsTo(User::class);
}


// Order belongs to table

public function table()
{
    return $this->belongsTo(
        RestaurantTable::class,
        'table_id'
    );
}


// One order has many order items

public function orderItems()
{
    return $this->hasMany(OrderItem::class);
}


// One order has one payment

// public function payment()
// {
//     return $this->hasOne(Payment::class);
// }

}