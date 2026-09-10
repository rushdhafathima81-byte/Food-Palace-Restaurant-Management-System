@extends('main.layouts.app')
@section('content')

{{-- HERO SECTION --}}
<section class="relative h-[380px] overflow-hidden">

    @forelse($contactlist as $cont)

        @if(!empty($cont->getImage()))
            <img
                src="{{ $cont->getImage() }}"
                alt="Contact Hero"
                class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 to-black/70"></div>
        @endif

        <div class="absolute inset-0 flex flex-col justify-center items-center text-white px-5 text-center">
            <h1 class="font-fresca text-5xl font-bold uppercase mb-4">
                {{ $cont->title }}
            </h1>
            <p class="font-frank text-lg text-gray-200 leading-8 max-w-2xl">
                {{ $cont->description }}
            </p>
        </div>

    @empty

        <div class="flex items-center justify-center h-full bg-gray-800">
            <p class="text-white text-xl">No records found</p>
        </div>

    @endforelse 

</section>

{{-- CONTACT CARDS --}}
<section class="-mt-20 relative z-10 px-4 pb-16">
    <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-2 shadow-2xl rounded-2xl overflow-hidden">

            {{-- LEFT PANEL --}}
            @forelse($contactlist as $cont)

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-10 flex flex-col justify-between">

                <div>
                    <h2 class="text-3xl font-bold mb-2">Get In Touch</h2>
                    <div class="w-12 h-1 bg-white/50 rounded-full mb-8"></div>

                    <div class="space-y-7">

                        {{-- Location --}}
                        <div class="flex items-start gap-4">
                            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
                                <i class="fa-solid fa-location-dot text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">{{ $cont->location }}</h3>
                                <p class="text-white/80 mt-1">
                                    {{ $cont->street }}
                                </p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="flex items-start gap-4">
                            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
                                <i class="fa-solid fa-phone text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">{{ $cont->call }}</h3>
                                <p class="text-white/80 mt-1">{{ $cont->mobilenum }}</p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="flex items-start gap-4">
                            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
                                <i class="fa-solid fa-envelope text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">{{ $cont->email }}</h3>
                                <p class="text-white/80 mt-1">{{ $cont->eadrress }}</p>
                            </div>
                        </div>

                        {{-- Working Hours --}}
                        <div class="flex items-start gap-4">
                            <div class="bg-white/20 p-3 rounded-xl flex-shrink-0">
                                <i class="fa-solid fa-clock text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg">Working Hours</h3>
                                <p class="text-white/80 mt-1 whitespace-pre-line">
                                    {{ trim($cont->working_hours) }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            @empty

            <div class="bg-orange-500 p-10 flex items-center justify-center">
                <p class="text-white text-xl">No contact info found.</p>
            </div>

            @endforelse 

            {{-- RIGHT PANEL — Form --}}
            <div class="bg-white p-10">

                <h2 class="text-3xl font-bold text-gray-800 mb-2">Send Us a Message</h2>
                <div class="w-12 h-1 bg-orange-500 rounded-full mb-8"></div>

                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700
                                px-4 py-3 rounded-xl mb-6 flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-green-500"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('send.contact_mail') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" placeholder="Your name"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       text-sm outline-none focus:ring-2 focus:ring-orange-400
                                       transition bg-gray-50">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <input type="email" name="email" placeholder="your@email.com"
                                class="w-full border border-gray-200 rounded-xl px-4 py-3
                                       text-sm outline-none focus:ring-2 focus:ring-orange-400
                                       transition bg-gray-50">
                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="subject" placeholder="How can we help?"
                            class="w-full border border-gray-200 rounded-xl px-4 py-3
                                   text-sm outline-none focus:ring-2 focus:ring-orange-400
                                   transition bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Message <span class="text-red-500">*</span>
                        </label>
                        <textarea name="message" rows="5" placeholder="Write your message here..."
                            class="w-full border border-gray-200 rounded-xl px-4 py-3
                                   text-sm outline-none resize-none focus:ring-2
                                   focus:ring-orange-400 transition bg-gray-50"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 active:scale-95
                               text-white font-bold px-10 py-3.5 rounded-xl
                               transition duration-300 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i>
                        Send Message
                    </button>

                </form>

            </div>

        </div>
    </div>
</section>

{{-- INFO CARDS --}}
<section class="max-w-6xl mx-auto px-4 mb-16">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

        <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 text-center">
            <div class="bg-orange-500 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-location-dot text-white text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Visit Us</h3>
            <p class="text-sm text-gray-500">{{ $cont->street }}</p>
        </div>

        <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 text-center">
            <div class="bg-orange-500 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-phone text-white text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Call Us</h3>
            <p class="text-sm text-gray-500">{{ $cont->mobilenum }}</p>
        </div>

        <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6 text-center">
            <div class="bg-orange-500 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-envelope text-white text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-1">Email Us</h3>
            <p class="text-sm text-gray-500">{{ $cont->eadrress }}</p>
        </div>

    </div>
</section>

{{-- GOOGLE MAP --}}
<section class="max-w-6xl mx-auto px-4 mb-20">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Find Us on the Map</h2>
        <div class="w-12 h-1 bg-orange-500 rounded-full mx-auto mt-3"></div>
    </div>
    <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-100">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18..."
            class="w-full h-[400px]"
            loading="lazy"
            allowfullscreen>
        </iframe>
    </div>
</section>

@endsection 