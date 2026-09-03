<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\MenuItem;

class QrOrderItem extends Model
{
    protected $table = 'qr_order_items';

    protected $fillable = [
        'qr_order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    public function order()
    {
        return $this->belongsTo(QrOrder::class, 'qr_order_id');
    }

    public function product()
    {
        return $this->belongsTo(MenuItem::class, 'product_id');
    }
}