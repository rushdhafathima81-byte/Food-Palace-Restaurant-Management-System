<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{

    public function testSms()
    {
        $sms_enabled = Setting::getValue('sms_enabled', '0') === '1';

        return view('sms.test', compact('sms_enabled'));
    }



    /**
     * Display SMS Gateway Settings
     */
    public function edit()
    {
        return view('admin.settings.sms', [
            'user_id' => Setting::getValue('notify_user_id', ''),
            'api_key' => Setting::getValue('notify_api_key', ''),
            'sender_id' => Setting::getValue('notify_sender_id', ''),

            // SMS Gateway status
            'sms_enabled' => Setting::getValue('sms_enabled', '0') === '1',
        ]);
    }

    /**
     * Update SMS Gateway Settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'notify_user_id' => [
                'required',
                'string',
                'max:255',
            ],

            'notify_api_key' => [
                'required',
                'string',
                'max:255',
            ],

            'notify_sender_id' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Save Notify.lk Credentials
        |--------------------------------------------------------------------------
        */

        Setting::setValue(
            'notify_user_id',
            $request->notify_user_id
        );

        Setting::setValue(
            'notify_api_key',
            $request->notify_api_key
        );

        Setting::setValue(
            'notify_sender_id',
            $request->notify_sender_id
        );

        /*
        |--------------------------------------------------------------------------
        | Save SMS Gateway Enable / Disable Status
        |--------------------------------------------------------------------------
        |
        | Checkbox:
        | checked   = 1
        | unchecked = 0
        |
        */

        Setting::setValue(
            'sms_enabled',
            $request->boolean('sms_enabled') ? '1' : '0'
        );

        return redirect()
            ->route('admin.settings.sms')
            ->with(
                'success',
                'SMS settings updated successfully!'
            );
    }
}