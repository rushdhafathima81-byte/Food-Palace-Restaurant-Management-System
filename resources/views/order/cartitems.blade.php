@extends('main.layouts.app')
@section('content')

    <!-- Main -->
    <section class="max-w-7xl mx-auto py-12 px-8">

        <section 
            class="max-w-7xl mx-auto px-6 py-16"

            x-data="{

                images: [
                    @if($product->image)
                        '{{ asset('dumy/'.$product->image) }}'
                    @else
                        '{{ asset('images/no-image.png') }}'
                    @endif
                ],

                currentImage: '',
                currentIndex:0,
                loginModal:false,
                activeForm:'login',
                quantity:1,

                init(){
                    this.currentImage = this.images[0];
                },

                setImage(img,index){
                    this.currentImage = img;
                    this.currentIndex=index;
                },

                next(){
                    if(this.currentIndex < this.images.length-1){
                        this.currentIndex++;
                        this.currentImage=this.images[this.currentIndex];
                    }
                },

                prev(){
                    if(this.currentIndex > 0){
                        this.currentIndex--;
                        this.currentImage=this.images[this.currentIndex];
                    }
                },

                increase(){
                    this.quantity++;
                },

                decrease(){
                    if(this.quantity>1){
                        this.quantity--;
                    }
                }
            }"
            >


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <div class="lg:col-span-2">
                    <h1 class="text-4xl font-bold mb-10">
                        Shopping Cart
                    </h1>

                <!--Dynamic cart items container -->
                    <div id="cart-items-container">
                        @include('order.cart-items', ['cart' => session()->get('cart', [])])
                    </div>
                </div>

                <!-- Right Side (Order Summary) -->
                <div class="mt-8 lg:mt-0">
                    <div class="bg-white rounded-xl shadow p-6 lg:sticky lg:top-8 h-auto lg:h-[500px]">
                        <h2 class="text-2xl font-bold mb-6">
                            Order Summary
                        </h2>

                        <div id="order-summary-container" class="space-y-4">
                            @include('order.ordersummary', [
                                'cart'          => $cart,
                                'subtotal'      => $subtotal,
                                'deliveryFee'   => $deliveryFee,
                                'serviceCharge' => $serviceCharge,
                                'tax'           => 0,
                                'total'         => $total,
                            ])
                         </div>

                        <button 
                            onclick="document.getElementById('orderTypePopup').classList.remove('hidden')"
                            class="mt-8 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-4 rounded-xl">
                            Select Order Type
                        </button>

                        <div id="orderTypePopup" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">

                            <div class="bg-white rounded-xl shadow-lg p-6 w-96">

                                <div class="flex justify-between items-center mb-6">
                                    <h2 class="text-xl font-bold">
                                        Select Order Type
                                    </h2>

                                    <button 
                                        onclick="document.getElementById('orderTypePopup').classList.add('hidden')"
                                        class="text-gray-500 hover:text-gray-700 text-xl">
                                        ✕
                                    </button>
                                </div>

                              
                        <div class="flex flex-col gap-3">

                            <!-- Dine In -->
                            <button
                                onclick="goCheckout('dine_in')"
                                class="flex items-center gap-4 w-full px-6 py-3 rounded-full
                                    font-semibold text-white group transition duration-300
                                    bg-gradient-to-r from-orange-400 to-pink-500
                                    hover:from-pink-500 hover:to-orange-400
                                    shadow-md hover:shadow-pink-300">

                                <!-- Icon -->
                                <div class="bg-white bg-opacity-25 p-2 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 text-white"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845
                                                8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056
                                                4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15
                                                10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0v1.5a2.25 2.25 0
                                                01-2.25 2.25h-7.5A2.25 2.25 0 016 12V10.5m12
                                                3v3.75A2.25 2.25 0 0115.75 19.5h-7.5A2.25 2.25 0
                                                016 17.25V13.5"/>
                                    </svg>
                                </div>

                                <span class="text-base tracking-wide">Dine In</span>

                                <!-- Arrow -->
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 ml-auto opacity-0 group-hover:opacity-100
                                            group-hover:translate-x-1 transition duration-300"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>

                            </button>

                            <!-- Take Away -->
                            <button
                                onclick="goCheckout('take_away')"
                                class="flex items-center gap-4 w-full px-6 py-3 rounded-full
                                    font-semibold text-white group transition duration-300
                                    bg-gradient-to-r from-yellow-400 to-orange-500
                                    hover:from-orange-500 hover:to-yellow-400
                                    shadow-md hover:shadow-orange-300">

                                <div class="bg-white bg-opacity-25 p-2 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 text-white"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993
                                                l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125
                                                1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0
                                                015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                                    </svg>
                                </div>

                                <span class="text-base tracking-wide">Take Away</span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 ml-auto opacity-0 group-hover:opacity-100
                                            group-hover:translate-x-1 transition duration-300"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>

                            </button>

                            <!-- Home Delivery -->
                            <button
                                onclick="goCheckout('home_delivery')"
                                class="flex items-center gap-4 w-full px-6 py-3 rounded-full
                                    font-semibold text-white group transition duration-300
                                    bg-gradient-to-r from-green-400 to-teal-500
                                    hover:from-teal-500 hover:to-green-400
                                    shadow-md hover:shadow-teal-300">

                                <div class="bg-white bg-opacity-25 p-2 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 text-white"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0
                                                00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0
                                                01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0
                                                01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621
                                                0 1.129-.504 1.09-1.124a17.902 17.902 0
                                                00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25
                                                M8.25 18.75V8.25m0 10.5H14.25m0-10.5v10.5m0-10.5
                                                H8.25M3.375 14.25h.375m16.5-6H14.25"/>
                                    </svg>
                                </div>

                                <span class="text-base tracking-wide">Home Delivery</span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 ml-auto opacity-0 group-hover:opacity-100
                                            group-hover:translate-x-1 transition duration-300"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>

                            </button>

                            <!-- Table Reservation -->
                            <button
                                onclick="goCheckout('table_reservation')"
                                class="flex items-center gap-4 w-full px-6 py-3 rounded-full
                                    font-semibold text-white group transition duration-300
                                    bg-gradient-to-r from-purple-500 to-indigo-500
                                    hover:from-indigo-500 hover:to-purple-500
                                    shadow-md hover:shadow-indigo-300">

                                <div class="bg-white bg-opacity-25 p-2 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-5 h-5 text-white"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25
                                                2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121
                                                7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5
                                                A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25
                                                0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5
                                                m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12
                                                V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008
                                                v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008z
                                                M7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008
                                                H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008z
                                                m0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008
                                                h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008z
                                                m0 2.25h.008v.008H16.5V15z"/>
                                    </svg>
                                </div>

                                <span class="text-base tracking-wide">Table Reservation</span>

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-5 h-5 ml-auto opacity-0 group-hover:opacity-100
                                            group-hover:translate-x-1 transition duration-300"
                                    fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">

                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                    </div>

                                </section>

    <!-- You May Also Like -->
       
