<?php

namespace App\Http\Controllers;

use App\Models\QrTable;
use Illuminate\Http\Request;

class QrDineInController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QR SCAN
    |--------------------------------------------------------------------------
    |
    | Customer QR scan pandra idathu, existing menu/cart/checkout flow ku
    | anupudhu. Login venaam - table info session la vechi vechrukom.
    |
    */

    public function handleScan($tableNumber)
{
    $table = QrTable::where('table_number', $tableNumber)
        ->firstOrFail();

    // Already vera customer irundha, warning kaatunga
    if ($table->status === 'occupied' && session('active_dining_session') !== $tableNumber) {
        return redirect()->route('menu')
            ->with('info', 'This table is currently in use. If this is your table, continue ordering.');
    }

    session([
        'active_dining_session' => $tableNumber,
        'order_type' => 'dine_in',
    ]);

    $table->update(['status' => 'occupied']);

    return redirect()->route('menu');
}
}