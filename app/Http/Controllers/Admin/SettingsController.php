<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('admin.settings.sms', [
            'user_id'   => Setting::getValue('notify_user_id'),
            'api_key'   => Setting::getValue('notify_api_key'),
            'sender_id' => Setting::getValue('notify_sender_id'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'notify_user_id'   => 'required',
            'notify_api_key'   => 'required',
            'notify_sender_id' => 'required',
        ]);

        Setting::setValue('notify_user_id', $request->notify_user_id);
        Setting::setValue('notify_api_key', $request->notify_api_key);
        Setting::setValue('notify_sender_id', $request->notify_sender_id);

        return back()->with('success', 'SMS settings updated successfully!');
    }
}