<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrSession extends Model
{
    protected $table = 'qr_sessions';
    protected $guarded = [];


    //each session belong to one table
    public function table()
    {
        return $this->belongsTo(QrTable::class, 'qr_table_id');
    }

    //dinning session have many orders
    public function orders()
    {
        return $this->hasMany(QrOrder::class, 'qr_session_id');
    }
}