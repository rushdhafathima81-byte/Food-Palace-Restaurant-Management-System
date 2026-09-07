@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid">

{{-- =========================================================
    Dashboard Header
========================================================== --}}
<!-- <div class="row align-items-center mb-4">

    <div class="col-md-7">
        <div>
            <h3 class="mb-1">Dashboard</h3>

            <p class="text-muted mb-0">
                Welcome to Food Palace Admin Dashboard
            </p>
        </div>
    </div>

    {{-- Date + Live Clock --}}
    <div class="col-md-5 mt-3 mt-md-0">

        <div class="d-flex justify-content-md-end">

            <div class="card mb-0">

                <div class="card-body py-2 px-3">

                    <div class="d-flex align-items-center">

                        {{-- Calendar Icon --}}
                        
                        <div class="bg-primary rounded p-2 text-white d-flex align-items-center justify-content-center"
                            style="width:45px;height:45px;">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                width="22"
                                height="22"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>

                                <line x1="16" y1="2" x2="16" y2="6"></line>

                                <line x1="8" y1="2" x2="8" y2="6"></line>

                                <line x1="3" y1="10" x2="21" y2="10"></line>

                            </svg>

                        </div>

                        {{-- Date --}}
                        <div class="me-4">

                            <small class="text-muted d-block">
                                Today
                            </small>

                            <span class="fw-semibold"
                                  id="live-date">
                                Loading...
                            </span>

                        </div>

                        {{-- Clock --}}
                        <div>

                            <small class="text-muted d-block">
                                Live Time
                            </small>

                            <span class="fw-semibold"
                                  id="live-clock">
                                00:00:00
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div> -->


<!-- {{-- =========================================================
    Executive KPI Cards
========================================================== --}}

<div class="row g-3 mb-4">

    {{-- Today's Revenue --}}
    <div class="col-xl-3 col-md-6">

        <div class="card h-100 border-0 shadow-sm dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex align-items-start justify-content-between">

                    <div>

                        <p class="text-muted mb-2 small fw-medium">
                            Today's Revenue
                        </p>

                        <h3 class="mb-2 fw-bold">
                            Rs. {{ number_format($todayRevenue, 2) }}
                        </h3>

                        <span class="text-muted small">
                            Revenue generated today
                        </span>

                    </div>

                    <div class="kpi-icon kpi-revenue">

                        <svg width="24"
                             height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>

                            <line x1="2" y1="10" x2="22" y2="10"></line>

                            <circle cx="12" cy="15" r="2"></circle>

                        </svg>

                    </div>

                </div>

                <div class="mt-3">

                    <span class="kpi-trend positive">
                        <svg width="14" height="14"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <polyline points="18 15 12 9 6 15"></polyline>

                        </svg>

                        Today's performance
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Today's Orders --}}
    <div class="col-xl-3 col-md-6">

        <div class="card h-100 border-0 shadow-sm dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex align-items-start justify-content-between">

                    <div>

                        <p class="text-muted mb-2 small fw-medium">
                            Today's Orders
                        </p>

                        <h3 class="mb-2 fw-bold">
                            {{ $todayOrders }}
                        </h3>

                        <span class="text-muted small">
                            Orders received today
                        </span>

                    </div>

                    <div class="kpi-icon kpi-orders">

                        <svg width="24"
                             height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M6 2l1 5h10l1-5"></path>

                            <path d="M5 7h14l1 15H4L5 7z"></path>

                            <path d="M9 11v6"></path>

                            <path d="M15 11v6"></path>

                        </svg>

                    </div>

                </div>

                <div class="mt-3">

                    <span class="kpi-trend positive">

                        <svg width="14"
                             height="14"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <polyline points="18 15 12 9 6 15"></polyline>

                        </svg>

                        Live order activity

                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Average Order Value --}}
    <div class="col-xl-3 col-md-6">

        <div class="card h-100 border-0 shadow-sm dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex align-items-start justify-content-between">

                    <div>

                        <p class="text-muted mb-2 small fw-medium">
                            Average Order Value
                        </p>

                        <h3 class="mb-2 fw-bold">
                            Rs. {{ number_format($averageOrderValue, 2) }}
                        </h3>

                        <span class="text-muted small">
                            Average value per order
                        </span>

                    </div>

                    <div class="kpi-icon kpi-average">

                        <svg width="24"
                             height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <line x1="12" y1="2" x2="12" y2="22"></line>

                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14.5a3.5 3.5 0 0 1 0 7H6"></path>

                        </svg>

                    </div>

                </div>

                <div class="mt-3">

                    <span class="text-muted small">
                        Based on today's orders
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Pending Orders --}}
    <div class="col-xl-3 col-md-6">

        <div class="card h-100 border-0 shadow-sm dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex align-items-start justify-content-between">

                    <div>

                        <p class="text-muted mb-2 small fw-medium">
                            Pending Orders
                        </p>

                        <h3 class="mb-2 fw-bold">
                            {{ $pendingOrders }}
                        </h3>

                        <span class="text-muted small">
                            Orders awaiting confirmation
                        </span>

                    </div>

                    <div class="kpi-icon kpi-pending">

                        <svg width="24"
                             height="24"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="12" cy="12" r="9"></circle>

                            <polyline points="12 7 12 12 15 14"></polyline>

                        </svg>

                    </div>

                </div>

                <div class="mt-3">

                    @if($pendingOrders > 0)

                        <span class="kpi-trend warning">

                            <span class="status-dot"></span>

                            Requires attention

                        </span>

                    @else

                        <span class="kpi-trend positive">

                            <span class="status-dot"></span>

                            All orders handled

                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div> -->


