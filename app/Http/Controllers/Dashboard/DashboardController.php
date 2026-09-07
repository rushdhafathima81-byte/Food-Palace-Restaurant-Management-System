<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();


        /*
        |--------------------------------------------------------------------------
        | BASIC STATISTICS
        |--------------------------------------------------------------------------
        */

        $totalOrders = Order::count();

        $totalCustomers = User::count();

        $totalMenuItems = MenuItem::count();

        $totalRevenue = Order::sum('total');


        /*
        |--------------------------------------------------------------------------
        | TODAY'S STATISTICS
        |--------------------------------------------------------------------------
        */

        $todayOrders = Order::whereDate('created_at', $today)
            ->count();

        $todayRevenue = Order::whereDate('created_at', $today)
            ->sum('total');

        $todayCustomers = User::whereDate('created_at', $today)
            ->count();

        $averageOrderValue = $todayOrders > 0
            ? $todayRevenue / $todayOrders
            : 0;


        /*
        |--------------------------------------------------------------------------
        | ORDER STATUS
        |--------------------------------------------------------------------------
        */

        $pendingOrders = Order::where('status', 'pending')->count();

        $confirmedOrders = Order::where('status', 'confirmed')->count();

        $preparingOrders = Order::where('status', 'preparing')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $cancelledOrders = Order::where('status', 'cancelled')->count();


        /*
        |--------------------------------------------------------------------------
        | REVENUE ANALYTICS
        |--------------------------------------------------------------------------
        */

        $revenueAnalytics = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(*) as orders')
            )
            ->whereDate(
                'created_at',
                '>=',
                Carbon::today()->subDays(6)
            )
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | LIVE ORDERS
        |--------------------------------------------------------------------------
        */

        $liveOrders = Order::whereIn('status', [
                'pending',
                'confirmed',
                'preparing'
            ])
            ->latest()
            ->take(6)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | TODAY'S RESERVATIONS
        |--------------------------------------------------------------------------
        */

        $todayReservations = Order::where(
                'order_type',
                'table_reservation'
            )
            ->whereDate(
                'reservation_date',
                $today
            )
            ->orderBy('reservation_time')
            ->take(6)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RESERVATION COUNTS
        |--------------------------------------------------------------------------
        */

        $totalReservationsToday = Order::where(
                'order_type',
                'table_reservation'
            )
            ->whereDate('reservation_date', $today)
            ->count();

        $confirmedReservationsToday = Order::where(
                'order_type',
                'table_reservation'
            )
            ->whereDate('reservation_date', $today)
            ->where('status', 'confirmed')
            ->count();

        $pendingReservationsToday = Order::where(
                'order_type',
                'table_reservation'
            )
            ->whereDate('reservation_date', $today)
            ->where('status', 'pending')
            ->count();

        $cancelledReservationsToday = Order::where(
                'order_type',
                'table_reservation'
            )
            ->whereDate('reservation_date', $today)
            ->where('status', 'cancelled')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | POPULAR MENU ITEMS
        |--------------------------------------------------------------------------
        */

        // $popularMenuItems = DB::table('order_items')
        //     ->join(
        //         'menu_items',
        //         'order_items.menu_item_id',
        //         '=',
        //         'menu_items.id'
        //     )
        //     ->select(
        //         'menu_items.id',
        //         'menu_items.name',
        //         DB::raw('SUM(order_items.quantity) as total_quantity'),
        //         DB::raw(
        //             'SUM(order_items.quantity * order_items.price) as total_revenue'
        //         )
        //     )
        //     ->groupBy(
        //         'menu_items.id',
        //         'menu_items.name'
        //     )
        //     ->orderByDesc('total_quantity')
        //     ->take(5)
        //     ->get();
        $popularMenuItems = DB::table('order_items')
        ->join(
            'menu_items',
            'order_items.menu_item_id',
            '=',
            'menu_items.id'
        )
        ->select(
            'menu_items.id',
            'menu_items.name',
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.total) as total_revenue')
        )
        ->groupBy(
            'menu_items.id',
            'menu_items.name'
        )
        ->orderByDesc('total_quantity')
        ->take(5)
        ->get();


        /*
        |--------------------------------------------------------------------------
        | PAYMENT ANALYTICS
        |--------------------------------------------------------------------------
        */

        // $paymentAnalytics = DB::table('payments')
        //     ->select(
        //         'payment_method',
        //         DB::raw('COUNT(*) as total_payments'),
        //         DB::raw('SUM(amount) as total_amount')
        //     )
        //     ->groupBy('payment_method')
        //     ->orderByDesc('total_amount')
        //     ->get();

        /*
        |--------------------------------------------------------------------------
        | PAYMENT ANALYTICS
        |--------------------------------------------------------------------------
        */

        // $paymentAnalytics = DB::table('payments')
        //     ->select(
        //         DB::raw("
        //             CASE
        //                 WHEN payment_gateway IS NOT NULL
        //                     AND payment_gateway != ''
        //                     THEN payment_gateway
        //                 ELSE payment_method
        //             END as payment_type
        //         "),
        //         DB::raw('COUNT(*) as total_payments'),
        //         DB::raw('SUM(amount) as total_amount')
        //     )
        //     ->groupBy(DB::raw("
        //         CASE
        //             WHEN payment_gateway IS NOT NULL
        //                 AND payment_gateway != ''
        //                 THEN payment_gateway
        //             ELSE payment_method
        //         END
        //     "))
        //     ->orderByDesc('total_amount')
        //     ->get();
        $paymentAnalytics = DB::table('payments')
    ->select(
        'payment_gateway',
        'payment_method',
        DB::raw('COUNT(*) as total_payments'),
        DB::raw('SUM(amount) as total_amount')
    )
    ->groupBy(
        'payment_gateway',
        'payment_method'
    )
    ->orderByDesc('total_amount')
    ->get();


        /*
        |--------------------------------------------------------------------------
        | PAYMENT STATUS
        |--------------------------------------------------------------------------
        */

        $successfulPayments = DB::table('payments')
            ->where('status', 'paid')
            ->count();

        $pendingPayments = DB::table('payments')
            ->where('status', 'pending')
            ->count();

        $failedPayments = DB::table('payments')
            ->where('status', 'failed')
            ->count();


        /*
        |--------------------------------------------------------------------------
        | ACTION REQUIRED
        |--------------------------------------------------------------------------
        */

        $ordersNeedConfirmation = Order::where(
            'status',
            'pending'
        )->count();

        $paymentsNeedVerification = DB::table('payments')
            ->where('status', 'pending')
            ->count();

        $reservationsNeedConfirmation = $pendingReservationsToday;


        /*
        |--------------------------------------------------------------------------
        | RECENT ORDERS
        |--------------------------------------------------------------------------
        */

        $recentOrders = Order::latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('dashboard.dashboard', compact(

            // Basic
            'totalOrders',
            'totalCustomers',
            'totalMenuItems',
            'totalRevenue',

            // Today
            'todayOrders',
            'todayRevenue',
            'todayCustomers',
            'averageOrderValue',

            // Order status
            'pendingOrders',
            'confirmedOrders',
            'preparingOrders',
            'completedOrders',
            'cancelledOrders',

            // Revenue
            'revenueAnalytics',

            // Live orders
            'liveOrders',

            // Reservations
            'todayReservations',
            'totalReservationsToday',
            'confirmedReservationsToday',
            'pendingReservationsToday',
            'cancelledReservationsToday',

            // Menu
            'popularMenuItems',

            // Payments
            'paymentAnalytics',
            'successfulPayments',
            'pendingPayments',
            'failedPayments',

            // Alerts
            'ordersNeedConfirmation',
            'paymentsNeedVerification',
            'reservationsNeedConfirmation',

            // Recent
            'recentOrders'
        ));
    }
}