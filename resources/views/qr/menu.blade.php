@extends('qr.layout')

@section('title', 'Order Food')

@section('header')

<div class="d-flex justify-content-between align-items-center w-100">

    <div>
        <small class="text-white-50 text-uppercase">
            Welcome
        </small>

        <h5 class="text-white fw-bold mb-0">
            Order Your Food
        </h5>
    </div>

    <div class="badge bg-light text-dark px-3 py-2 rounded-pill">
        🍽️ Table {{ $session->table->table_number ?? '-' }}
    </div>

</div>

@endsection


@section('content')

<div class="container-fluid bg-light min-vh-100 pb-5">

    <div class="container py-4">

        {{-- ================================================= --}}
        {{-- TABLE INFO --}}
        {{-- ================================================= --}}

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <div class="d-flex align-items-center">

                    <div class="table-icon me-3">
                        🍽️
                    </div>

                    <div class="flex-grow-1">

                        <small class="text-muted text-uppercase fw-semibold">
                            Dining at
                        </small>

                        <h4 class="fw-bold mb-0">
                            Table {{ $session->table->table_number ?? '-' }}
                        </h4>

                    </div>

                    <span class="badge bg-success rounded-pill px-3 py-2">
                        ● Active
                    </span>

                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- SUCCESS MESSAGE --}}
        {{-- ================================================= --}}

        @if(session('success'))

            <div class="alert alert-success border-0 shadow-sm rounded-4
                        d-flex align-items-center mb-4">

                <div class="message-icon success-icon me-3">
                    ✓
                </div>

                <div>

                    <strong>Order Successful</strong>

                    <div class="small">
                        {{ session('success') }}
                    </div>

                </div>

            </div>

        @endif


        {{-- ================================================= --}}
        {{-- ERROR MESSAGE --}}
        {{-- ================================================= --}}

        @if(session('error'))

            <div class="alert alert-danger border-0 shadow-sm rounded-4
                        d-flex align-items-center mb-4">

                <div class="message-icon error-icon me-3">
                    !
                </div>

                <div>

                    <strong>Something went wrong</strong>

                    <div class="small">
                        {{ session('error') }}
                    </div>

                </div>

            </div>

        @endif


        {{-- ================================================= --}}
        {{-- FOOD ITEMS --}}
        {{-- ================================================= --}}

        @forelse($categories as $categoryName => $products)

            <div class="mb-5">


                {{-- CATEGORY HEADER --}}

                <div class="category-header d-flex align-items-center mb-3">

                    <div class="category-line"></div>

                    <div class="ms-3">

                        <h4 class="fw-bold mb-0">
                            {{ $categoryName }}
                        </h4>

                        <small class="text-muted">

                            {{ $products->count() }}

                            {{ $products->count() == 1 ? 'item' : 'items' }}

                        </small>

                    </div>

                    <div class="flex-grow-1 border-top ms-3"></div>

                </div>


                {{-- ================================================= --}}
                {{-- PRODUCT CARDS --}}
                {{-- ================================================= --}}

                <div class="row g-4">

                    @foreach($products as $product)

                        <div class="col-12 col-sm-6 col-lg-4">

                            <div class="card product-card h-100 border-0 shadow-sm rounded-4">

                                <div class="card-body p-4 d-flex flex-column">

                                    {{-- PRODUCT ICON --}}

                                    <div class="d-flex justify-content-between align-items-start mb-3">

                                        <div class="product-icon">

                                            🍴

                                        </div>

                                        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">

                                            Available

                                        </span>

                                    </div>


                                    {{-- PRODUCT NAME --}}

                                    <h5 class="fw-bold text-dark mb-2">

                                        {{ $product->name }}

                                    </h5>


                                    {{-- DESCRIPTION --}}

                                    @if($product->description)

                                        <p class="text-muted small mb-4 product-description">

                                            {{ $product->description }}

                                        </p>

                                    @else

                                        <p class="text-muted small mb-4 product-description">

                                            Delicious food prepared fresh for you.

                                        </p>

                                    @endif


                                    {{-- PRICE + ADD BUTTON --}}

                                    <div class="d-flex justify-content-between align-items-center mt-auto">

                                        <div>

                                            <small class="text-muted d-block">
                                                Price
                                            </small>

                                            <span class="product-price">

                                                LKR {{ number_format($product->price, 2) }}

                                            </span>

                                        </div>


                                        {{-- ADD TO CART --}}

                                        <form
                                            method="POST"
                                            action="{{ route('qr.cart.add') }}"
                                        >

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="{{ $product->id }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="qty"
                                                value="1"
                                            >

                                            <button
                                                type="submit"
                                                class="add-button"
                                                title="Add to cart"
                                            >

                                                <span>
                                                    +
                                                </span>

                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @empty

            {{-- NO FOOD --}}

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body text-center py-5">

                    <div class="empty-icon">
                        🍽️
                    </div>

                    <h4 class="fw-bold mt-3">
                        No Food Available
                    </h4>

                    <p class="text-muted mb-0">
                        Please check again later.
                    </p>

                </div>

            </div>

        @endforelse


        {{-- ================================================= --}}
        {{-- CART --}}
        {{-- ================================================= --}}

        @if(!empty($cart))

            @php

                $cartTotal = 0;
                $cartCount = 0;

            @endphp


            <div class="card border-0 shadow-sm rounded-4 mt-5 overflow-hidden">


                {{-- CART HEADER --}}

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex align-items-center">

                        <div class="cart-icon me-3">
                            🛒
                        </div>

                        <div>

                            <h4 class="fw-bold mb-0">
                                Your Cart
                            </h4>

                            <small class="text-muted">
                                Review your items before ordering
                            </small>

                        </div>

                    </div>

                </div>


                {{-- CART ITEMS --}}

                <div class="card-body p-0">

                    @foreach($cart as $item)

                        @php

                            $itemTotal =
                                $item['price'] * $item['qty'];

                            $cartTotal += $itemTotal;

                            $cartCount += $item['qty'];

                        @endphp


                        <div class="cart-item p-4 border-top">

                            <div class="row align-items-center">


                                {{-- ITEM --}}

                                <div class="col-12 col-md-5 mb-3 mb-md-0">

                                    <div class="d-flex align-items-center">

                                        <div class="cart-item-icon me-3">
                                            🍴
                                        </div>

                                        <div>

                                            <h6 class="fw-bold mb-1">

                                                {{ $item['name'] }}

                                            </h6>

                                            <small class="text-muted">

                                                LKR
                                                {{ number_format($item['price'], 2) }}
                                                each

                                            </small>

                                        </div>

                                    </div>

                                </div>


                                {{-- QUANTITY --}}

                                <div class="col-6 col-md-4">

                                    <div class="quantity-control">


                                        {{-- MINUS --}}

                                        <form
                                            method="POST"
                                            action="{{ route('qr.cart.update') }}"
                                        >

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="{{ $item['product_id'] }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="qty"
                                                value="{{ max(0, $item['qty'] - 1) }}"
                                            >

                                            <button
                                                type="submit"
                                                class="quantity-btn"
                                            >
                                                −
                                            </button>

                                        </form>


                                        <span class="quantity-number">

                                            {{ $item['qty'] }}

                                        </span>


                                        {{-- PLUS --}}

                                        <form
                                            method="POST"
                                            action="{{ route('qr.cart.update') }}"
                                        >

                                            @csrf

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="{{ $item['product_id'] }}"
                                            >

                                            <input
                                                type="hidden"
                                                name="qty"
                                                value="{{ $item['qty'] + 1 }}"
                                            >

                                            <button
                                                type="submit"
                                                class="quantity-btn"
                                            >
                                                +
                                            </button>

                                        </form>

                                    </div>

                                </div>


                                {{-- TOTAL --}}

                                <div class="col-6 col-md-3 text-end">

                                    <div class="fw-bold text-dark">

                                        LKR
                                        {{ number_format($itemTotal, 2) }}

                                    </div>


                                    {{-- REMOVE --}}

                                    <form
                                        method="POST"
                                        action="{{ route('qr.cart.remove') }}"
                                        class="mt-1"
                                    >

                                        @csrf

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="{{ $item['product_id'] }}"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-link btn-sm text-danger p-0"
                                        >

                                            Remove

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- CART FOOTER --}}

                <div class="cart-footer p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <small class="text-muted">

                                {{ $cartCount }}

                                {{ $cartCount == 1 ? 'item' : 'items' }}

                            </small>

                            <h5 class="fw-bold mb-0">
                                Cart Total
                            </h5>

                        </div>

                        <h3 class="fw-bold text-danger mb-0">

                            LKR {{ number_format($cartTotal, 2) }}

                        </h3>

                    </div>


                    {{-- PLACE ORDER --}}

                    <form
                        method="POST"
                        action="{{ route('qr.order.place') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-success btn-lg w-100
                                   rounded-3 fw-bold shadow-sm place-order-btn"
                        >

                            ✓ &nbsp; Place Order

                        </button>

                    </form>

                </div>

            </div>

        @endif


        {{-- ================================================= --}}
        {{-- PREVIOUS ORDERS --}}
        {{-- ================================================= --}}

        @if($orders->count() > 0)

            <div class="mt-5">

                <div class="mb-3">

                    <h4 class="fw-bold mb-1">
                        📋 Your Orders
                    </h4>

                    <small class="text-muted">
                        Orders placed during this visit
                    </small>

                </div>


                <div class="row g-3">

                    @foreach($orders as $order)

                        <div class="col-12">

                            <div class="card order-card border-0 shadow-sm rounded-4">

                                <div class="card-body p-4">

                                    <div class="row align-items-center">


                                        {{-- ORDER INFO --}}

                                        <div class="col-12 col-md-6 mb-3 mb-md-0">

                                            <div class="d-flex align-items-center">

                                                <div class="order-icon me-3">
                                                    ✓
                                                </div>

                                                <div>

                                                    <h6 class="fw-bold mb-1">

                                                        {{ $order->order_number }}

                                                    </h6>

                                                    <small class="text-muted">

                                                        {{ $order->created_at->format('d M Y • h:i A') }}

                                                    </small>

                                                </div>

                                            </div>

                                        </div>


                                        {{-- ORDER TOTAL --}}

                                        <div class="col-6 col-md-3">

                                            <small class="text-muted d-block">
                                                Total
                                            </small>

                                            <strong>

                                                LKR
                                                {{ number_format($order->subtotal, 2) }}

                                            </strong>

                                        </div>


                                        {{-- STATUS --}}

                                        <div class="col-6 col-md-3 text-end">

                                            <span class="badge bg-success rounded-pill px-3 py-2">

                                                {{ ucfirst($order->status) }}

                                            </span>

                                        </div>

                                    </div>


                                    {{-- ORDER ITEMS --}}

                                    @if($order->items && $order->items->count() > 0)

                                        <div class="border-top mt-3 pt-3">

                                            @foreach($order->items as $item)

                                                <div class="d-flex justify-content-between py-2">

                                                    <span class="text-muted small">

                                                        {{ $item->product->name ?? 'Item' }}

                                                        <span class="text-dark fw-semibold">
                                                            × {{ $item->quantity }}
                                                        </span>

                                                    </span>

                                                    <span class="small fw-semibold">

                                                        LKR
                                                        {{ number_format($item->total_price, 2) }}

                                                    </span>

                                                </div>

                                            @endforeach

                                        </div>

                                    @endif

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    </div>