{{-- =========================================================
    Executive KPI Cards
========================================================== --}}

<div class="row g-3 mb-4">

    {{-- Total Orders --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Total Orders
                        </span>

                        <h3 class="kpi-value">
                            {{ number_format($totalOrders) }}
                        </h3>

                        <span class="kpi-description">
                            All orders received
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-blue">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M6 2l1 5h10l1-5"></path>

                            <path d="M5 7h14l1 15H4L5 7z"></path>

                            <path d="M9 11v6"></path>

                            <path d="M15 11v6"></path>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator blue"></span>

                    <span>
                        Overall order volume
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Total Revenue --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Total Revenue
                        </span>

                        <h3 class="kpi-value revenue-value">
                            Rs. {{ number_format($totalRevenue, 2) }}
                        </h3>

                        <span class="kpi-description">
                            Revenue generated
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-green">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="2" y="5"
                                  width="20"
                                  height="14"
                                  rx="2"></rect>

                            <line x1="2"
                                  y1="10"
                                  x2="22"
                                  y2="10"></line>

                            <circle cx="12"
                                    cy="15"
                                    r="2"></circle>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator green"></span>

                    <span>
                        Overall revenue
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Total Customers --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Total Customers
                        </span>

                        <h3 class="kpi-value">
                            {{ number_format($totalCustomers) }}
                        </h3>

                        <span class="kpi-description">
                            Registered customers
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-purple">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>

                            <circle cx="12"
                                    cy="7"
                                    r="4"></circle>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator purple"></span>

                    <span>
                        Customer database
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Total Menu Items --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Total Menu Items
                        </span>

                        <h3 class="kpi-value">
                            {{ number_format($totalMenuItems) }}
                        </h3>

                        <span class="kpi-description">
                            Available menu items
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-orange">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M3 2v7a4 4 0 0 0 4 4V2"></path>

                            <line x1="7"
                                  y1="13"
                                  x2="7"
                                  y2="22"></line>

                            <path d="M14 2v20"></path>

                            <path d="M14 2a5 5 0 0 1 5 5v3h-5"></path>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator orange"></span>

                    <span>
                        Current menu catalogue
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Today's Revenue --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Today's Revenue
                        </span>

                        <h3 class="kpi-value revenue-value">
                            Rs. {{ number_format($todayRevenue, 2) }}
                        </h3>

                        <span class="kpi-description">
                            Revenue generated today
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-teal">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <polyline points="3 17 9 11 13 15 21 7"></polyline>

                            <polyline points="14 7 21 7 21 14"></polyline>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator teal"></span>

                    <span>
                        Today's performance
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Today's Orders --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Today's Orders
                        </span>

                        <h3 class="kpi-value">
                            {{ number_format($todayOrders) }}
                        </h3>

                        <span class="kpi-description">
                            Orders received today
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-indigo">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M4 4h16v16H4z"></path>

                            <path d="M8 8h8"></path>

                            <path d="M8 12h8"></path>

                            <path d="M8 16h5"></path>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator indigo"></span>

                    <span>
                        Today's order activity
                    </span>

                </div>

            </div>

        </div>

    </div>


    {{-- Pending Orders --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Pending Orders
                        </span>

                        <h3 class="kpi-value">
                            {{ number_format($pendingOrders) }}
                        </h3>

                        <span class="kpi-description">
                            Awaiting confirmation
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-red">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <circle cx="12"
                                    cy="12"
                                    r="9"></circle>

                            <polyline points="12 7 12 12 15 14"></polyline>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    @if($pendingOrders > 0)

                        <span class="kpi-indicator red"></span>

                        <span class="text-danger">
                            Requires attention
                        </span>

                    @else

                        <span class="kpi-indicator green"></span>

                        <span>
                            All orders handled
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- Average Order Value --}}
    <div class="col-xxl-3 col-xl-3 col-md-6">

        <div class="card border-0 shadow-sm h-100 dashboard-kpi-card">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <span class="kpi-label">
                            Average Order Value
                        </span>

                        <h3 class="kpi-value revenue-value">
                            Rs. {{ number_format($averageOrderValue, 2) }}
                        </h3>

                        <span class="kpi-description">
                            Average value per order
                        </span>

                    </div>

                    <div class="kpi-icon kpi-icon-yellow">

                        <svg width="23"
                             height="23"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <line x1="12"
                                  y1="2"
                                  x2="12"
                                  y2="22"></line>

                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14.5a3.5 3.5 0 0 1 0 7H6"></path>

                        </svg>

                    </div>

                </div>

                <div class="kpi-footer">

                    <span class="kpi-indicator yellow"></span>

                    <span>
                        Average transaction value
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================
    Revenue Analytics + Order Status
========================================================== --}}

