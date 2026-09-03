<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrTable extends Model
{
    protected $table = 'qr_tables';
    protected $guarded = [];


    //one table has many session
    public function sessions()
    {
        return $this->hasMany(QrSession::class, 'qr_table_id');
    }

    //find active session if it already has active session they can use that not created new session sothat i used it
    public function activeSession()
    {
        return $this->hasOne(QrSession::class, 'qr_table_id')
            ->where('status', 'active')
            ->latestOfMany();
    }
}