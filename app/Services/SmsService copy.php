<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    // public function send(string $phone, string $message): bool
    // {
    //     if (!config('services.sms_lenz.enabled')) {
    //         return false;
    //     }

    //     try {
    //         $response = Http::post('https://smslenz.lk/api/send-sms', [
    //             'user_id' => config('services.sms_lenz.user_id'),
    //             'api_key' => config('services.sms_lenz.api_key'),
    //             'sender_id' => config('services.sms_lenz.sender_id'),
    //             'contact' => $phone,
    //             'message' => $message,
    //         ]);

    //         Log::info('SMSlenz response', [
    //             'status' => $response->status(),
    //             'body' => $response->body(),
    //         ]);

    //         return $response->successful();

    //     } catch (\Exception $e) {

    //         Log::error('SMSlenz error', [
    //             'message' => $e->getMessage(),
    //         ]);

    //         return false;
    //     }
    // }
    public function send(string $phone, string $message): bool
    {
        if (!config('services.sms_lenz.enabled')) {
            return false;
        }

        $phone = $this->formatPhoneNumber($phone);

        try {
            $response = Http::post('https://smslenz.lk/api/send-sms', [
                'user_id' => config('services.sms_lenz.user_id'),
                'api_key' => config('services.sms_lenz.api_key'),
                'sender_id' => config('services.sms_lenz.sender_id'),
                'contact' => $phone,
                'message' => $message,
            ]);

            Log::info('SMSlenz response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return $response->successful();

        } catch (\Throwable $e) {

            Log::error('SMSlenz error', [
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[\s\-]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            return '+94' . substr($phone, 1);
        }

        if (str_starts_with($phone, '94')) {
            return '+' . $phone;
        }

        if (str_starts_with($phone, '+94')) {
            return $phone;
        }

        return $phone;
    }
}