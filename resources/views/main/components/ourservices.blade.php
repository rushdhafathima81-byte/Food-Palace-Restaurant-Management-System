<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6">


        <!-- Title -->
        <div class="text-center mb-12">

            <h2 class="text-3xl font-bold text-black">
                Our Services
            </h2>

        </div>


        <!-- Services Carousel -->
        <div class="swiper serviceSwiper">

            <div class="swiper-wrapper">


                <!-- Service Card 1 -->
                <div class="swiper-slide">

                    <div class="border-2 border-orange-500 
                                rounded-[25px] 
                                p-6 
                                h-[260px]
                                bg-white
                                text-center
                                shadow-lg
                                hover:shadow-xl
                                transition">

                        <i class="fa-solid fa-utensils 
                                text-black 
                                text-6xl 
                                mb-5">
                        </i>


                        <h3 class="text-2xl font-bold mb-3">
                            Dine-In
                        </h3>


                        <p class="text-gray-600 text-sm leading-6">
                            Enjoy a comfortable and welcoming dining experience 
                            with freshly prepared meals served directly to your table.
                        </p>


                    </div>

                </div>



                <!-- Service Card 2 -->
                <div class="swiper-slide">

                    <div class="border-2 border-orange-500 
                                rounded-[25px] 
                                p-6 
                                h-[260px]
                                bg-white
                                text-center
                                hover:shadow-xl
                                transition">


                        <i class="fa-solid fa-bag-shopping
                                text-black 
                                text-6xl 
                                mb-5">
                        </i>


                        <h3 class="text-2xl font-bold mb-3">
                            Takeaway
                        </h3>


                        <p class="text-gray-600 text-sm leading-6">
                            Order your favorite dishes and pick them up 
                            at your convenience. Freshly packed and ready to enjoy.
                        </p>


                    </div>

                </div>



                <!-- Service Card 3 -->
                <div class="swiper-slide">

                    <div class="border-2 border-orange-500 
                                rounded-[25px] 
                                p-6 
                                h-[260px]
                                bg-white
                                text-center
                                hover:shadow-xl
                                transition">


                        <i class="fa-solid fa-motorcycle
                                text-black 
                                text-6xl 
                                mb-5">
                        </i>


                        <h3 class="text-2xl font-bold mb-3">
                            Home Delivery
                        </h3>


                        <p class="text-gray-600 text-sm leading-6">
                            Get delicious meals delivered straight 
                            to your doorstep quickly and safely.
                        </p>


                    </div>

                </div>




                <!-- Service Card 4 -->
                <div class="swiper-slide">

                    <div class="border-2 border-orange-500 
                                rounded-[25px] 
                                p-6 
                                h-[260px]
                                bg-white
                                text-center
                                hover:shadow-xl
                                transition">


                        <i class="fa-solid fa-chair
                                text-black 
                                text-6xl 
                                mb-5">
                        </i>


                        <h3 class="text-2xl font-bold mb-3">
                            Table Reservation
                        </h3>


                        <p class="text-gray-600 text-sm leading-6">
                            Reserve your table in advance to enjoy 
                            a smooth dining experience with family and friends.
                        </p>


                    </div>

                </div>

                <!-- Service Card 5 -->
                <div class="swiper-slide">

                    <div class="border-2 border-orange-500 
                                rounded-[25px] 
                                p-6 
                                h-[260px]
                                bg-white
                                text-center
                                hover:shadow-xl
                                transition">


                        <i class="fa-solid fa-chair
                                text-black 
                                text-6xl 
                                mb-5">
                        </i>


                        <h3 class="text-2xl font-bold mb-3">
                            Table Reservation
                        </h3>


                        <p class="text-gray-600 text-sm leading-6">
                            Reserve your table in advance to enjoy 
                            a smooth dining experience with family and friends.
                        </p>


                    </div>

                </div>



            </div>


        </div>


    </div>

</section>

 
<script>

var swiper = new Swiper(".serviceSwiper", {

    slidesPerView: 4,

    spaceBetween: 25,


    loop:true,


    autoplay:{
        delay:5000,
        disableOnInteraction:false,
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


</script>   