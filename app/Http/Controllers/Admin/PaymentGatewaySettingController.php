<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CybersourceSetting;
use App\Models\PayhereSetting;
use App\Models\PaypalSetting;
use App\Models\StripeSetting;
use Illuminate\Http\Request;

class PaymentGatewaySettingController extends Controller
{
    /** Valid gateway slugs — single place to control what's allowed in the URL */
    protected array $allowedGateways = ['payhere', 'stripe', 'paypal', 'cybersource'];

    /**
     * Slug-க்கு ஏத்த model fetch பண்ணும் (row இல்லைன்னா create பண்ணும்).
     */
    protected function modelFor(string $gateway)
    {
        if (! in_array($gateway, $this->allowedGateways, true)) {
            abort(404);
        }

        return match ($gateway) {
            'payhere'     => PayhereSetting::firstOrCreate([]),
            'stripe'      => StripeSetting::firstOrCreate([]),
            'paypal'      => PaypalSetting::firstOrCreate([]),
            'cybersource' => CybersourceSetting::firstOrCreate([]),
        };
    }

    /**
     * Admin list page — 4 gateways, ஒவ்வொண்ணுக்கும் status + toggle.
     */
    public function index()
    {
        $gateways = [
            'payhere'     => PayhereSetting::firstOrCreate([]),
            'stripe'      => StripeSetting::firstOrCreate([]),
            'paypal'      => PaypalSetting::firstOrCreate([]),
            'cybersource' => CybersourceSetting::firstOrCreate([]),
        ];

        return view('admin.payment-gateways.index', compact('gateways'));
    }

    /**
     * Edit form — gateway-க்கு ஏத்த fields மட்டும் Blade-ல் காட்டப்படும்.
     */
    public function edit(string $gateway)
    {
        $setting = $this->modelFor($gateway);

        return view('admin.payment-gateways.edit', [
            'gateway' => $gateway,
            'setting' => $setting,
        ]);
    }

    /**
     * Credentials save/update பண்ணும். Secret field காலி விட்டா, old value அப்படியே இருக்கும்
     * (edit பண்றப்போ ஒவ்வொரு தடவையும் secret type பண்ண வேண்டியதில்லை).
     */
    public function update(Request $request, string $gateway)
    {
        $setting = $this->modelFor($gateway);

        $rules = match ($gateway) {
            'payhere' => [
                'merchant_id'     => 'required|string|max:255',
                'merchant_secret' => 'nullable|string|max:500',
            ],
            'stripe' => [
                'publishable_key' => 'required|string|max:255',
                'secret_key'      => 'nullable|string|max:500',
                'webhook_secret'  => 'nullable|string|max:500',
            ],
            'paypal' => [
                'client_id'     => 'required|string|max:255',
                'client_secret' => 'nullable|string|max:500',
            ],
            'cybersource' => [
                'merchant_id'   => 'required|string|max:255',
                'api_key'       => 'nullable|string|max:255',
                'shared_secret' => 'nullable|string|max:500',
            ],
        };

        $rules['sandbox_mode'] = 'nullable|boolean';

        $validated = $request->validate($rules);

        // Field names-ஐ hardcode பண்ணி வச்சிருக்கோம் (str_contains 'secret' guess பண்றதுக்கு பதிலா) — safer & explicit.
        $secretFields = ['merchant_secret', 'secret_key', 'webhook_secret', 'client_secret', 'shared_secret'];

        foreach ($validated as $key => $value) {
            if (in_array($key, $secretFields, true) && ! $request->filled($key)) {
                continue; // secret காலியா இருந்தா, old encrypted value overwrite பண்ண வேண்டாம்
            }

            if ($key === 'sandbox_mode') {
                continue; // கீழே தனியா boolean-ஆ handle பண்றோம்
            }

            $setting->{$key} = $value;
        }

        $setting->sandbox_mode = $request->boolean('sandbox_mode');
        $setting->save();

        return redirect()
            ->route('admin.payment-gateways.index')
            ->with('success', ucfirst($gateway).' credentials updated successfully.');
    }

    /**
     * Enable/Disable toggle. Enable பண்ண முயற்சிக்கும்போது credentials காலியா இருந்தா தடுக்கிறோம்,
     * இல்லைனா admin toggle ON பண்ணிட்டு credentials இல்லாம website-ல் broken gateway தெரியும்.
     */
    public function toggle(string $gateway)
{
    $setting = $this->modelFor($gateway);

    $credentialsComplete = match ($gateway) {
        'payhere' => !empty($setting->merchant_id)
            && !empty($setting->merchant_secret),

        'stripe' => !empty($setting->publishable_key)
            && !empty($setting->secret_key),

        'paypal' => !empty($setting->client_id)
            && !empty($setting->client_secret),

        'cybersource' => !empty($setting->merchant_id)
            && !empty($setting->api_key)
            && !empty($setting->shared_secret),

        default => false,
    };

    // Enable செய்யும்போது credentials கட்டாயம்
    if (!$setting->is_enabled && !$credentialsComplete) {
        return back()->with(
            'error',
            ucfirst($gateway) . ' **Credentials are incomplete. Please add the credentials first.**
.'
        );
    }

    $setting->is_enabled = !$setting->is_enabled;
    $setting->save();

    return back()->with(
        'success',
        ucfirst($gateway) . ' ' .
        ($setting->is_enabled ? 'enabled' : 'disabled') .
        ' successfully.'
    );
}
}