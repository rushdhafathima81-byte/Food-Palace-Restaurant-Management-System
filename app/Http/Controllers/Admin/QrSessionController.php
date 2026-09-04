<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\QrOrderController;
use App\Models\QrSession;
use Illuminate\Http\Request;

class QrSessionController extends Controller
{


    //show dining session page
    public function index()
    {
        $sessions = QrSession::with(['table', 'orders.items.product'])
            ->whereIn('status', ['active', 'payment_pending'])
            ->latest()
            ->paginate(15);

        return view('dashboard.qrsessions.index', compact('sessions'));
    }

    //used when the customer chooses Cash as the payment method. It allows the restaurant 
    //admin/staff to confirm that they have received the cash payment
    public function confirmCash(QrSession $session, QrOrderController $qrOrderController)
    {
        if ($session->payment_status !== 'pending_cash') {
            return back()->with('error', 'This session is not waiting on a cash payment.');
        }

        $qrOrderController->markSessionPaid($session, 'cash');

        return back()->with('success', 'Payment confirmed — table ' . $session->table->table_number . ' is now free.');
    }
}