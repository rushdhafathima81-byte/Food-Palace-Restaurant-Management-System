@extends('main.layouts.app')
@section('content')
<section class="py-20 bg-white w-full">

    <div class="w-full px-6 lg:px-12">

        <!-- Title -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-black">
                Our Services
            </h2>
        </div>

        <!-- Services Carousel -->
        <div class="swiper serviceSwiper w-full">

            <div class="swiper-wrapper">

                @forelse($servicesections as $service)

                    <div class="swiper-slide">

                        <div class="border-2 border-orange-500
                                    rounded-[25px]
                                    p-6
                                    h-[260px]
                                    w-full
                                    bg-white
                                    text-center
                                    shadow-lg
                                    hover:shadow-xl
                                    transition
                                    flex flex-col
                                    justify-center
                                    items-center">

                            @if(!empty($service->getImage()))

                                <img
                                    src="{{ $service->getImage() }}"
                                    alt="{{ $service->name }}"
                                    class="w-20 h-20 object-cover rounded-full mb-5"
                                >

                            @else

                                <i class="fa-solid fa-utensils text-black text-6xl mb-5"></i>

                            @endif

                            <h3 class="text-2xl font-bold mb-3">
                                {{ $service->name }}
                            </h3>

                            <p class="text-gray-600 text-sm leading-6">
                                {{ $service->description }}
                            </p>

                        </div>

                    </div>

                @empty

                    <div class="swiper-slide">

                        <div class="border-2 border-gray-300
                                    rounded-[25px]
                                    p-6
                                    h-[260px]
                                    bg-white
                                    text-center
                                    flex items-center
                                    justify-center">

                            <h3 class="text-xl font-semibold text-gray-500">
                                No services available.
                            </h3>

                        </div>

                    </div>

                @endforelse

            </div>

            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>

        </div>

    </div>

</section>


<script>
document.addEventListener("DOMContentLoaded", function () {

    new Swiper(".serviceSwiper", {

        slidesPerView: 4,
        spaceBetween: 25,
        loop: true,

        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },

        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            320: {
                slidesPerView: 1,
            },

            640: {
                slidesPerView: 2,
            },

            1024: {
                slidesPerView: 4,
            }
        }

    });

});
</script>
  @endsection

