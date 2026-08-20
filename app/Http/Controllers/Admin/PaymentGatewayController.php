<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $gateways = PaymentGateway::orderBy('name')->get();

        return view('admin.payment-gateways.index', [
            'gateways' => $gateways,
        ]);
    }

    public function toggle(Request $request, PaymentGateway $paymentGateway)
    {
        $paymentGateway->is_enabled = ! $paymentGateway->is_enabled;
        $paymentGateway->save();

        return back()->with('success', $paymentGateway->name . ' ' . ($paymentGateway->is_enabled ? 'enabled' : 'disabled') . ' successfully.');
    }
}