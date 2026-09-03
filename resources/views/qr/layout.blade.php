<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dine-in Order')</title>

    {{-- Bootstrap 5 --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f8f9fa;
            padding-bottom: 90px;
            color: #212529;
        }

        /* TOP BAR */
        .topbar {
            background: linear-gradient(135deg, #7a1f1f, #a83232);
            color: white;
            padding: 14px 18px;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 3px 12px rgba(0,0,0,0.15);
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .table-tag {
            background: rgba(255,255,255,0.18);
            padding: 7px 13px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* MAIN CONTAINER */
        .main-container {
            max-width: 1100px;
            margin: auto;
            padding: 25px 15px;
        }

        /* ALERT */
        .custom-alert {
            border-radius: 12px;
            border: none;
            padding: 14px 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        /* SECTION */
        .section-title {
            font-size: 22px;
            font-weight: 800;
            color: #292929;
        }

        .section-subtitle {
            color: #888;
            font-size: 13px;
        }

        /* PRODUCT CARD */
        .product-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: white;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            transition: all 0.25s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        .product-image {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #eee;
        }

        .no-image {
            width: 100%;
            height: 190px;
            background: linear-gradient(135deg, #f1f1f1, #dedede);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 55px;
        }

        .product-name {
            font-size: 17px;
            font-weight: 700;
            color: #252525;
            margin-bottom: 5px;
        }

        .product-description {
            font-size: 13px;
            color: #777;
            min-height: 40px;
        }

        .product-price {
            font-size: 18px;
            font-weight: 800;
            color: #7a1f1f;
        }

        .add-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            background: #7a1f1f;
            color: white;
            font-size: 25px;
            line-height: 1;
            transition: 0.2s;
        }

        .add-btn:hover {
            background: #a83232;
            transform: scale(1.08);
        }

        /* CART */
        .cart-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            overflow: hidden;
        }

        .cart-item {
            padding: 16px;
            border-bottom: 1px solid #eee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #fff1f1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }

        .quantity-control button {
            width: 32px;
            height: 32px;
            border: none;
            background: white;
            font-size: 18px;
        }

        .quantity-control button:hover {
            background: #f5f5f5;
        }

        .quantity-number {
            width: 35px;
            text-align: center;
            font-weight: 700;
        }

        .cart-total {
            background: #f8f9fa;
            padding: 18px;
            border-top: 1px solid #eee;
        }

        /* ORDER CARD */
        .order-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .status-pill {
            border-radius: 50px;
            padding: 5px 10px;
            font-size: 11px;
            font-weight: 700;
        }

        /* BOTTOM NAV */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(10px);
            border-top: 1px solid #ddd;
            padding: 12px;
            z-index: 1030;
            box-shadow: 0 -3px 15px rgba(0,0,0,0.08);
        }

        .bottom-btn {
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
        }

        /* MOBILE */
        @media (max-width: 576px) {

            .main-container {
                padding: 18px 12px;
            }

            .product-image,
            .no-image {
                height: 170px;
            }

            .section-title {
                font-size: 19px;
            }

            .topbar-title {
                font-size: 16px;
            }

            .table-tag {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

{{-- ================================================= --}}
{{-- TOP BAR --}}
{{-- ================================================= --}}

<div class="topbar">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <div class="small text-white-50">
                    Welcome
                </div>

                <h1 class="topbar-title">
                    @yield('header', 'Food Palace')
                </h1>
            </div>

            @if(isset($session))

                <div class="table-tag">
                    🍽️ Table {{ $session->table->table_number ?? '-' }}
                </div>

            @endif

        </div>

    </div>

</div>


{{-- ================================================= --}}
{{-- MAIN CONTENT --}}
{{-- ================================================= --}}

<div class="main-container">

    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success custom-alert">

            <strong>✓ Success</strong>

            <div>
                {{ session('success') }}
            </div>

        </div>

    @endif


    {{-- ERROR --}}
    @if(session('error'))

        <div class="alert alert-danger custom-alert">

            <strong>⚠ Something went wrong</strong>

            <div>
                {{ session('error') }}
            </div>

        </div>

    @endif


    @yield('content')

</div>


{{-- ================================================= --}}
{{-- BOTTOM NAVIGATION --}}
{{-- ================================================= --}}

<div class="bottom-nav">

    <div class="container">

        <div class="row g-2">

            <div class="col-6">

                <a
                    href="{{ route('qr.menu') }}"
                    class="btn btn-danger w-100 bottom-btn"
                >
                    🍴 Menu
                </a>

            </div>

            <div class="col-6">

                <a
                    href="{{ route('qr.bill') }}"
                    class="btn btn-dark w-100 bottom-btn"
                >
                    🧾 Bill
                </a>

            </div>

        </div>

    </div>

</div>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>