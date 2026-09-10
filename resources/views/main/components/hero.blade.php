<!-- Hero Section -->
@forelse($herossections as $hero)

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center gx-5">

            <!-- Left Content -->
            <div class="col-lg-6 col-md-6 mb-5 mb-md-0 pe-lg-5">

                <small class="text-muted fw-semibold">
                    {{ $hero->sub_title }}
                </small>

                <h1 class="display-4 fw-bold mt-3">
                    {{ $hero->title_line_1 }}
                    <span class="text-warning">
                        {{ $hero->title_line_2 }}
                    </span>

                    {{ $hero->title_line_3 }}

                    <span class="text-warning">
                        {{ $hero->title_line_4 }}
                    </span>
                </h1>

                <p class="text-secondary mt-4 text-justify">
                    {{ $hero->description }}
                </p>


                <a href="{{ $hero->button_link }}" 
                   class="btn btn-warning btn-lg px-4 mt-3 rounded-pill text-white">

                    {{ $hero->button_text }}

                </a>

            </div>


            <!-- Right Image -->
            <div class="col-lg-6 col-md-6 text-center ps-lg-5">

                @if(!empty($hero->getImage()))

                    <div class="relative flex justify-center">
                        <img src="{{ $hero->getImage() }}"
                            alt="Hero Image"
                            class="relative z-10 w-[600px] h-[600px] object-contain"
                            data-aos="fade-in">
                    </div>

                @endif

            </div>

        </div>
    </div>
</section>


@empty

<p class="text-center">
    No Hero Section Found
</p>


@endforelse