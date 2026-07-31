@extends('order.layouts.app')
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

                        <div class="space-y-4">
                            <div class="flex justify-between mb-3">
                                <span>Items Total</span>
                                <span>Rs. {{ number_format($subtotal,2) }}</span>
                            </div>

                            <div class="flex justify-between mb-3">
                                <span>Delivery Fee</span>
                                <span>Rs. {{ number_format($deliveryFee,2) }}</span>
                            </div>

                            <div class="flex justify-between mb-3">
                                <span>Service Charge</span>
                                <span>Rs. {{ number_format($serviceCharge,2) }}</span>
                            </div>

                            <div class="flex justify-between mb-3">
                                <span>Tax</span>
                                <span>Rs. {{ number_format($tax,2) }}</span>
                            </div>

                            <hr class="my-4">

                            <div class="flex justify-between text-2xl font-bold">
                                <span>Total</span>

                                <span class="text-orange-500">
                                    Rs. {{ number_format($total,2) }}
                                </span>
                            </div>

                            <!-- <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>$40.00</span>
                            </div> -->

                            <!-- <div class="flex justify-between text-gray-600">
                                <span>Delivery Fee</span>
                                <span>$5.00</span>
                            </div> -->

                            <!-- <div class="flex justify-between text-gray-600">
                                <span>Service Charge</span>
                                <span>$2.00</span>
                            </div>

                            <!-- <div class="flex justify-between text-gray-600">
                                <span>Tax</span>
                                <span>$3.00</span>
                            </div> -->

                            <!-- <hr> -->

                            <!-- <div class="flex justify-between text-2xl font-bold">
                                <span>Total</span>
                                <span class="text-orange-500">$50.00</span>
                            </div> -->
                            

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
        <section class="max-w-7xl mx-auto px-8 pb-16">

            <h2 class="text-3xl font-bold mb-8">
                You May Also Like
            </h2>

            <div class="grid md:grid-cols-4 gap-6">

                @foreach($menuItems as $item)

                <div class="bg-white rounded-xl shadow overflow-hidden">

                    <a href="{{ route('productdetails', $item->id) }}" class="flex-shrink-0">
                        <img
                            src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                            class="w-full h-48 object-cover">
                    </a>

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            {{ $item->name }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-2">
                            {{ $item->description }}
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-2xl font-bold text-orange-500">
                                {{ number_format($item->price,2) }}
                            </span>

                            <!-- <button 
                                class="add-to-cart-btn bg-orange-500 text-white px-4 py-2 rounded-lg"
                                data-id="{{ $item->id }}">
                                Add
                            </button> -->

                            <form action="{{ route('cart.add',$item->id) }}" method="POST">
                                @csrf

                                <button class="bg-orange-500 text-white px-2 py-2 rounded-lg">
                                    Add
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </section>

    </section>


    <!-- <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {

                btn.addEventListener('click', function () {

                    const productId = this.dataset.id;

                    fetch(`/cart/add/${productId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('cart-items-container').innerHTML = data.cart_html;
                        }
                    })
                    .catch(err => console.error(err));

                });

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const cartContainer = document.getElementById('cart-items-container');
        

        // ✅ Add to Cart
        document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const productId = this.dataset.id;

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
                    }
                })
                .catch(err => console.error('Add error:', err));
            });
        });

        // Remove from Cart (Event Delegation - dynamic buttons-க்கும் வேலை செய்யும்)
        cartContainer.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-cart-btn');
            if (btn) {
                const productId = btn.dataset.id;

                fetch(`/cart/remove/${productId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        cartContainer.innerHTML = data.cart_html;
                    }
                })
                .catch(err => console.error('Remove error:', err));
            }
        });

        function goCheckout(type){

            window.location.href ="/checkout?type=" + type;

        }
    </script> -->
    <script>
document.addEventListener('DOMContentLoaded', function () {

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const cartContainer = document.getElementById('cart-items-container');

    // Add to Cart
    document.querySelectorAll('.add-to-cart-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {

            const productId = this.dataset.id;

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
                }
            })
            .catch(err => console.error('Add error:', err));
        });
    });

    // Remove from Cart
    cartContainer.addEventListener('click', function (e) {

        const btn = e.target.closest('.remove-cart-btn');
        if (!btn) return;

        const productId = btn.dataset.id;

        fetch(`/cart/remove/${productId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                cartContainer.innerHTML = data.cart_html;
            }
        })
        .catch(err => console.error('Remove error:', err));
    });

});

// Global function
function goCheckout(type) {
    window.location.href = "/checkout?type=" + type;
}
</script>


@endsection