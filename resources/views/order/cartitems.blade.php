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

<div class="grid grid-cols-3 gap-10">

<!-- Left Side -->
<div class="col-span-2">

<h1 class="text-4xl font-bold mb-10">
Shopping Cart
</h1>

<!-- Item -->
<div class="bg-white rounded-xl shadow p-6 flex gap-6 mb-8">

<!-- <img
src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600"
class="w-48 h-48 rounded-xl object-cover"> -->

 <img
        :src="currentImage"
        class="w-48 h-48 rounded-xl object-cover">


<div class="flex-1">

<div class="flex justify-between">

<div>

<h2 class="text-2xl font-bold">
{{ $product->name }}
</h2>

<p class="text-gray-500 mt-3 max-w-xl">
{{ $product->description }}
</p>

<div class="mt-6 flex items-center gap-8">

<h3 class="text-3xl font-bold text-orange-500">
Rs. {{ number_format($product->price,2) }}

</h3>

<div class="flex">

<button class="bg-amber-900 text-white px-5 py-3">
<i class="fa-solid fa-minus"></i>
</button>

<div class="bg-orange-500 text-white px-6 py-3 font-bold">
1
</div>

<button class="bg-amber-900 text-white px-5 py-3">
<i class="fa-solid fa-plus"></i>
</button>

</div>

</div>

</div>

<div class="flex flex-col justify-between items-end">

<h3 class="text-2xl text-gray-500">
$16.00
</h3>

<button>
<i class="fa-regular fa-trash-can text-xl text-gray-500 hover:text-red-500"></i>
</button>

</div>

</div>

</div>

</div>

<!-- Item -->
<div class="bg-white rounded-xl shadow p-6 flex gap-6">

<img
src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=600"
class="w-48 h-48 rounded-xl object-cover">

<div class="flex-1">

<div class="flex justify-between">

<div>

<h2 class="text-2xl font-bold">
Chicken Burger
</h2>

<p class="text-gray-500 mt-3 max-w-xl">
Juicy grilled chicken burger served with lettuce,
tomatoes, cheese and our special homemade sauce.
</p>

<div class="mt-6 flex items-center gap-8">

<h3 class="text-3xl font-bold text-orange-500">
$12.00
</h3>

<div class="flex">

<button class="bg-amber-900 text-white px-5 py-3">
<i class="fa-solid fa-minus"></i>
</button>

<div class="bg-orange-500 text-white px-6 py-3 font-bold">
2
</div>

<button class="bg-amber-900 text-white px-5 py-3">
<i class="fa-solid fa-plus"></i>
</button>

</div>

</div>

</div>

<div class="flex flex-col justify-between items-end">

<h3 class="text-2xl text-gray-500">
$24.00
</h3>

<button>
<i class="fa-regular fa-trash-can text-xl text-gray-500 hover:text-red-500"></i>
</button>

</div>

</div>

</div>

</div>

</div>

<!-- Right Side (Order Summary in Part 2) -->
<div>
<div class="bg-white rounded-xl shadow p-6 sticky top-8 mt-16 h-[500px]">

    <h2 class="text-2xl font-bold mb-6">
        Order Summary
    </h2>

    <div class="space-y-4">

        <div class="flex justify-between text-gray-600">
            <span>Subtotal</span>
            <span>$40.00</span>
        </div>

        <div class="flex justify-between text-gray-600">
            <span>Delivery Fee</span>
            <span>$5.00</span>
        </div>

        <div class="flex justify-between text-gray-600">
            <span>Service Charge</span>
            <span>$2.00</span>
        </div>

        <div class="flex justify-between text-gray-600">
            <span>Tax</span>
            <span>$3.00</span>
        </div>

        <hr>

        <div class="flex justify-between text-2xl font-bold">
            <span>Total</span>
            <span class="text-orange-500">$50.00</span>
        </div>

    </div>

    <!-- Select Order Type -->
    <!-- Button to open popup -->
<button 
    onclick="document.getElementById('orderTypePopup').classList.remove('hidden')"
    class="mt-8 w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-4 rounded-xl">
    Select Order Type
</button>


<!-- Popup -->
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

          <button onclick="window.location.href='{{ route('dinein') }}'" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
            Dine In
          </button>
          
          <button onclick="window.location.href='{{ route('takeaway') }}'" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
            Take Away
          </button>

          <button onclick="window.location.href='{{ route('homedelivery') }}'" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
            Home Delivery
          </button>

            <button onclick="window.location.href='{{ route('treservation') }}'" class="border border-orange-500 text-orange-500 py-3 rounded-xl hover:bg-orange-50">
            Table Reservation
          </button>

        </div>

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

        <!-- Card 1 -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

          @foreach($relatedProducts as $item)

                    <a href="{{ route('productdetails', $item->id) }}" class="flex-shrink-0">

                        <img
                            src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                             class="w-full h-48 object-cover">

                    </a>

                     <div class="p-5">

                <h3 class="text-xl font-bold">
                    {{ $product->name }}
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    {{ $product->description }}

                </p>

                <div class="flex justify-between items-center mt-5">

                    <span class="text-2xl font-bold text-orange-500">
                        Rs. {{ number_format($product->price,2) }}

                    </span>
                    <button>
                    <a href="{{ route('productdetails', $item->id) }}" class="bg-orange-500 text-white px-4 py-2 rounded-lg inline-block text-center">
                        Add
                    </a>
                    </button>
                </div>

                @endforeach

            <!-- <img
            src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600"
            class="w-full h-48 object-cover"> -->

           

            </div>

        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img
            src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=600"
            class="w-full h-48 object-cover">

            <div class="p-5">

                <h3 class="text-xl font-bold">
                    Cheese Burger
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Juicy grilled beef with cheddar cheese.
                </p>

                <div class="flex justify-between items-center mt-5">

                    <span class="text-2xl font-bold text-orange-500">
                        $15
                    </span>

                    <button class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                        Add
                    </button>

                </div>

            </div>

        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img
            src="https://images.unsplash.com/photo-1604908176997-431f3b2c6a9c?w=600"
            class="w-full h-48 object-cover">

            <div class="p-5">

                <h3 class="text-xl font-bold">
                    Chicken Wings
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Crispy spicy chicken wings with dipping sauce.
                </p>

                <div class="flex justify-between items-center mt-5">

                    <span class="text-2xl font-bold text-orange-500">
                        $14
                    </span>

                    <button class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                        Add
                    </button>

                </div>

            </div>

        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img
            src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600"
            class="w-full h-48 object-cover">

            <div class="p-5">

                <h3 class="text-xl font-bold">
                    Veg Pizza
                </h3>

                <p class="text-gray-500 text-sm mt-2">
                    Loaded with fresh vegetables and mozzarella.
                </p>

                <div class="flex justify-between items-center mt-5">

                    <span class="text-2xl font-bold text-orange-500">
                        $17
                    </span>

                    <button class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                        Add
                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

</div>

</div>

</section>
@endsection()