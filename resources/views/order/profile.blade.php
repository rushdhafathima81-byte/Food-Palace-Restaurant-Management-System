@extends('main.layouts.app')
@section('content')

<div class="min-h-screen bg-gray-50 flex items-center justify-center px-4 py-10">

    <div class="bg-white rounded-[2.5rem] shadow-xl w-full max-w-sm p-8 text-center">

        <!-- Profile Image -->
        <div class="w-40 h-40 mx-auto rounded-full overflow-hidden shadow-lg mb-6">
            <img 
                src="{{ asset('images/profile-placeholder.jpg') }}" 
                alt="Profile picture"
                class="w-full h-full object-cover">
        </div>

        <!-- Name -->
        <h1 class="text-4xl font-serif font-bold text-gray-900 mb-1">
            Hi Shalini
        </h1>

        <!-- Location -->
        <p class="text-xl text-gray-400 font-serif mb-8">
            New York
        </p>

        <!-- Menu Buttons -->
        <div class="space-y-4">

            <a href="#"
                class="flex items-center gap-4 bg-white border border-gray-200 rounded-full px-6 py-4 shadow-sm hover:shadow-md transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 12l9-9 9 9M4 10v10a1 1 0 001 1h4a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h4a1 1 0 001-1V10" />
                </svg>
                <span class="text-lg text-gray-800">My Account</span>
            </a>

            <a href="#"
                class="flex items-center gap-4 bg-white border border-gray-200 rounded-full px-6 py-4 shadow-sm hover:shadow-md transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-lg text-gray-800">My Orders</span>
            </a>

            <a href="#"
                class="flex items-center gap-4 bg-white border border-gray-200 rounded-full px-6 py-4 shadow-sm hover:shadow-md transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-900" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 1a5 5 0 00-5 5v3H6a2 2 0 00-2 2v9a2 2 0 002 2h12a2 2 0 002-2v-9a2 2 0 00-2-2h-1V6a5 5 0 00-5-5zm-3 8V6a3 3 0 116 0v3H9z"/>
                </svg>
                <span class="text-lg text-gray-800">Change Password</span>
            </a>

            <a href="#"
                class="flex items-center gap-4 bg-white border border-gray-200 rounded-full px-6 py-4 shadow-sm hover:shadow-md transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h5a2 2 0 012 2v1" />
                </svg>
                <span class="text-lg text-gray-800">Log Out</span>
            </a>

        </div>

    </div>

</div>

@endsection