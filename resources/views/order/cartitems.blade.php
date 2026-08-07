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

                                <div class="grid grid-cols-2 gap-4">         

                                    <button onclick="goCheckout('dine_in')" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
                                        Dine In
                                    </button>

                                    <button onclick="goCheckout('take_away')" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
                                        Take Away
                                    </button>

                                    <button onclick="goCheckout('home_delivery')" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
                                        Home Delivery
                                    </button>

                                    <button onclick="goCheckout('table_reservation')" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
                                        Table Reservation
                                    </button>
                                

                                </div>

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