<div class="row g-3 mb-4">

    {{-- Revenue Analytics --}}
    <div class="col-xl-8">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <h5 class="mb-1 fw-semibold">
                            Revenue Analytics
                        </h5>

                        <p class="text-muted small mb-0">
                            Revenue and order performance over the last 7 days
                        </p>

                    </div>

                    <div class="dropdown">

                        <button
                            class="btn btn-sm btn-light border dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown">

                            Last 7 Days

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="#">
                                    Last 7 Days
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="#">
                                    This Month
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="#">
                                    This Year
                                </a>
                            </li>

                        </ul>

                    </div>

                </div>

            </div>

            <div class="card-body px-4 pb-4">

                <div style="height: 320px;">

                    <canvas id="revenueChart"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- Order Status --}}
    <div class="col-xl-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <h5 class="mb-1 fw-semibold">
                    Order Status
                </h5>

                <p class="text-muted small mb-0">
                    Current order distribution
                </p>

            </div>

            <div class="card-body px-4">

                {{-- Pending --}}
                <div class="order-status-item mb-4">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="small fw-medium">
                            Pending
                        </span>

                        <span class="small fw-semibold">
                            {{ $pendingOrders }}
                        </span>

                    </div>

                    <div class="progress" style="height: 7px;">

                        @php
                            $pendingPercent = $totalOrders > 0
                                ? ($pendingOrders / $totalOrders) * 100
                                : 0;
                        @endphp

                        <div class="progress-bar bg-warning"
                             style="width: {{ $pendingPercent }}%">
                        </div>

                    </div>

                </div>


                {{-- Confirmed --}}
                <div class="order-status-item mb-4">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="small fw-medium">
                            Confirmed
                        </span>

                        <span class="small fw-semibold">
                            {{ $confirmedOrders }}
                        </span>

                    </div>

                    <div class="progress" style="height: 7px;">

                        @php
                            $confirmedPercent = $totalOrders > 0
                                ? ($confirmedOrders / $totalOrders) * 100
                                : 0;
                        @endphp

                        <div class="progress-bar bg-info"
                             style="width: {{ $confirmedPercent }}%">
                        </div>

                    </div>

                </div>


                {{-- Preparing --}}
                <div class="order-status-item mb-4">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="small fw-medium">
                            Preparing
                        </span>

                        <span class="small fw-semibold">
                            {{ $preparingOrders }}
                        </span>

                    </div>

                    <div class="progress" style="height: 7px;">

                        @php
                            $preparingPercent = $totalOrders > 0
                                ? ($preparingOrders / $totalOrders) * 100
                                : 0;
                        @endphp

                        <div class="progress-bar bg-primary"
                             style="width: {{ $preparingPercent }}%">
                        </div>

                    </div>

                </div>


                {{-- Completed --}}
                <div class="order-status-item mb-4">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="small fw-medium">
                            Completed
                        </span>

                        <span class="small fw-semibold">
                            {{ $completedOrders }}
                        </span>

                    </div>

                    <div class="progress" style="height: 7px;">

                        @php
                            $completedPercent = $totalOrders > 0
                                ? ($completedOrders / $totalOrders) * 100
                                : 0;
                        @endphp

                        <div class="progress-bar bg-success"
                             style="width: {{ $completedPercent }}%">
                        </div>

                    </div>

                </div>


                {{-- Cancelled --}}
                <div class="order-status-item">

                    <div class="d-flex justify-content-between mb-2">

                        <span class="small fw-medium">
                            Cancelled
                        </span>

                        <span class="small fw-semibold">
                            {{ $cancelledOrders }}
                        </span>

                    </div>

                    <div class="progress" style="height: 7px;">

                        @php
                            $cancelledPercent = $totalOrders > 0
                                ? ($cancelledOrders / $totalOrders) * 100
                                : 0;
                        @endphp

                        <div class="progress-bar bg-danger"
                             style="width: {{ $cancelledPercent }}%">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
{{-- =========================================================
    Live Orders + Reservations
========================================================== --}}

