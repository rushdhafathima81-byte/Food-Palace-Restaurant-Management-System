<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrOrder extends Model
{
    protected $table = 'qr_orders';
    protected $guarded = [];

    public function session()
    {
        return $this->belongsTo(QrSession::class, 'qr_session_id');
    }

    public function items()
    {
        return $this->hasMany(QrOrderItem::class, 'qr_order_id');
    }
    
}