</div>


{{-- ================================================= --}}
{{-- BOTTOM NAVIGATION --}}
{{-- ================================================= --}}

<div class="fixed-bottom bg-white border-top shadow-lg">

    <div class="container py-2">

        <div class="row g-2">

            <div class="col-6">

                <a
                    href="{{ route('qr.menu') }}"
                    class="btn btn-danger w-100 py-3 rounded-3 fw-bold"
                >

                    🍴 &nbsp; Menu

                </a>

            </div>

            <div class="col-6">

                <a
                    href="{{ route('qr.bill') }}"
                    class="btn btn-dark w-100 py-3 rounded-3 fw-bold"
                >

                    🧾 &nbsp; Bill

                </a>

            </div>

        </div>

    </div>

</div>


{{-- ================================================= --}}
{{-- CUSTOM CSS --}}
{{-- ================================================= --}}

<style>

    /* TABLE ICON */

    .table-icon {
        width: 60px;
        height: 60px;
        border-radius: 18px;
        background: #fff0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }


    /* CATEGORY */

    .category-line {
        width: 6px;
        height: 32px;
        background: #dc3545;
        border-radius: 5px;
    }


    /* PRODUCT CARD */

    .product-card {
        transition: all 0.25s ease;
        min-height: 245px;
    }


    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.10) !important;
    }


    /* PRODUCT ICON */

    .product-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #fff4f4;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }


    /* DESCRIPTION */

    .product-description {
        min-height: 40px;
        line-height: 1.5;
    }


    /* PRICE */

    .product-price {
        font-size: 20px;
        font-weight: 800;
        color: #dc3545;
    }


    /* ADD BUTTON */

    .add-button {
        width: 50px;
        height: 50px;
        border: none;
        border-radius: 50%;
        background: #dc3545;
        color: white;
        font-size: 28px;
        font-weight: 300;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 5px 12px rgba(220,53,69,0.25);
        transition: all 0.2s ease;
    }


    .add-button:hover {
        background: #bb2d3b;
        transform: scale(1.08);
    }


    .add-button:active {
        transform: scale(0.95);
    }


    /* CART */

    .cart-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        background: #fff0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }


    .cart-item-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }


    .cart-footer {
        background: #f8f9fa;
    }


    /* QUANTITY */

    .quantity-control {
        display: inline-flex;
        align-items: center;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        overflow: hidden;
        background: white;
    }


    .quantity-btn {
        width: 38px;
        height: 38px;
        border: none;
        background: white;
        font-size: 20px;
        color: #495057;
        cursor: pointer;
    }


    .quantity-btn:hover {
        background: #f1f3f5;
    }


    .quantity-number {
        min-width: 40px;
        text-align: center;
        font-weight: 700;
        border-left: 1px solid #dee2e6;
        border-right: 1px solid #dee2e6;
        padding: 8px 5px;
    }


    /* ORDER */

    .order-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #e8f7ee;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: bold;
    }


    .order-card {
        transition: all 0.2s ease;
    }


    .order-card:hover {
        transform: translateY(-2px);
    }


    /* EMPTY */

    .empty-icon {
        font-size: 65px;
    }


    /* ALERT ICON */

    .message-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 20px;
    }


    .success-icon {
        background: #d1e7dd;
        color: #198754;
    }


    .error-icon {
        background: #f8d7da;
        color: #dc3545;
    }


    /* PLACE ORDER */

    .place-order-btn {
        transition: all 0.2s ease;
    }


    .place-order-btn:hover {
        transform: translateY(-2px);
    }


    /* MOBILE */

    @media (max-width: 576px) {

        .container {
            padding-left: 14px;
            padding-right: 14px;
        }


        .product-card {
            min-height: 225px;
        }


        .product-card:hover {
            transform: none;
        }


        .product-price {
            font-size: 18px;
        }


        .add-button {
            width: 46px;
            height: 46px;
        }


        .cart-item {
            padding: 16px !important;
        }

    }

</style>

@endsection