<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <!-- Title -->
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-black">
                What Our Customer Say
            </h2>
        </div>

        <!-- Carousel -->
        <div class="swiper testimonialSwiper">
            <div class="swiper-wrapper">

                @foreach($testimonial as $test)
                    <div class="swiper-slide">

                        <div class="relative border-2 border-orange-500 
                                    rounded-[25px] p-6 
                                    h-[180px] bg-white">

                            <!-- Quote -->
                            <span class="absolute top-5 left-5 
                                        text-orange-400 
                                        text-6xl font-serif">
                                “
                            </span>

                            <!-- Review text -->
                            <p class="text-gray-700 text-sm leading-5 
                                      text-center pl-8 pr-4">
                                {{ $test->review }}
                            </p>

                            <!-- Bottom area: avatar, name, location, rating -->
                            <div class="flex items-center gap-3 mt-5">

                                {{-- Dynamic image from public/images --}}
                                <img 
                                    src="{{ asset('images/' . $test->image) }}"
                                    class="w-12 h-12 rounded-full object-cover"
                                >

                                <div>
                                    <h4 class="font-bold">
                                        {{ $test->customer_name }}
                                    </h4>

                                    <p class="text-gray-400 text-sm">
                                        {{ $test->location }}
                                    </p>
                                </div>

                                {{-- Rating on the right --}}
                                <div class="text-yellow-400 text-xl ml-auto">
                                    {{-- If rating is number like 4, you can show stars or just number --}}
                                    {{ $test->rating }}
                                    {{-- Or for stars: str_repeat("★", $test->rating) in controller --}}
                                </div>

                            </div>

                        </div>

                    </div>
                @endforeach

            </div>
        </div>

    </div>
</section>

<script>
    var swiper = new Swiper(".testimonialSwiper", {
        slidesPerView: 2,
        spaceBetween: 40,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 2,
            }
        }
    });
</script>