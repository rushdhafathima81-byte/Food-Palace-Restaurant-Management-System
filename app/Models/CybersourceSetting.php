<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class CybersourceSetting extends Model
{
    protected $fillable = ['merchant_id', 'api_key', 'shared_secret', 'sandbox_mode', 'is_enabled'];

    protected $casts = [
        'sandbox_mode' => 'boolean',
        'is_enabled'   => 'boolean',
    ];

    protected function sharedSecret(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    public function isReadyToShow(): bool
    {
        return $this->is_enabled
            && ! empty($this->merchant_id)
            && ! empty($this->api_key)
            && ! empty($this->shared_secret);
    }
}