<div class="row g-3 mb-4">

    {{-- Live Orders --}}
    <div class="col-xl-8">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <div class="d-flex align-items-center gap-2">

                            <span class="live-indicator"></span>

                            <h5 class="mb-0 fw-semibold">
                                Live Orders
                            </h5>

                        </div>

                        <p class="text-muted small mb-0 mt-1">
                            Orders currently requiring attention
                        </p>

                    </div>

                    <a href="{{ route('admin.orders') }}"
                       class="btn btn-sm btn-light">

                        View All

                    </a>

                </div>

            </div>


            <div class="card-body pt-0">

                @forelse($liveOrders as $order)

                    <div class="live-order-row">

                        <div class="d-flex align-items-center">

                            {{-- Order Number --}}
                            <div class="order-number">

                                #{{ $order->id }}

                            </div>


                            {{-- Order Info --}}
                            <div class="ms-3">

                                <h6 class="mb-1 fw-semibold">

                                    {{ $order->customer_name }}

                                </h6>

                                <small class="text-muted">

                                    {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}

                                    • Rs.
                                    {{ number_format($order->total, 2) }}

                                </small>

                            </div>

                        </div>


                        <div class="d-flex align-items-center gap-3">

                            @php

                                $statusConfig = match($order->status) {

                                    'pending' => [
                                        'class' => 'status-pending',
                                        'label' => 'Pending'
                                    ],

                                    'confirmed' => [
                                        'class' => 'status-confirmed',
                                        'label' => 'Confirmed'
                                    ],

                                    'preparing' => [
                                        'class' => 'status-preparing',
                                        'label' => 'Preparing'
                                    ],

                                    default => [
                                        'class' => 'status-default',
                                        'label' => ucfirst($order->status)
                                    ],

                                };

                            @endphp


                            <span class="dashboard-status {{ $statusConfig['class'] }}">

                                {{ $statusConfig['label'] }}

                            </span>


                            <small class="text-muted">

                                {{ $order->created_at->diffForHumans() }}

                            </small>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <div class="empty-state-icon mx-auto mb-3">

                            <svg width="28"
                                 height="28"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <path d="M20 6L9 17l-5-5"></path>

                            </svg>

                        </div>

                        <h6 class="mb-1">
                            All caught up!
                        </h6>

                        <p class="text-muted small mb-0">
                            No active orders require attention.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

        {{-- Today's Reservations --}}
    <div class="col-xl-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <h5 class="mb-1 fw-semibold">
                            Today's Reservations
                        </h5>

                        <p class="text-muted small mb-0">
                            {{ $totalReservationsToday }} reservations today
                        </p>

                    </div>

                    <div class="reservation-icon">

                        <svg width="22"
                             height="22"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <circle cx="12" cy="7" r="4"></circle>

                            <path d="M5.5 21a6.5 6.5 0 0 1 13 0"></path>

                        </svg>

                    </div>

                </div>

            </div>


            <div class="card-body pt-0">

                {{-- Reservation Summary --}}

                <div class="reservation-summary mb-3">

                    <div>
                        <span class="text-muted small">
                            Confirmed
                        </span>

                        <strong>
                            {{ $confirmedReservationsToday }}
                        </strong>
                    </div>


                    <div>
                        <span class="text-muted small">
                            Pending
                        </span>

                        <strong>
                            {{ $pendingReservationsToday }}
                        </strong>
                    </div>


                    <div>
                        <span class="text-muted small">
                            Cancelled
                        </span>

                        <strong>
                            {{ $cancelledReservationsToday }}
                        </strong>
                    </div>

                </div>


                @forelse($todayReservations as $reservation)

                    <div class="reservation-row">

                        <div>

                            <h6 class="mb-1 fw-semibold">

                                #{{ $reservation->id }}

                            </h6>

                            <small class="text-muted">

                                {{ $reservation->customer_name }}

                                •
                                {{ $reservation->number_of_guests ?? 0 }}
                                guests

                            </small>

                        </div>


                        <div class="text-end">

                            <span class="d-block fw-semibold small">

                                {{ Carbon\Carbon::parse($reservation->reservation_time)->format('h:i A') }}

                            </span>


                            <small class="text-muted">

                                Table
                                {{ $reservation->table_number ?? '—' }}

                            </small>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-4">

                        <p class="text-muted small mb-0">
                            No reservations scheduled for today.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>
{{-- =========================================================
    Popular Menu + Payment Analytics
========================================================== --}}

<div class="row g-3 mb-4">

    {{-- Popular Menu Items --}}
    <div class="col-xl-7">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1 fw-semibold">
                            Popular Menu Items
                        </h5>

                        <p class="text-muted small mb-0">
                            Best performing items by quantity sold
                        </p>

                    </div>

                    <span class="badge bg-light text-dark">
                        Top 5
                    </span>

                </div>

            </div>


            <div class="card-body pt-0">

                @forelse($popularMenuItems as $item)

                    @php

                        $maxQuantity = $popularMenuItems->max(
                            'total_quantity'
                        );

                        $itemPercentage = $maxQuantity > 0
                            ? ($item->total_quantity / $maxQuantity) * 100
                            : 0;

                    @endphp


                    <div class="menu-performance-row">

                        <div class="menu-rank">

                            {{ $loop->iteration }}

                        </div>


                        <div class="flex-grow-1 ms-3">

                            <div class="d-flex justify-content-between mb-2">

                                <span class="fw-semibold small">

                                    {{ $item->name }}

                                </span>

                                <span class="text-muted small">

                                    {{ number_format($item->total_quantity) }}
                                    sold

                                </span>

                            </div>


                            <div class="progress"
                                 style="height: 6px;">

                                <div class="progress-bar"
                                     style="width: {{ $itemPercentage }}%">
                                </div>

                            </div>

                        </div>


                        <div class="menu-revenue ms-4">

                            Rs.
                            {{ number_format($item->total_revenue, 0) }}

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <p class="text-muted small mb-0">
                            No menu sales data available.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- Payment Analytics --}}
    <div class="col-xl-5">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-transparent border-0 p-4">

                <h5 class="mb-1 fw-semibold">
                    Payment Analytics
                </h5>

                <p class="text-muted small mb-0">
                    Payment methods and transaction performance
                </p>

            </div>


            <div class="card-body pt-0">

                @forelse($paymentAnalytics as $payment)

                    @php

                        $paymentName = match($payment->payment_method) {

                            'cash_on_delivery'
                                => 'Cash on Delivery',

                            'bank_transfer'
                                => 'Bank Transfer',

                            'stripe'
                                => 'Stripe',

                            'paypal'
                                => 'PayPal',

                            'payhere'
                                => 'PayHere',

                            'cybersource'
                                => 'CyberSource',

                            default
                                => ucfirst(str_replace(
                                    '_',
                                    ' ',
                                    $payment->payment_method
                                )),

                        };

                        $totalPaymentAmount = $paymentAnalytics
                            ->sum('total_amount');

                        $paymentPercentage = $totalPaymentAmount > 0
                            ? ($payment->total_amount / $totalPaymentAmount) * 100
                            : 0;

                    @endphp


                    <div class="payment-row">

                        <div class="payment-method-icon">

                            <svg width="18"
                                 height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">

                                <rect x="2"
                                      y="5"
                                      width="20"
                                      height="14"
                                      rx="2"></rect>

                                <line x1="2"
                                      y1="10"
                                      x2="22"
                                      y2="10"></line>

                            </svg>

                        </div>


                        <div class="flex-grow-1 ms-3">

                            <div class="d-flex justify-content-between">

                                <span class="small fw-semibold">
                                    {{ $paymentName }}
                                </span>

                                <span class="small text-muted">

                                    {{ number_format($paymentPercentage, 1) }}%

                                </span>

                            </div>


                            <div class="progress mt-2"
                                 style="height: 5px;">

                                <div class="progress-bar"
                                     style="width: {{ $paymentPercentage }}%">
                                </div>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <p class="text-muted small mb-0">
                            No payment data available.
                        </p>

                    </div>

                @endforelse


                {{-- Payment Status --}}

                <div class="payment-status-summary mt-4 pt-3 border-top">

                    <div>

                        <span class="status-dot bg-success"></span>

                        <small>
                            Successful
                        </small>

                        <strong>
                            {{ $successfulPayments }}
                        </strong>

                    </div>


                    <div>

                        <span class="status-dot bg-warning"></span>

                        <small>
                            Pending
                        </small>

                        <strong>
                            {{ $pendingPayments }}
                        </strong>

                    </div>


                    <div>

                        <span class="status-dot bg-danger"></span>

                        <small>
                            Failed
                        </small>

                        <strong>
                            {{ $failedPayments }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================
    Action Required
========================================================== --}}

