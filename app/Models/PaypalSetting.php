<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PaypalSetting extends Model
{
    protected $fillable = ['client_id', 'client_secret', 'sandbox_mode', 'is_enabled'];

    protected $casts = [
        'sandbox_mode' => 'boolean',
        'is_enabled'   => 'boolean',
    ];

    protected function clientSecret(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    public function isReadyToShow(): bool
    {
        return $this->is_enabled
            && ! empty($this->client_id)
            && ! empty($this->client_secret);
    }
}
