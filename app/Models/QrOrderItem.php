<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrOrderItem extends Model
{
    protected $table = 'qr_order_items';
    protected $guarded = [];

    public function order()
    {
        return $this->belongsTo(QrOrder::class, 'qr_order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}