<h2 class="text-3xl font-bold mb-8">
    You May Also Like
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach($menuItems as $item)

        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">

            <!-- Content -->
            <div class="flex-1">

                <a href="{{ route('productdetails', $item->id) }}"
                    class="!no-underline text-black">

                    <h3 class="text-lg font-bold text-gray-900 hover:text-orange-500 transition">
                        {{ $item->name }}
                    </h3>

                </a>

                <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                    {{ $item->description }}
                </p>

                <div class="mt-3 flex items-center gap-3">

                    <span class="text-orange-500 font-bold text-xl">
                        Rs. {{ number_format($item->price,2) }}
                    </span>

                    @if($item->category)
                        <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
                            {{ $item->category->name }}
                        </span>
                    @endif

                </div>

            </div>

            <!-- Image -->
            <div class="relative w-32 h-32 shrink-0 rounded-xl overflow-hidden">

                <a href="{{ route('productdetails', $item->id) }}">

                    <img
                        src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                        alt="{{ $item->name }}"
                        class="w-full h-full object-cover hover:scale-110 transition duration-500">

                </a>

                <!-- Add Button -->
                <button
                    type="button"
                    class="also-like-add-btn absolute bottom-2 right-2
                           bg-gray-900 hover:bg-orange-500
                           text-white w-10 h-10 rounded-full
                           flex items-center justify-center
                           text-xl font-bold transition"
                    data-id="{{ $item->id }}">

                    +

                </button>

            </div>

        </div>

    @endforeach

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const cartContainer = document.getElementById('cart-items-container');
    const orderSummary = document.getElementById('order-summary-container');

    // Add to Cart (You May Also Like)
    document.addEventListener('click', function (e) {

        const btn = e.target.closest('.also-like-add-btn');
        if (!btn) return;

        const productId = btn.dataset.id;

        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {

            if (data.success) {

                cartContainer.innerHTML = data.cart_html;

                orderSummary.innerHTML = data.order_summary_html;

            }

        });

    });

    // Remove Item
    cartContainer.addEventListener('click', function (e) {

        const btn = e.target.closest('.remove-cart-btn');

        if (!btn) return;

        const productId = btn.dataset.id;

        fetch(`/cart/remove/${productId}`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {

            if (data.success) {

                cartContainer.innerHTML = data.cart_html;

                orderSummary.innerHTML = data.order_summary_html;

            }

        });

    });

});

// Checkout
function goCheckout(type) {

    window.location.href = "/checkout?type=" + type;

}

// Quantity Update
function updateQty(id, qty) {

    fetch(`/cart/update/${id}`, {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content

        },

        body: JSON.stringify({
            qty: qty
        })

    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

            if (data.deleted) {

                document.getElementById(`cart-item-${id}`)?.remove();

            } else {

                const itemTotal = document.getElementById(`item-total-${id}`);

                if (itemTotal) {

                    itemTotal.innerText = 'Rs. ' + Number(data.item_total).toFixed(2);

                }

            }

            document.getElementById('order-summary-container').innerHTML =
                data.order_summary_html;

        }

    })
    .catch(err => console.log(err));

}

function removeFromCart(id) {
    fetch(`/cart/remove/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept'      : 'application/json',
            'Content-Type': 'application/json',
        },
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            // Cart items update — refresh இல்லாம ✅
            document.querySelector('#cart-items').innerHTML
                = data.cart_html;

            // Order summary update ✅
            document.querySelector('#order-summary').innerHTML
                = data.order_summary_html;

            // Cart count update ✅
            document.querySelector('#cart-count').textContent
                = data.cart_count;
        }
    })
    .catch(err => console.error('Error:', err));
}
</script>

@endsection