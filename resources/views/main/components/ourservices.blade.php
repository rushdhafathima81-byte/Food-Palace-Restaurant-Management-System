<section class="py-24 bg-gradient-to-b from-white to-orange-50">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ── Section Title ── --}}
        <div class="text-center mb-14">

            <span class="text-orange-500 text-sm font-semibold uppercase
                         tracking-widest mb-3 block">
                What We Offer
            </span>

            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Our Services
            </h2>

            <div class="flex items-center justify-center gap-2">
                <div class="w-10 h-1 bg-orange-200 rounded-full"></div>
                <div class="w-16 h-1 bg-orange-500 rounded-full"></div>
                <div class="w-10 h-1 bg-orange-200 rounded-full"></div>
            </div>

        </div>

        {{-- ── Swiper Wrapper ── --}}
        <div class="swiper serviceSwiper pb-14">

            <div class="swiper-wrapper">

                @forelse($servicesections as $service)

                <div class="swiper-slide">

                    {{-- Service Card --}}
                    <div class="group relative bg-white rounded-3xl p-8
                                border border-orange-100 shadow-md
                                hover:shadow-2xl hover:border-orange-400
                                hover:-translate-y-2
                                transition-all duration-300
                                flex flex-col items-center text-center
                                h-[300px] overflow-hidden">

                        {{-- Background Glow --}}
                        <div class="absolute inset-0 bg-gradient-to-br
                                    from-orange-50 to-white opacity-0
                                    group-hover:opacity-100
                                    transition duration-300 rounded-3xl">
                        </div>

                        {{-- Top Accent Line --}}
                        <div class="absolute top-0 left-0 right-0 h-1
                                    bg-gradient-to-r from-orange-400
                                    to-orange-600 rounded-t-3xl opacity-0
                                    group-hover:opacity-100 transition duration-300">
                        </div>

                        {{-- Icon / Image --}}
                        <div class="relative z-10 mb-5">

                            @if(!empty($service->getImage()))

                                <div class="w-20 h-20 rounded-full
                                            border-4 border-orange-100
                                            group-hover:border-orange-400
                                            transition duration-300
                                            overflow-hidden shadow-md
                                            mx-auto">
                                    <img
                                        src="{{ $service->getImage() }}"
                                        alt="{{ $service->name }}"
                                        class="w-full h-full object-cover">
                                </div>

                            @else

                                <div class="w-20 h-20 rounded-full
                                            bg-orange-100
                                            group-hover:bg-orange-500
                                            transition duration-300
                                            flex items-center justify-center
                                            mx-auto shadow-md">
                                    <i class="fa-solid fa-utensils text-3xl
                                               text-orange-500
                                               group-hover:text-white
                                               transition duration-300"></i>
                                </div>

                            @endif

                        </div>

                        {{-- Name --}}
                        <h3 class="relative z-10 text-xl font-bold
                                   text-gray-800 mb-3
                                   group-hover:text-orange-600
                                   transition duration-300">
                            {{ $service->name }}
                        </h3>

                        {{-- Description --}}
                        <p class="relative z-10 text-gray-500 text-sm
                                  leading-relaxed">
                            {{ Str::limit($service->description, 80) }}
                        </p>

                        {{-- Bottom Arrow --}}
                        <div class="relative z-10 mt-auto pt-4 opacity-0
                                    group-hover:opacity-100
                                    transition duration-300">
                            <span class="text-orange-500 text-sm font-semibold
                                         flex items-center gap-1 justify-center">
                                Learn more
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </span>
                        </div>

                    </div>

                </div>

                @empty

                <div class="swiper-slide">
                    <div class="bg-white rounded-3xl border border-dashed
                                border-gray-300 p-10 h-[300px]
                                flex flex-col items-center justify-center
                                text-center">
                        <i class="fa-solid fa-utensils text-gray-300
                                  text-5xl mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-400">
                            No services available.
                        </h3>
                    </div>
                </div>

                @endforelse

            </div>

            {{-- Navigation --}}
            <div class="swiper-button-next !text-orange-500
                        !bg-white !shadow-md !rounded-full
                        !w-10 !h-10 after:!text-sm">
            </div>
            <div class="swiper-button-prev !text-orange-500
                        !bg-white !shadow-md !rounded-full
                        !w-10 !h-10 after:!text-sm">
            </div>

            {{-- Pagination --}}
            <div class="swiper-pagination"></div>

        </div>

    </div>

</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    new Swiper(".serviceSwiper", {

        slidesPerView: 4,
        spaceBetween: 28,
        loop: true,

        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },

        pagination: {
            el: ".swiper-pagination",
            clickable: true,
            dynamicBullets: true,
        },

        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },

        breakpoints: {
            320: { slidesPerView: 1, spaceBetween: 16 },
            640: { slidesPerView: 2, spaceBetween: 20 },
            768: { slidesPerView: 3, spaceBetween: 24 },
            1024: { slidesPerView: 4, spaceBetween: 28 },
        }

    });

});
</script>