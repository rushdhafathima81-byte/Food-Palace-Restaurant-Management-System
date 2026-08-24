<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class StripeSetting extends Model
{
    protected $fillable = ['publishable_key', 'secret_key', 'webhook_secret', 'sandbox_mode', 'is_enabled'];

    protected $casts = [
        'sandbox_mode' => 'boolean',
        'is_enabled'   => 'boolean',
    ];

    protected function secretKey(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    protected function webhookSecret(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Crypt::decryptString($value) : null,
            set: fn ($value) => $value ? Crypt::encryptString($value) : null,
        );
    }

    /**
     * Enabled + Publishable Key + Secret Key இருந்தா மட்டும் true.
     * (Webhook secret optional-ஆ வச்சிருக்கோம் — checkout flow-க்கு அது கட்டாயம் இல்ல)
     */
    public function isReadyToShow(): bool
    {
        return $this->is_enabled
            && ! empty($this->publishable_key)
            && ! empty($this->secret_key);
    }
}