<div class="row mb-4">

    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-4">

                    <div class="alert-icon me-3">

                        <svg width="22"
                             height="22"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M10.3 3.2L2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.2a2 2 0 0 0-3.4 0z"></path>

                            <line x1="12" y1="9" x2="12" y2="13"></line>

                            <line x1="12" y1="17" x2="12.01" y2="17"></line>

                        </svg>

                    </div>

                    <div>

                        <h5 class="mb-1 fw-semibold">
                            Action Required
                        </h5>

                        <p class="text-muted small mb-0">
                            Items that may need your attention
                        </p>

                    </div>

                </div>


                <div class="row g-3">

                    {{-- Pending Orders --}}
                    @if($ordersNeedConfirmation > 0)

                        <div class="col-lg-4">

                            <div class="dashboard-alert warning">

                                <div>

                                    <strong>
                                        {{ $ordersNeedConfirmation }}
                                        orders
                                    </strong>

                                    <span>
                                        waiting for confirmation
                                    </span>

                                </div>

                                <a href="{{ route('admin.orders') }}">
                                    View
                                </a>

                            </div>

                        </div>

                    @endif


                    {{-- Payment Verification --}}
                    @if($paymentsNeedVerification > 0)

                        <div class="col-lg-4">

                            <div class="dashboard-alert warning">

                                <div>

                                    <strong>
                                        {{ $paymentsNeedVerification }}
                                        payments
                                    </strong>

                                    <span>
                                        waiting for verification
                                    </span>

                                </div>

                                <a href="{{ route('admin.orders') }}">
                                    Review
                                </a>

                            </div>

                        </div>

                    @endif


                    {{-- Reservations --}}
                    @if($reservationsNeedConfirmation > 0)

                        <div class="col-lg-4">

                            <div class="dashboard-alert info">

                                <div>

                                    <strong>
                                        {{ $reservationsNeedConfirmation }}
                                        reservations
                                    </strong>

                                    <span>
                                        waiting for confirmation
                                    </span>

                                </div>

                                <a href="{{ route('admin.orders') }}">
                                    Review
                                </a>

                            </div>

                        </div>

                    @endif


                    {{-- Nothing --}}
                    @if(
                        $ordersNeedConfirmation == 0 &&
                        $paymentsNeedVerification == 0 &&
                        $reservationsNeedConfirmation == 0
                    )

                        <div class="col-12">

                            <div class="dashboard-alert success">

                                <div>

                                    <strong>
                                        Everything looks good
                                    </strong>

                                    <span>
                                        No pending actions require attention.
                                    </span>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

