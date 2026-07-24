
@extends('main.layouts.app')
@section('content')
<section class="relative h-[320px]">

@forelse($contactlist as $cont)
    <!-- <img src="{{ asset('dummy/foodbanner.jpg') }}"
         class="w-full h-full object-cover">

    <div class="absolute inset-0 bg-black/50"></div>

    <div class="absolute inset-0 flex flex-col justify-center items-center text-white px-5"> -->

            @if(!empty($cont->getImage()))
                <img src="{{ $cont->getImage() }}"
                    alt="About Image"
                    class="w-full h-full object-cover"
                    data-aos="fade-in">

                <div class="absolute inset-0 bg-black/50"></div>

                
           @endif

        <!-- <h1 class="text-4xl font-bold uppercase">
            Contact Us
        </h1> -->
        <!-- <h2 class="font-fresca text-4xl font-bold">
            Contact Us
        </h2> -->
    <div class="absolute inset-0 flex flex-col justify-center items-center text-white px-5">
        <h1 class="font-fresca text-4xl font-bold uppercase">
            {{ $cont->title }}
        </h1>

        <!-- <p class="mt-4 max-w-3xl text-center text-sm md:text-base">
            Have a question, reservation, or feedback? We'd love to hear from you.
            Contact Food Palace using the information below or send us a message.
        </p> -->
        <p class="font-frank text-lg text-gray-200 leading-8 mt-4 max-w-3xl text-center">
           {{ $cont->description }}
        </p>

    </div>

</section>


<!-- Contact Box -->
<section class="-mt-16 relative z-10">

        <div class="max-w-6xl mx-auto grid md:grid-cols-2 shadow-xl rounded-lg overflow-hidden">

            <!-- Left Card -->
            <div class="bg-orange-500 text-white p-6">

                <h2 class="text-3xl font-bold mb-8">
                    GET IN TOUCH
                </h2>
        <div class="space-y4">

    <!-- Office -->
        <div class="flex items-start gap-4">
            <i class="fa-solid fa-location-dot text-2xl mt-1"></i>

            <div>
                <h3 class="font-bold text-lg">{{ $cont->location }}</h3>

                <p class="mt-2">
                    {{ $cont->street }}<br>
                    Colombo, Sri Lanka
                </p>
            </div>
        </div>

    <!-- Phone -->
        <div class="flex items-start gap-4">
            <i class="fa-solid fa-phone text-2xl mt-1"></i>

            <div>
                <h3 class="font-bold text-lg">{{ $cont->call }}</h3>

                <p class="mt-2">
                  {{ $cont->mobilenum }}
                </p>
            </div>
        </div>

    <!-- Email -->
        <div class="flex items-start gap-4">
            <i class="fa-solid fa-envelope text-2xl mt-1"></i>

            <div>
                <h3 class="font-bold text-lg">{{ $cont->email }}</h3>

                <p class="mt-2">
                    {{ $cont->eadrress }}
                </p>
            </div>
        </div>

        </div>

        <!-- <div class="flex gap-5 mt-10 text-2xl">

            <i class="fa-brands fa-facebook"></i>
            <i class="fa-brands fa-instagram"></i>
            <i class="fa-brands fa-whatsapp"></i>
            <i class="fa-brands fa-twitter"></i>

        </div> -->

        <div class="flex items-center gap-6 mt-10">

                    <a href="https://www.facebook.com" target="_blank"
                    class="text-white hover:text-gray-200 transition">
                        <i class="fa-brands fa-facebook-f text-xl"></i>
                    </a>

                    <a href="https://www.instagram.com" target="_blank"
                    class="text-white hover:text-gray-200 transition">
                        <i class="fa-brands fa-instagram text-xl"></i>
                    </a>

                    <a href="https://wa.me/94771234567" target="_blank"
                    class="text-white hover:text-gray-200 transition">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                    </a>

                    <a href="https://twitter.com" target="_blank"
                    class="text-white hover:text-gray-200 transition">
                        <i class="fa-brands fa
                        -twitter text-xl"></i>
                    </a>

        </div>

    </div>

@empty

<h2 class="text-center text-red-500 text-2xl">
    No records found
</h2>

@endforelse
    <!-- Right Card -->
    <div class="bg-white p-8">

        <h2 class="text-3xl font-bold text-orange-500 mb-8">
            SEND US MESSAGE
        </h2>

        <!-- <form class="space-y-5">

            <input
                type="text"
                placeholder="Full Name"
                class="w-full border rounded px-4 py-3">

            <input
                type="email"
                placeholder="Email"
                class="w-full border rounded px-4 py-3">

            <input
                type="text"
                placeholder="Subject"
                class="w-full border rounded px-4 py-3">

            <textarea
                rows="5"
                placeholder="Message"
                class="w-full border rounded px-4 py-3"></textarea>

            <button
                class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-3 rounded">
                Send Now
            </button>

        </form> -->

        <!-- <form class="space-y-5 font-port">

                <input
                    type="text"
                    placeholder="Full Name"
                    class="w-full border rounded px-4 py-3">

                <input
                    type="email"
                    placeholder="Email"
                    class="w-full border rounded px-4 py-3">

                <input
                    type="text"
                    placeholder="Subject"
                    class="w-full border rounded px-4 py-3">

                <textarea
                    rows="5"
                    placeholder="Message"
                    class="w-full border rounded px-4 py-3"></textarea>

                <button
                    class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-3 rounded">
                    Send Now
                </button>

        </form> -->

        <!-- <form class="space-y-5 font-port">

    <div>
        <label class="block mb-2 text-gray-700">
            Full Name
        </label>
        <input
            type="text"
            placeholder="Enter your name"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">
            Email
        </label>
        <input
            type="email"
            placeholder="Enter your email"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">
            Subject
        </label>
        <input
            type="text"
            placeholder="Enter subject"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">
            Message
        </label>
        <textarea
            rows="5"
            placeholder="Enter your message"
            class="w-full border rounded px-4 py-3"></textarea>
    </div>

    <button
        class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-3 rounded">
        Send Now
    </button>

</form> -->

<form action="{{ route('send.contact_mail') }}" method="POST" class="space-y-5 font-port">
    @csrf

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div>
        <label class="block mb-2 text-gray-700">Full Name</label>
        <input
            type="text"
            name="name"
            placeholder="Enter your name"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">Email</label>
        <input
            type="email"
            name="email"
            placeholder="Enter your email"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">Subject</label>
        <input
            type="text"
            name="subject"
            placeholder="Enter subject"
            class="w-full border rounded px-4 py-3">
    </div>

    <div>
        <label class="block mb-2 text-gray-700">Message</label>
        <textarea
            name="message"
            rows="5"
            placeholder="Enter your message"
            class="w-full border rounded px-4 py-3"></textarea>
    </div>

    <button
        type="submit"
        class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-3 rounded">
        Send Now
    </button>
</form>

    </div>

</div>

</section>


<!-- Google Map -->
<section class="max-w-6xl mx-auto mt-10 mb-16">

<iframe
    src="https://www.google.com/maps/embed?pb=!1m18..."
    class="w-full h-[350px] rounded-lg shadow-lg"
    loading="lazy">
</iframe>

</section>
@endsection()