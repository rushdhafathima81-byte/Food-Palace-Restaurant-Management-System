<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-6">

        <div class="relative h-[500px] overflow-hidden rounded-[18px] shadow-lg">

            <!-- Google Map -->
            <iframe
                class="absolute inset-0 w-full h-full"
                src="https://maps.google.com/maps?q=Colombo&t=&z=15&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
            @forelse($contactlist as $cont)
            <!-- Orange Card -->
            <div
                
                class="absolute
                top-9
                left-6
                w-[300px]
                h-[400px]
                rounded-[12px]
                bg-[#F9A129]/90
                px-8
                py-10
                backdrop-blur-[2px]">

                <!-- Title -->
                <h2 class="text-white text-[19px] font-bold leading-tight">
                     {{ $cont->title }}
                </h2>

                <h3 class="text-black text-[18px] font-semibold mt-1">
                    {{ $cont->location }}
                </h3>

                <!-- Address -->
                <div class="mt-8 space-y-1">

                    <p class="text-white text-[15px] leading-4 font-medium">
                        {{ $cont->street }}
                    </p>

                    <p class="text-white text-[15px] leading-4 font-medium">
                        United Kingdom
                    </p>

                </div>

                <!-- Phone -->
                <div class="mt-3 space-y-1">

                    <p class="text-white text-[15px] leading-4font-semibold">
                        {{ $cont->call }}
                    </p>

                    <p class="text-black text-[18px] leading-4 font-extrabold mt-1">
                        {{ $cont->mobilenum }}
                    </p>

                </div>

                <!-- Website -->
                <div class="mt-3">

                    <p class="text-white text-[15px] leading-4 font-semibold">
                        {{ $cont->email }}
                    </p>

                    <p class="text-black text-[18px] font-extrabold mt-1 ">
                        {{ $cont->eadrress }}
                    </p>

                </div>

            </div>
@empty

<h2 class="text-center text-red-500 text-2xl">
    No records found
</h2>

@endforelse
        </div>

    </div>
</section>