{{-- =========================================================
    Recent Orders
========================================================== --}}
<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header d-flex align-items-center justify-content-between">

                <h4 class="card-title mb-0">
                    Recent Orders
                </h4>

                <span class="text-muted small">
                    Latest orders
                </span>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Order Type</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($recentOrders as $order)

                                <tr>

                                    <td>
                                        <strong>
                                            #{{ $order->id }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $order->customer_name }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                                    </td>

                                    <td>
                                        Rs. {{ number_format($order->total, 2) }}
                                    </td>

                                    <td>

                                        @php
                                            $statusClass = match($order->status) {
                                                'pending' => 'bg-warning',
                                                'confirmed' => 'bg-info',
                                                'processing', 'preparing' => 'bg-primary',
                                                'completed', 'delivered' => 'bg-success',
                                                'cancelled' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge {{ $statusClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="text-center text-muted py-4">

                                        No orders found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>



</div>

{{-- =============================================================
Live Date & Clock
============================================================= --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    function updateDateTime() {

        const now = new Date();

        const dateOptions = {
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        };

        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };

        const formattedDate =
            now.toLocaleDateString('en-US', dateOptions);

        const formattedTime =
            now.toLocaleTimeString('en-US', timeOptions);


        const dateElement =
            document.getElementById('live-date');

        const clockElement =
            document.getElementById('live-clock');


        if (dateElement) {
            dateElement.textContent = formattedDate;
        }

        if (clockElement) {
            clockElement.textContent = formattedTime;
        }

    }


    updateDateTime();

    setInterval(updateDateTime, 1000);

});

</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const revenueData = @json($revenueAnalytics);

    const labels = revenueData.map(item => {

        const date = new Date(item.date);

        return date.toLocaleDateString('en-US', {
            weekday: 'short'
        });

    });

    const revenues = revenueData.map(item =>
        parseFloat(item.revenue)
    );

    const orders = revenueData.map(item =>
        parseInt(item.orders)
    );


    const ctx = document
        .getElementById('revenueChart');


    if (!ctx) {
        return;
    }


    new Chart(ctx, {

        type: 'line',

        data: {

            labels: labels,

            datasets: [

                {
                    label: 'Revenue',

                    data: revenues,

                    borderWidth: 2,

                    tension: 0.4,

                    fill: true,

                    pointRadius: 4,

                    pointHoverRadius: 6
                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return 'Rs. ' +
                                Number(
                                    context.raw
                                ).toLocaleString(
                                    'en-LK',
                                    {
                                        minimumFractionDigits: 2
                                    }
                                );

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {

                            return 'Rs. ' +
                                Number(value)
                                .toLocaleString();

                        }

                    },

                    grid: {
                        drawBorder: false
                    }

                },

                x: {

                    grid: {
                        display: false
                    }

                }

            }

        }

    });

});

</script>

