@extends('main.layouts.app')
@section('content')

<style>
.no-scrollbar::-webkit-scrollbar {
    display: none;
}

.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>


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


<div class="bg-white rounded-2xl shadow-xl border p-6 lg:flex gap-8">


<!-- LEFT IMAGE -->

    <div class="lg:w-1/2">


        <img
        :src="currentImage"
        class="w-full h-[420px] object-cover rounded-xl transition duration-300"
        >

        <h2 class="text-3xl font-bold mb-8">

            Related Products

        </h2>

        <div class="relative mt-6">


            <button
            @click="prev()"
            class="absolute left-0 top-1/2 -translate-y-1/2 bg-white shadow w-10 h-10 rounded-full z-10">

            ❮

            </button>

            <!-- RELATED PRODUCTS -->
            <div class="flex gap-4 overflow-x-auto no-scrollbar px-12">
                

                @foreach($relatedProducts as $item)

                    <a href="{{ route('productdetails', $item->id) }}" class="flex-shrink-0">

                        <img
                            src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                            class="w-32 h-24 rounded-xl object-cover cursor-pointer border-4 border-transparent hover:border-orange-500 transition">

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





<!-- RIGHT CONTENT -->

    <div class="lg:w-1/2 mt-8 lg:mt-0">


        <h2 class="text-4xl font-bold">
            {{ $product->name }}
        </h2>



        <p class="text-gray-500 mt-5 leading-8">

            {{ $product->description }}

        </p>



        <div class="flex items-center gap-4 mt-8">


            <span class="text-5xl font-bold text-orange-500">

                Rs. {{ number_format($product->price,2) }}

            </span>



            @if(isset($product->discount_price) && $product->discount_price)

                <span class="line-through text-gray-400 text-xl">

                    Rs. {{ number_format($product->price,2) }}

                </span>


                <span class="bg-orange-100 text-orange-600 px-4 py-2 rounded-lg">

                    OFF

                </span>


            @endif



        </div>





        <!-- QUANTITY -->


        <div class="flex items-center gap-6 mt-10">


            <div class="flex">


                <button

                    @click="decrease()"

                    class="bg-orange-700 text-white px-5 py-3 rounded-l-lg">

                    -

                </button>



                <div class="bg-orange-500 text-white px-6 flex items-center font-bold">

                    <span x-text="quantity"></span>

                </div>



                <button

                    @click="increase()"

                    class="bg-orange-700 text-white px-5 py-3 rounded-r-lg">

                    +

                </button>


            </div>




            <button

                @click="loginModal=true;activeForm='login'"

                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-semibold">

                Add To Cart

            </button>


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