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

<section class="max-w-7xl mx-auto px-6 py-16"
    x-data="{
        images: [
            "{{ asset('dumy/'.$product->image) }}"
        ],
        currentImage: '{{ asset('dumy/'.$product->image) }}',
        currentIndex: 0,
        loginModal:false,
        activeForm:'login',
        setImage(img, index) {
            this.currentImage = img;
            this.currentIndex = index;
        },
        prev() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
                this.currentImage = this.images[this.currentIndex];
                this.$nextTick(() => {
                    this.$refs.thumbContainer.children[this.currentIndex].scrollIntoView({
                        behavior: 'smooth',
                        inline: 'center',
                        block: 'nearest'
                    });
                });
            }
        },
        next() {
            if (this.currentIndex < this.images.length - 1) {
                this.currentIndex++;
                this.currentImage = this.images[this.currentIndex];
                this.$nextTick(() => {
                    this.$refs.thumbContainer.children[this.currentIndex].scrollIntoView({
                        behavior: 'smooth',
                        inline: 'center',
                        block: 'nearest'
                    });
                });
            }
        }
    }"
>
    <div class="bg-white rounded-2xl shadow-xl border p-6 lg:flex gap-8">

        <!-- Left -->
        <div class="lg:w-1/2">
            <img
                :src="currentImage"
                id="mainImage"
                class="w-full h-[420px] object-cover rounded-xl transition-all duration-300"
            >

            <!-- Thumbnails -->
            <div class="relative mt-6">
                <button
                    type="button"
                    @click="prev()"
                    class="absolute left-0 top-1/2 -translate-y-1/2 bg-white shadow-lg w-10 h-10 rounded-full z-10 flex items-center justify-center hover:bg-gray-100">
                    ❮
                </button>

                <div
                    x-ref="thumbContainer"
                    class="flex gap-4 overflow-x-auto scroll-smooth no-scrollbar px-12">
                    <template x-for="(img, index) in images" :key="index">
                        <img
                            :src="img"
                            @click="setImage(img, index)"
                            class="thumb w-32 h-24 rounded-xl object-cover cursor-pointer shrink-0 border-4"
                            :class="currentIndex === index ? 'border-orange-500' : 'border-transparent'"
                        >
                    </template>
                </div>

                <button
                    type="button"
                    @click="next()"
                    class="absolute right-0 top-1/2 -translate-y-1/2 bg-white shadow-lg w-10 h-10 rounded-full z-10 flex items-center justify-center hover:bg-gray-100">
                    ❯
                </button>
            </div>
        </div>

        <!-- Right -->
        <div class="lg:w-1/2 mt-8 lg:mt-0">
            <h2 class="text-5xl font-bold">
                {{ $product->name }}
            </h2>

            <p class="text-gray-500 mt-5 leading-8">
                 {{ $product->description }}
            </p>

            <div class="flex items-center gap-4 mt-8">
                <span class="text-5xl font-bold text-orange-500">
                     Rs. {{ $product->price }}
                </span>

                <span class="line-through text-gray-400 text-2xl">
                    $18.00
                </span>

                <span class="bg-orange-100 text-orange-600 px-4 py-2 rounded-lg font-semibold">
                    20% OFF
                </span>
            </div>

            <!--if discount is available @if($product->discount_price)

            <span class="line-through text-gray-400 text-2xl">
                Rs. {{ $product->price }}
            </span>

            <span class="text-5xl font-bold text-orange-500">
                Rs. {{ $product->discount_price }}
            </span>

            @endif -->

            

            <!-- Quantity -->
            <div class="flex items-center gap-6 mt-10">
                <div class="flex">
                    <button
                        type="button"
                        class="bg-orange-700 text-white px-5 py-3 rounded-l-lg">
                        -
                    </button>

                    <div
                        id="qty"
                        class="bg-orange-500 text-white px-6 flex items-center font-bold">
                        1
                    </div>

                    <button
                        type="button"
                        class="bg-orange-700 text-white px-5 py-3 rounded-r-lg">
                        +
                    </button>
                </div>

                <button
                    type="button"
                    @click="loginModal = true; activeForm='login'"
                    class="bg-orange-500 hover:bg-orange-600 transition text-white px-8 py-3 rounded-lg font-semibold">
                    Add To Cart
                </button>
            </div>
        </div>

    </div>

    <section class="max-w-7xl mx-auto px-6 py-12">


        <h2 class="text-3xl font-bold mb-8">
            Related Products
        </h2>


        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">


        @foreach($relatedProducts as $item)

        <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-4">


        <a href="{{ route('productdetails',$item->id) }}">


        <img
        src="{{ asset('dumy/'.$item->image) }}"
        class="w-full h-48 object-cover rounded-xl">


        <h3 class="font-bold text-xl mt-4">
        {{ $item->name }}
        </h3>


        <p class="text-gray-500 text-sm mt-2">
        {{ Str::limit($item->description,50) }}
        </p>


        <p class="text-orange-500 font-bold text-lg mt-3">
        Rs. {{ $item->price }}
        </p>


        </a>


        </div>


        @endforeach


        </div>

    </section>

    {{-- login modal --}}
    <div
        x-show="loginModal"
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

        <div
            @click.outside="loginModal = false"
            :class="activeForm == 'forgot'
                ? 'relative bg-white rounded-3xl shadow-2xl w-full max-w-md'
                : 'relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto'">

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
</section>

@endsection