<style>

    .live-indicator {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #ef4444;
        display: inline-block;
        animation: dashboardPulse 1.8s infinite;
    }

    @keyframes dashboardPulse {

        0% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4);
        }

        70% {
            box-shadow: 0 0 0 7px rgba(239, 68, 68, 0);
        }

        100% {
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }

    }


    .live-order-row {
        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 14px 0;

        border-bottom: 1px solid #f0f1f3;
    }

    .live-order-row:last-child {
        border-bottom: 0;
    }


    .order-number {
        width: 44px;
        height: 44px;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 13px;
        font-weight: 700;

        background: rgba(99, 102, 241, 0.1);
    }


    .dashboard-status {
        padding: 5px 10px;
        border-radius: 20px;

        font-size: 11px;
        font-weight: 600;
    }


    .status-pending {
        background: rgba(245, 158, 11, 0.12);
        color: #d97706;
    }


    .status-confirmed {
        background: rgba(59, 130, 246, 0.12);
        color: #2563eb;
    }


    .status-preparing {
        background: rgba(249, 115, 22, 0.12);
        color: #ea580c;
    }


    .status-default {
        background: rgba(107, 114, 128, 0.12);
        color: #6b7280;
    }


    .reservation-icon {
        width: 42px;
        height: 42px;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: rgba(139, 92, 246, 0.1);
    }


    .reservation-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }


    .reservation-summary > div {
        background: #f8f9fa;
        border-radius: 10px;

        padding: 10px;

        text-align: center;
    }


    .reservation-summary span,
    .reservation-summary strong {
        display: block;
    }


    .reservation-summary strong {
        font-size: 18px;
        margin-top: 2px;
    }


    .reservation-row {
        display: flex;
        justify-content: space-between;
        align-items: center;

        padding: 13px 0;

        border-bottom: 1px solid #f0f1f3;
    }


    .reservation-row:last-child {
        border-bottom: 0;
    }


    .menu-performance-row {
        display: flex;
        align-items: center;

        padding: 15px 0;

        border-bottom: 1px solid #f0f1f3;
    }


    .menu-performance-row:last-child {
        border-bottom: 0;
    }


    .menu-rank {
        width: 32px;
        height: 32px;

        border-radius: 8px;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 12px;
        font-weight: 700;

        background: #f1f3f5;
    }


    .menu-revenue {
        min-width: 95px;

        text-align: right;

        font-size: 12px;
        font-weight: 600;
    }


    .payment-row {
        display: flex;
        align-items: center;

        padding: 13px 0;
    }


    .payment-method-icon {
        width: 38px;
        height: 38px;

        border-radius: 9px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #f8f9fa;
    }


    .payment-status-summary {
        display: flex;
        justify-content: space-between;
    }


    .payment-status-summary > div {
        display: flex;
        align-items: center;
        gap: 6px;
    }


    .payment-status-summary strong {
        margin-left: 2px;
    }


    .alert-icon {
        width: 42px;
        height: 42px;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: rgba(245, 158, 11, 0.12);
    }


    .dashboard-alert {
        display: flex;
        align-items: center;
        justify-content: space-between;

        padding: 14px 16px;

        border-radius: 10px;
    }


    .dashboard-alert > div strong,
    .dashboard-alert > div span {
        display: block;
    }


    .dashboard-alert strong {
        font-size: 13px;
    }


    .dashboard-alert span {
        font-size: 12px;
        margin-top: 2px;
    }


    .dashboard-alert a {
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }


    .dashboard-alert.warning {
        background: rgba(245, 158, 11, 0.08);
    }


    .dashboard-alert.info {
        background: rgba(59, 130, 246, 0.08);
    }


    .dashboard-alert.success {
        background: rgba(16, 185, 129, 0.08);
    }


    @media (max-width: 767px) {

        .live-order-row {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .payment-status-summary {
            flex-direction: column;
            gap: 10px;
        }

        .menu-revenue {
            min-width: 70px;
        }

    }

</style>

<style>

    .dashboard-kpi-card {
        transition: all 0.25s ease;
    }

    .dashboard-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .kpi-revenue {
        background: rgba(99, 102, 241, 0.12);
        color: #6366f1;
    }

    .kpi-orders {
        background: rgba(16, 185, 129, 0.12);
        color: #10b981;
    }

    .kpi-average {
        background: rgba(245, 158, 11, 0.12);
        color: #f59e0b;
    }

    .kpi-pending {
        background: rgba(239, 68, 68, 0.12);
        color: #ef4444;
    }

    .kpi-trend {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
    }

    .kpi-trend.positive {
        color: #10b981;
    }

    .kpi-trend.warning {
        color: #f59e0b;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        display: inline-block;
    }

</style>


<!-- <style>
    

    .dashboard-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 14px !important;
        transition: transform 0.25s ease,
                    box-shadow 0.25s ease;
    }

    .dashboard-kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: transparent;
        transition: background 0.25s ease;
    }

    .dashboard-kpi-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
    }

    .dashboard-kpi-card:hover::before {
        background: currentColor;
    }


    /* KPI Label */

    .kpi-label {
        display: block;
        color: #6c757d;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }


    /* KPI Value */

    .kpi-value {
        margin: 0 0 6px;
        font-size: 27px;
        line-height: 1.2;
        font-weight: 700;
        color: #1f2937;
        letter-spacing: -0.4px;
    }

    .revenue-value {
        font-size: 24px;
    }


    /* Description */

    .kpi-description {
        display: block;
        color: #98a2b3;
        font-size: 11px;
        line-height: 1.4;
    }


    /* KPI Icon */

    .kpi-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;

        border-radius: 12px;

        display: flex;
        align-items: center;
        justify-content: center;

        transition: transform 0.25s ease;
    }

    .dashboard-kpi-card:hover .kpi-icon {
        transform: scale(1.08);
    }


    /* Icon Backgrounds */

    .kpi-icon-blue {
        background: rgba(59, 130, 246, 0.11);
        color: #3b82f6;
    }

    .kpi-icon-green {
        background: rgba(16, 185, 129, 0.11);
        color: #10b981;
    }

    .kpi-icon-purple {
        background: rgba(139, 92, 246, 0.11);
        color: #8b5cf6;
    }

    .kpi-icon-orange {
        background: rgba(249, 115, 22, 0.11);
        color: #f97316;
    }

    .kpi-icon-teal {
        background: rgba(20, 184, 166, 0.11);
        color: #14b8a6;
    }

    .kpi-icon-indigo {
        background: rgba(99, 102, 241, 0.11);
        color: #6366f1;
    }

    .kpi-icon-red {
        background: rgba(239, 68, 68, 0.11);
        color: #ef4444;
    }

    .kpi-icon-yellow {
        background: rgba(245, 158, 11, 0.11);
        color: #f59e0b;
    }


    /* KPI Footer */

    .kpi-footer {
        display: flex;
        align-items: center;
        gap: 7px;

        margin-top: 18px;
        padding-top: 13px;

        border-top: 1px solid #f0f1f3;

        color: #8a94a6;
        font-size: 11px;
        font-weight: 500;
    }


    /* KPI Indicator */

    .kpi-indicator {
        width: 7px;
        height: 7px;

        border-radius: 50%;

        display: inline-block;
        flex-shrink: 0;
    }

    .kpi-indicator.blue {
        background: #3b82f6;
    }

    .kpi-indicator.green {
        background: #10b981;
    }

    .kpi-indicator.purple {
        background: #8b5cf6;
    }

    .kpi-indicator.orange {
        background: #f97316;
    }

    .kpi-indicator.teal {
        background: #14b8a6;
    }

    .kpi-indicator.indigo {
        background: #6366f1;
    }

    .kpi-indicator.red {
        background: #ef4444;
    }

    .kpi-indicator.yellow {
        background: #f59e0b;
    }


    /* =========================================================
    Responsive KPI Cards
    ========================================================= */

    @media (max-width: 575px) {

        .dashboard-kpi-card .card-body {
            padding: 18px !important;
        }

        .kpi-value {
            font-size: 24px;
        }

        .revenue-value {
            font-size: 21px;
        }

        .kpi-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
        }

    }
