@extends('main.layouts.app')
@section('content')

<style>
.no-scrollbar::-webkit-scrollbar{
    display:none;
}
.no-scrollbar{
    -ms-overflow-style:none;
    scrollbar-width:none;
}
</style>

<section
class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 lg:py-16"

x-data="{

images:[
@if($product->image)
'{{ asset('dumy/'.$product->image) }}'
@else
'{{ asset('images/no-image.png') }}'
@endif
],

currentImage:'',
currentIndex:0,

loginModal:false,
activeForm:'login',

quantity:1,

init(){
this.currentImage=this.images[0];
},

setImage(img,index){
this.currentImage=img;
this.currentIndex=index;
},

next(){
if(this.currentIndex<this.images.length-1){
this.currentIndex++;
this.currentImage=this.images[this.currentIndex];
}
},

prev(){
if(this.currentIndex>0){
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

<div class="bg-white rounded-2xl shadow-xl border p-4 sm:p-6 lg:p-8 flex flex-col lg:flex-row gap-10">

<!-- LEFT -->
<div class="w-full lg:w-1/2">

<img
:src="currentImage"
class="w-full h-64 sm:h-80 md:h-96 lg:h-[420px] object-cover rounded-xl transition duration-300">

<h2 class="text-2xl md:text-3xl font-bold mt-8 mb-6">
Related Products
</h2>

<div class="relative">

<button
@click="prev()"
class="absolute left-0 top-1/2 -translate-y-1/2 bg-white shadow w-10 h-10 rounded-full z-10">
❮
</button>

<div class="flex gap-3 md:gap-4 overflow-x-auto no-scrollbar px-10 md:px-12">

@foreach($relatedProducts as $item)

<a
href="{{ route('productdetails',$item->id) }}"
class="flex-shrink-0">

<img
src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
class="w-24 h-20 sm:w-28 sm:h-24 md:w-32 md:h-24 rounded-xl object-cover border-4 border-transparent hover:border-orange-500 transition">

</a>

@endforeach

</div>

<button
@click="next()"
class="absolute right-0 top-1/2 -translate-y-1/2 bg-white shadow w-10 h-10 rounded-full z-10">
❯
</button>

</div>

</div>

<!-- RIGHT -->

<div class="w-full lg:w-1/2">

<h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold">
{{ $product->name }}
</h2>

<p class="text-gray-500 mt-5 leading-7 md:leading-8 text-sm md:text-base">
{{ $product->description }}
</p>

<div class="flex flex-wrap items-center gap-3 md:gap-4 mt-8">

<span class="text-3xl sm:text-4xl lg:text-5xl font-bold text-orange-500">
Rs. {{ number_format($product->price,2) }}
</span>

@if(isset($product->discount_price) && $product->discount_price)

<span class="line-through text-lg text-gray-400">
Rs. {{ number_format($product->price,2) }}
</span>

<span class="bg-orange-100 text-orange-600 px-4 py-2 rounded-lg">
OFF
</span>

@endif

</div>

<div class="flex flex-col sm:flex-row sm:items-center gap-6 mt-10">

<div class="flex w-fit">

                                <button
                                    @click="quantity > 1 ? quantity-- : null; updateQty('{{ $id }}', quantity)"
                                    class="bg-orange-700 text-white px-5 py-3 rounded-l-lg">
                                    -
                                </button>

                                <div class="bg-orange-500 text-white px-6 flex items-center justify-center font-bold min-w-[60px]">
                                    <span x-text="quantity"></span>
                                </div>

                                <button
                                    @click="quantity++; updateQty('{{ $id }}', quantity)"
                                    class="bg-orange-700 text-white px-5 py-3 rounded-r-lg">
                                    +
                                </button>

                            </div>


@auth

<form action="{{ route('cart.add',$product->id) }}" method="POST">
@csrf

<button
class="w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold">
Add To Cart
</button>

</form>

@endauth

@guest

<button
@click="loginModal=true;activeForm='login'"
class="w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold">
Add To Cart
</button>

@endguest

</div>

</div>

</div>



<!-- LOGIN MODAL -->

<!-- login model -->
       <div
            x-show="loginModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

            <div
                @click.outside="loginModal = false"
                :class="activeForm == 'forgot'
                    ? 'relative bg-white rounded-3xl shadow-2xl w-full max-w-md'
                    : 'relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto'">

                <!-- Close Button -->
                <button
                    @click="loginModal = false"
                    class="absolute top-4 right-4 text-3xl text-gray-600 hover:text-red-500 z-20">
                    &times;
                </button>

                <div x-show="activeForm == 'login'">
                    @include('auth.login')
                </div>

                <div x-show="activeForm == 'register'">
                    @include('auth.register')
                </div>

                <div x-show="activeForm == 'forgot'">
                    @include('auth.forgot-password')
                </div>


            </div>

        </div>
    </div>


    


</section>


@endsection