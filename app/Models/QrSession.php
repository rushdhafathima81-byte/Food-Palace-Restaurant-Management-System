<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrSession extends Model
{
    protected $table = 'qr_sessions';
    protected $guarded = [];

    public function table()
    {
        return $this->belongsTo(QrTable::class, 'qr_table_id');
    }

    public function orders()
    {
        return $this->hasMany(QrOrder::class, 'qr_session_id');
    }
}