</style> -->
<style>
    /* =========================================================
    Compact Executive KPI Cards
    ========================================================= */

    .dashboard-kpi-card {
        position: relative;
        overflow: hidden;
        border-radius: 12px !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    /* Top Accent */
    .dashboard-kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: transparent;
        transition: background 0.2s ease;
    }

    .dashboard-kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.07) !important;
    }

    .dashboard-kpi-card:hover::before {
        background: currentColor;
    }


    /* =========================================================
    Card Body
    ========================================================= */

    .dashboard-kpi-card .card-body {
        padding: 18px !important;
    }


    /* =========================================================
    KPI Label
    ========================================================= */

    .kpi-label {
        display: block;
        color: #6c757d;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }


    /* =========================================================
    KPI Value
    ========================================================= */

    .kpi-value {
        margin: 0 0 4px;
        font-size: 23px;
        line-height: 1.2;
        font-weight: 700;
        color: #1f2937;
        letter-spacing: -0.3px;
    }

    .revenue-value {
        font-size: 21px;
    }


    /* =========================================================
    Description
    ========================================================= */

    .kpi-description {
        display: block;
        color: #98a2b3;
        font-size: 10px;
        line-height: 1.3;
    }


    /* =========================================================
    KPI Icon
    ========================================================= */

    .kpi-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;

        border-radius: 10px;

        display: flex;
        align-items: center;
        justify-content: center;

        transition: transform 0.2s ease;
    }

    .dashboard-kpi-card:hover .kpi-icon {
        transform: scale(1.06);
    }


    /* =========================================================
    Icon Colors
    ========================================================= */

    .kpi-icon-blue {
        background: rgba(59, 130, 246, 0.10);
        color: #3b82f6;
    }

    .kpi-icon-green {
        background: rgba(16, 185, 129, 0.10);
        color: #10b981;
    }

    .kpi-icon-purple {
        background: rgba(139, 92, 246, 0.10);
        color: #8b5cf6;
    }

    .kpi-icon-orange {
        background: rgba(249, 115, 22, 0.10);
        color: #f97316;
    }

    .kpi-icon-teal {
        background: rgba(20, 184, 166, 0.10);
        color: #14b8a6;
    }

    .kpi-icon-indigo {
        background: rgba(99, 102, 241, 0.10);
        color: #6366f1;
    }

    .kpi-icon-red {
        background: rgba(239, 68, 68, 0.10);
        color: #ef4444;
    }

    .kpi-icon-yellow {
        background: rgba(245, 158, 11, 0.10);
        color: #f59e0b;
    }


    /* =========================================================
    KPI Footer
    ========================================================= */

    .kpi-footer {
        display: flex;
        align-items: center;
        gap: 6px;

        margin-top: 12px;
        padding-top: 9px;

        border-top: 1px solid #f0f1f3;

        color: #8a94a6;
        font-size: 10px;
        font-weight: 500;
    }


    /* =========================================================
    KPI Indicator
    ========================================================= */

    .kpi-indicator {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .kpi-indicator.blue {
        background: #3b82f6;
    }

    .kpi-indicator.green {
        background: #10b981;
    }

    .kpi-indicator.purple {
        background: #8b5cf6;
    }

    .kpi-indicator.orange {
        background: #f97316;
    }

    .kpi-indicator.teal {
        background: #14b8a6;
    }

    .kpi-indicator.indigo {
        background: #6366f1;
    }

    .kpi-indicator.red {
        background: #ef4444;
    }

    .kpi-indicator.yellow {
        background: #f59e0b;
    }


    /* =========================================================
    Responsive
    ========================================================= */

    @media (max-width: 575px) {

        .dashboard-kpi-card .card-body {
            padding: 15px !important;
        }

        .kpi-value {
            font-size: 21px;
        }

        .revenue-value {
            font-size: 19px;
        }

        .kpi-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        .kpi-footer {
            margin-top: 10px;
            padding-top: 8px;
        }
    }
</style>

@endsection
