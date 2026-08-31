<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;

class NotifySmsService
{
    public function sendSms(string $to, string $message)
    {
        return Http::get('https://app.notify.lk/api/v1/send', [
            'user_id'   => Setting::getValue('notify_user_id'),
            'api_key'   => Setting::getValue('notify_api_key'),
            'sender_id' => Setting::getValue('notify_sender_id'),
            'to'        => $to,
            'message'   => $message,
        ]);
    }
}