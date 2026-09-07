<?php

namespace App\Models;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class TextLkSetting
{
    public function send(string $phone, string $message): array
    {
        $settings = DB::table('text_lk_settings')->first();

        if (!$settings || !$settings->enabled) {
            return [
                'success' => false,
                'error'   => 'Text.lk SMS is not enabled or configured.',
            ];
        }

        $recipient = $this->formatPhoneNumber($phone);

        try {
            $response = Http::withToken($settings->api_token)
                ->acceptJson()
                ->post('https://app.text.lk/api/v3/sms/send', [
                    'recipient' => $recipient,
                    'sender_id' => $settings->sender_id,
                    'type'      => 'plain',
                    'message'   => $message,
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data'    => $response->json(),
                ];
            }

            return [
                'success' => false,
                'error'   => $response->json('message')
                             ?? $response->json('error')
                             ?? 'Failed to send SMS via Text.lk.',
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function formatPhoneNumber(string $phone): string
    {
        // remove spaces, +, -, etc.
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($phone, '0')) {
            // 0757591301 -> 94757591301
            $phone = '94' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '94')) {
            $phone = '94' . $phone;
        }

        return $phone;
    }
}