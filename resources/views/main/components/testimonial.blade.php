<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        {{-- ── Section Title ── --}}
        <div class="text-center mb-14">

            <span class="text-orange-500 text-sm font-semibold uppercase
                         tracking-widest mb-3 block">
                Testimonials
            </span>

            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                What Our Customers Say
            </h2>

            <div class="flex items-center justify-center gap-2">
                <div class="w-10 h-1 bg-orange-200 rounded-full"></div>
                <div class="w-16 h-1 bg-orange-500 rounded-full"></div>
                <div class="w-10 h-1 bg-orange-200 rounded-full"></div>
            </div>

        </div>

        {{-- ── Swiper ── --}}
        <div class="swiper testimonialSwiper pb-14">

            <div class="swiper-wrapper">

                @forelse($testimonial as $test)

                <div class="swiper-slide h-auto">

                    {{-- Testimonial Card --}}
                    <div class="group relative bg-white rounded-3xl p-8
                                border border-gray-100 shadow-md
                                hover:shadow-2xl hover:border-orange-400
                                hover:-translate-y-2
                                transition-all duration-300
                                flex flex-col h-full overflow-hidden">

                        {{-- Top Accent --}}
                        <div class="absolute top-0 left-0 right-0 h-1
                                    bg-gradient-to-r from-orange-400
                                    to-orange-600 rounded-t-3xl opacity-0
                                    group-hover:opacity-100
                                    transition duration-300">
                        </div>

                        {{-- Quote Icon --}}
                        <div class="relative z-10 mb-4">
                            <div class="w-10 h-10 bg-orange-100
                                        group-hover:bg-orange-500
                                        rounded-full flex items-center
                                        justify-center transition duration-300">
                                <i class="fa-solid fa-quote-left
                                          text-orange-500
                                          group-hover:text-white text-sm
                                          transition duration-300"></i>
                            </div>
                        </div>

                        {{-- Review Text --}}
                        <p class="relative z-10 text-gray-600 text-sm
                                  leading-relaxed flex-1 mb-6 italic">
                            "{{ Str::limit($test->review, 120) }}"
                        </p>

                        {{-- Divider --}}
                        <div class="relative z-10 border-t border-gray-100 mb-5">
                        </div>

                        {{-- Rating Stars --}}
                        <div class="relative z-10 flex gap-1 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $test->rating)
                                    <i class="fa-solid fa-star
                                               text-yellow-400 text-sm"></i>
                                @else
                                    <i class="fa-regular fa-star
                                               text-gray-300 text-sm"></i>
                                @endif
                            @endfor
                            <span class="text-xs text-gray-400 ml-1 mt-0.5">
                                ({{ $test->rating }}.0)
                            </span>
                        </div>

                        {{-- Customer Info --}}
                        <div class="relative z-10 flex items-center gap-4">

                            {{-- Avatar --}}
                            <div class="w-12 h-12 rounded-full
                                        border-2 border-orange-200
                                        group-hover:border-orange-500
                                        transition duration-300
                                        overflow-hidden flex-shrink-0
                                        shadow-sm">
                                <img
                                    src="{{ asset('images/' . $test->image) }}"
                                    alt="{{ $test->customer_name }}"
                                    class="w-full h-full object-cover">
                            </div>

                            {{-- Name + Location --}}
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 text-sm
                                           group-hover:text-orange-600
                                           transition duration-300">
                                    {{ $test->customer_name }}
                                </h4>
                                <p class="text-gray-400 text-xs flex
                                          items-center gap-1 mt-0.5">
                                    <i class="fa-solid fa-location-dot
                                               text-orange-400 text-xs"></i>
                                    {{ $test->location }}
                                </p>
                            </div>

                            {{-- Verified Badge --}}
                            <div class="flex-shrink-0">
                                <span class="bg-green-50 text-green-600
                                             text-xs font-semibold px-2 py-1
                                             rounded-full flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check
                                               text-xs"></i>
                                    Verified
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <div class="swiper-slide">
                    <div class="bg-white rounded-3xl border border-dashed
                                border-gray-200 p-10 h-[300px]
                                flex flex-col items-center justify-center
                                text-center">
                        <i class="fa-solid fa-comments text-gray-300
                                  text-5xl mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-400">
                            No reviews yet.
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

    new Swiper(".testimonialSwiper", {

        slidesPerView: 2,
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
            320:  { slidesPerView: 1, spaceBetween: 16 },
            640:  { slidesPerView: 1, spaceBetween: 20 },
            768:  { slidesPerView: 2, spaceBetween: 24 },
            1024: { slidesPerView: 3, spaceBetween: 28 },
        }

    });

});
</script>