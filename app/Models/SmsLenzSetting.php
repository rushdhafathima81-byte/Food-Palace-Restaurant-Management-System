<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsLenzSetting extends Model
{
    protected $table = 'sms_lenz_settings';

    protected $fillable = [
        'user_id',
        'api_key',
        'sender_id',
        'enabled',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];
}