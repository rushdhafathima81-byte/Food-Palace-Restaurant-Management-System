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


                <!-- Card 1 -->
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


                        <p class="text-gray-700 text-sm leading-5 
                                  text-center pl-8 pr-4">
                            The food was absolutely delicious, and the
                            service was outstanding. The staff made us feel
                            welcome from the moment we arrived. Highly recommended
                        </p>


                        <div class="flex items-center justify-between mt-5">


                            <!-- Customer -->
                            <div class="flex items-center gap-3">


                                <img 
                                src="{{ asset('dummy/sara.jpg') }}"
                                class="w-12 h-12 rounded-full object-cover">


                                <div>

                                    <h4 class="font-bold">
                                        John Methew
                                    </h4>

                                    <p class="text-gray-400 text-sm">
                                        New York
                                    </p>

                                </div>


                            </div>



                            <!-- Stars -->
                            <div class="text-yellow-400 text-xl">
                                ★ ★ ★
                            </div>


                        </div>


                    </div>

                </div>



                <!-- Card 2 -->
                <div class="swiper-slide">


                    <div class="relative border-2 border-orange-500 
                                rounded-[25px] p-6 
                                h-[180px]">


                        <span class="absolute top-5 left-5 
                                     text-orange-400 
                                     text-6xl font-serif">
                            “
                        </span>


                        <p class="text-gray-700 text-sm leading-5 
                                  text-center pl-8 pr-4">

                            The food was absolutely delicious and
                            service was exceptional. The staff were friendly
                            and made us feel welcome from the moment we arrived.

                        </p>



                        <div class="flex items-center justify-between mt-5">


                            <div class="flex items-center gap-3">

                                <img 
                                src="{{ asset('images/user2.jpg') }}"
                                class="w-12 h-12 rounded-full object-cover">


                                <div>

                                    <h4 class="font-bold">
                                        Shalini
                                    </h4>

                                    <p class="text-gray-400 text-sm">
                                        New York
                                    </p>

                                </div>

                            </div>


                            <div class="text-yellow-400 text-xl">
                                ★ ★ ★
                            </div>


                        </div>


                    </div>


                </div>

                 <!-- Card 3 -->
                <div class="swiper-slide">


                    <div class="relative border-2 border-orange-500 
                                rounded-[25px] p-6 
                                h-[180px]">


                        <span class="absolute top-5 left-5 
                                     text-orange-400 
                                     text-6xl font-serif">
                            “
                        </span>


                        <p class="text-gray-700 text-sm leading-5 
                                  text-center pl-8 pr-4">

                            The food was absolutely delicious and
                            service was exceptional. The staff were friendly
                            and made us feel welcome from the moment we arrived.

                        </p>



                        <div class="flex items-center justify-between mt-5">


                            <div class="flex items-center gap-3">

                                <img 
                                src="{{ asset('images/user2.jpg') }}"
                                class="w-12 h-12 rounded-full object-cover">


                                <div>

                                    <h4 class="font-bold">
                                        Shalini
                                    </h4>

                                    <p class="text-gray-400 text-sm">
                                        New York
                                    </p>

                                </div>

                            </div>


                            <div class="text-yellow-400 text-xl">
                                ★ ★ ★
                            </div>


                        </div>


                    </div>


                </div>

                 <!-- Card 4 -->
                <div class="swiper-slide">


                    <div class="relative border-2 border-orange-500 
                                rounded-[25px] p-6 
                                h-[180px]">


                        <span class="absolute top-5 left-5 
                                     text-orange-400 
                                     text-6xl font-serif">
                            “
                        </span>


                        <p class="text-gray-700 text-sm leading-5 
                                  text-center pl-8 pr-4">

                            The food was absolutely delicious and
                            service was exceptional. The staff were friendly
                            and made us feel welcome from the moment we arrived.

                        </p>



                        <div class="flex items-center justify-between mt-5">


                            <div class="flex items-center gap-3">

                                <img 
                                src="{{ asset('images/user2.jpg') }}"
                                class="w-12 h-12 rounded-full object-cover">


                                <div>

                                    <h4 class="font-bold">
                                        Shalini
                                    </h4>

                                    <p class="text-gray-400 text-sm">
                                        New York
                                    </p>

                                </div>

                            </div>


                            <div class="text-yellow-400 text-xl">
                                ★ ★ ★
                            </div>


                        </div>


                    </div>


                </div>





                <!-- Add more cards here -->


            </div>

        </div>


    </div>

</section>

<script>

var swiper = new Swiper(".testimonialSwiper", {

    slidesPerView: 2,

    spaceBetween: 40,


    loop:true,


    autoplay:{
        delay:5000,
        disableOnInteraction:false,
    },


    breakpoints:{


        0:{
            slidesPerView:1,
        },


        768:{
            slidesPerView:2,
        }

    }

});


</script>