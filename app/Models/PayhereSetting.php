<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class PayhereSetting extends Model
{
    protected $fillable = ['merchant_id', 'merchant_secret', 'sandbox_mode', 'is_enabled'];

    protected $casts = [
        'sandbox_mode' => 'boolean',
        'is_enabled'   => 'boolean',
    ];

    protected function merchantSecret(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    /**
     * Website-la இந்த gateway காட்டணுமா-ன்னு check பண்ணும் single source of truth.
     * Enabled + Merchant ID + Merchant Secret மூணும் இருந்தா மட்டும் true.
     */
    public function isReadyToShow(): bool
    {
        return $this->is_enabled
            && ! empty($this->merchant_id)
            && ! empty($this->merchant_secret);
    }
}
