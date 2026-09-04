<?php

namespace App\Services;

use App\Models\Order;
use App\Models\SmsLenzSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an SMS through SMSlenz.
     */
    public function send(string $phone, string $message): bool
    {
        // Get SMSlenz settings from database
        $settings = SmsLenzSetting::first();

        // SMSlenz settings not configured
        if (!$settings) {
            Log::warning('SMSlenz settings not found.');

            return false;
        }

        // SMSlenz is disabled
        if (!$settings->enabled) {
            Log::warning('SMSlenz is disabled.');

            return false;
        }

        // Format phone number
        $phone = $this->formatPhoneNumber($phone);

        try {

            $response = Http::post(
                'https://smslenz.lk/api/send-sms',
                [
                    'user_id'   => $settings->user_id,
                    'api_key'   => $settings->api_key,
                    'sender_id' => $settings->sender_id,
                    'contact'   => $phone,
                    'message'   => $message,
                ]
            );

            Log::info('SMSlenz response', [
                'phone'  => $phone,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return $response->successful();

        } catch (\Throwable $e) {

            Log::error('SMSlenz error', [
                'phone'   => $phone,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Send order confirmation SMS.
     */
    public function sendOrderConfirmation(Order $order): bool
    {
        if (empty($order->phone_number)) {
            return false;
        }

        $paymentMethod = $order->payment?->payment_method ?? 'N/A';

        $message =
            "Food Palace: Your order #{$order->id} has been received. " .
            "Total: LKR " . number_format($order->total, 2) . ". " .
            "Payment Method: {$paymentMethod}. " .
            "Thank you for ordering with us!";

        return $this->send(
            $order->phone_number,
            $message
        );
    }

    /**
     * Send payment failed SMS.
     */
    public function sendPaymentFailed(Order $order): bool
    {
        if (empty($order->phone_number)) {
            return false;
        }

        $message =
            "Food Palace: We could not verify the payment for " .
            "order #{$order->id}. Please submit a valid payment receipt " .
            "or contact us.";

        return $this->send(
            $order->phone_number,
            $message
        );
    }

    /**
     * Send order status update SMS.
     */
    public function sendOrderStatusUpdate(
        Order $order,
        string $status
    ): bool {

        if (empty($order->phone_number)) {
            return false;
        }

        $message = match ($status) {

            'confirmed' =>
                "Food Palace: Your order #{$order->id} has been confirmed.",

            'preparing' =>
                "Food Palace: Your order #{$order->id} is now being prepared.",

            'completed' =>
                "Food Palace: Your order #{$order->id} has been completed. Thank you!",

            'cancelled' =>
                "Food Palace: Your order #{$order->id} has been cancelled.",

            default => null,
        };

        // Do not send SMS for unsupported statuses
        if (!$message) {
            return false;
        }

        return $this->send(
            $order->phone_number,
            $message
        );
    }

    /**
     * Convert Sri Lankan phone numbers to +94 format.
     */
    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[\s\-]/', '', $phone);

        if (str_starts_with($phone, '+94')) {
            return $phone;
        }

        if (str_starts_with($phone, '0')) {
            return '+94' . substr($phone, 1);
        }

        if (str_starts_with($phone, '94')) {
            return '+' . $phone;
        }

        return $phone;
    }
}