<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SmsLenzSetting;
use Illuminate\Http\Request;

class SmsLenzSettingController extends Controller
{
    /**
     * Display SMSlenz settings.
     */
    public function index()
    {
        $settings = SmsLenzSetting::first();

        return view('dashboard.smslenz.settings', compact('settings'));
    }

    /**
     * Store or update SMSlenz settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'string', 'max:255'],
            'api_key' => ['required', 'string', 'max:1000'],
            'sender_id' => ['required', 'string', 'max:255'],
        ]);

        $settings = SmsLenzSetting::first();

        if ($settings) {
            $settings->update([
                'user_id' => $validated['user_id'],
                'api_key' => $validated['api_key'],
                'sender_id' => $validated['sender_id'],
                'enabled' => $request->boolean('enabled'),
            ]);
        } else {
            SmsLenzSetting::create([
                'user_id' => $validated['user_id'],
                'api_key' => $validated['api_key'],
                'sender_id' => $validated['sender_id'],
                'enabled' => $request->boolean('enabled'),
            ]);
        }

        return redirect()
            ->route('admin.smslenz.settings')
            ->with('success', 'SMSlenz settings updated successfully.');
    }

    /**
     * Send a test SMS.
     */
    public function sendTestSms(Request $request)
    {
        $request->validate([
            'test_phone' => [
                'required',
                'string',
                'regex:/^(?:0|94|\+94)7\d{8}$/',
            ],
        ]);

        $settings = SmsLenzSetting::first();

        if (!$settings) {
            return back()->with('error', 'SMSlenz settings have not been configured.');
        }

        if (!$settings->enabled) {
            return back()->with('error', 'SMSlenz is currently disabled.');
        }

        $smsService = app(\App\Services\SmsService::class);

        $message = 'Food Palace: This is a test SMS. Your SMSlenz integration is working successfully.';

        $sent = $smsService->send(
            $request->test_phone,
            $message
        );

        if ($sent) {
            return back()->with(
                'success',
                'Test SMS sent successfully.'
            );
        }

        return back()->with(
            'error',
            'Test SMS could not be sent. Please check the SMSlenz settings and logs.'
        );
    }
}