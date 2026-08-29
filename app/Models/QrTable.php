<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrTable extends Model
{
    protected $table = 'qr_tables';
    protected $guarded = [];

    public function sessions()
    {
        return $this->hasMany(QrSession::class, 'qr_table_id');
    }

    public function activeSession()
    {
        return $this->hasOne(QrSession::class, 'qr_table_id')
            ->where('status', 'active')
            ->latestOfMany();
    }
}