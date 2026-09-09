<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\NotifySmsService;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    /**
     * Display Test SMS page
     */
    public function test()
    {
        $sms_enabled = Setting::getValue('sms_enabled', '0') === '1';

        return view('sms.test', compact('sms_enabled'));
    }

    /**
     * Send Test SMS
     */
    public function sendTestSms(Request $request, NotifySmsService $sms)
    {
        // Check SMS Gateway status
        if (Setting::getValue('sms_enabled', '0') !== '1') {
            return back()->with(
                'error',
                'SMS Gateway is disabled. Please enable it from SMS Settings.'
            );
        }

        $request->validate([
            'mobile' => 'required',
            'message' => 'required',
        ]);

        $response = $sms->sendSms(
            $request->mobile,
            $request->message
        );

        if ($response->successful()) {
            return back()->with(
                'success',
                'SMS sent successfully!'
            );
        }

        return back()->with(
            'error',
            'SMS sending failed: ' . $response->body()
        );
    }
}