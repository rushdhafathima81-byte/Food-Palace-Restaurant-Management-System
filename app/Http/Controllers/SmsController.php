<?php

namespace App\Http\Controllers;

use App\Services\NotifySmsService;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function sendTestSms(Request $request, NotifySmsService $sms)
    {
        $request->validate([
            'mobile' => 'required',
            'message' => 'required',
        ]);

        $response = $sms->sendSms(
            $request->mobile,
            $request->message
        );

        if ($response->successful()) {
            return back()->with('success', 'SMS sent successfully!');
        }

        return back()->with(
            'error',
            'SMS sending failed: ' . $response->body()
        );
    }
}