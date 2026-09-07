<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TextLkSettingController extends Controller
{
    public function index()
    {
        $settings = DB::table('text_lk_settings')->first();

        return view('dashboard.TextLk.textlk', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'sender_id' => ['required', 'string', 'max:11'],
            'api_token' => ['required', 'string'],
            'enabled'   => ['nullable', 'boolean'],
        ]);

        $validated['enabled'] = $request->boolean('enabled');

        $settings = DB::table('text_lk_settings')->first();

        if ($settings) {
            DB::table('text_lk_settings')
                ->where('id', $settings->id)
                ->update($validated);
        } else {
            DB::table('text_lk_settings')->insert($validated);
        }

        return redirect()
            ->route('admin.textlk.settings')
            ->with('success', 'Text.lk settings saved successfully.');
    }

   public function sendTestSms(Request $request)
{
    $request->validate([
        'test_phone' => ['required', 'string'],
    ]);

    $textLk = app()->make('App\\Services\\TextLkService');

    $result = $textLk->send(
        $request->input('test_phone'),
        'This is a test message from Food Palace via Text.lk.'
    );

    if (is_array($result) && ($result['success'] ?? false)) {
        return back()->with('success', 'Test SMS sent successfully via Text.lk.');
    }

    $errorMessage = is_array($result) ? ($result['error'] ?? 'Unknown error occurred.') : 'SMS service returned an unexpected response.';

    return back()->withErrors(['test_phone' => $errorMessage]);
}
}