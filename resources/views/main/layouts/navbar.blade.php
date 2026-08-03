<div x-data="{ loginModal: false,activeForm: 'login', open: false}"> <!--login model-->
    <div x-data="{ open: false }">
        <nav class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">
                       
                    <!-- Logo -->
                    <div class="flex items-center">


                        <span class="ml-2 text-xl md:text-2xl font-bold text-orange-500">
                            Food
                        </span>

                        <span class="ml-1 text-xl md:text-2xl font-bold text-black">
                            Palace
                        </span>
                    </div>

                    <!-- Menu -->
                    @php
                        $active = 'bg-orange-600 text-white px-5 py-2 rounded-full !no-underline';
                        $inactive = 'text-black hover:text-orange-500 !no-underline transition duration-300';
                    @endphp

                    <ul class="hidden lg:flex items-center gap-8 font-medium">
                        <li>
                            <a href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') ? $active : $inactive }}">
                                Home
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('about') }}"
                            class="{{ request()->routeIs('about') ? $active : $inactive }}">
                                About
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('menu') }}"
                            class="{{ request()->routeIs('menu') ? $active : $inactive }}">
                                Menu
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('services') }}"
                            class="{{ request()->routeIs('services') ? $active : $inactive }}">
                                Services
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('contact') }}"
                            class="{{ request()->routeIs('contact') ? $active : $inactive }}">
                                Contact
                            </a>
                        </li>

                    </ul>
                    
                    <div class="hidden lg:flex items-center gap-5">
                        <!-- Cart -->
                        <!-- <a href="#" class="text-black hover:text-orange-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1 5h12m-9 0a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2"/>
                            </svg>
                        </a> -->

                        <!-- Search -->
                        <!-- <a href="#" class="text-black hover:text-orange-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                            </svg>
                        </a>
                     -->
                        <!-- login-->

                        <!-- <button
                            @click="loginModal = true; activeForm = 'login';"
                            class="flex items-center gap-2 bg-black text-white px-6 py-3 underline !rounded-full hover:bg-orange-600 transition">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-6 h-6 text-orange-500">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.964 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>

                            <span>Login / Sign Up</span>

                        </button> -->
                        <!-- @auth -->

                            <!-- Profile -->
                            <!-- <div class="flex items-center gap-3"> -->

                                <!-- <a href="{{ route('profile') }}"
                                class="flex items-center gap-2 bg-black text-white px-6 py-3 !rounded-full hover:bg-orange-600 transition">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-6 h-6 text-orange-500"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor">

                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/>

                                    </svg>

                                    <span>
                                        {{ auth()->user()->name }}
                                    </span>

                                </a> -->


                                <!-- Logout -->

                                <!-- <form action="{{ route('logout') }}" method="POST">

                                    @csrf

                                    <button
                                        class="text-red-500 hover:text-red-700">

                                        Logout

                                    </button>

                                </form>


                            </div>


                        @else -->


                            <!-- Login -->

                            <!-- <button
                                @click="loginModal = true; activeForm = 'login';"
                                class="flex items-center gap-2 bg-black text-white px-6 py-3 !rounded-full hover:bg-orange-600 transition">


                                <svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    class="w-6 h-6 text-orange-500">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.964 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>

                                </svg>


                                <span>
                                    Login / Sign Up
                                </span>


                            </button>


                        @endauth -->
@auth

    <!-- Profile Dropdown -->
    <div class="relative" x-data="{ profileOpen: false }">

        <button
            @click="profileOpen = !profileOpen"
            @click.outside="profileOpen = false"
            class="flex items-center gap-3 focus:outline-none">

            

                 <div class="w-12 h-12 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-lg uppercase">
                    {{ substr(auth()->user()->firstname, 0, 1) }}{{ substr(auth()->user()->lastname, 0, 1) }}
                </div>

            <div class="hidden md:block text-left">
                <h6 class="mb-0 text-sm font-semibold text-black leading-tight">
                    {{ auth()->user()->name }}
                </h6>
            </div>

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4 text-gray-500"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div
            x-show="profileOpen"
            x-transition
            class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-lg py-2 z-50">

            <a href="{{ route('profile') }}"
               class="block px-4 py-2 text-sm text-black hover:bg-orange-50 hover:text-orange-500 !no-underline">
                Profile
            </a>

            <a href="#"
               class="block px-4 py-2 text-sm text-black hover:bg-orange-50 hover:text-orange-500 !no-underline">
                Privacy Setting
            </a>

            <hr class="my-2 border-gray-200">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                    Logout
                </button>
            </form>
        </div>
    </div>

@else

    <!-- Login -->
    <button
        @click="loginModal = true; activeForm = 'login';"
        class="flex items-center gap-2 bg-black text-white px-6 py-3 !rounded-full hover:bg-orange-600 transition">

        <svg xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="w-6 h-6 text-orange-500">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.964 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>

        <span>Login / Sign Up</span>
    </button>

@endauth
                    </div>

                    <button
                        @click="open = !open"
                        class="lg:hidden">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-8 h-8"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"/>

                        </svg>

                    </button>



                    
                    
                </div>

            </div>
        </nav>

    <!-- Mobile Menu -->
        <div
            x-show="open"
            x-transition
            @click.outside="open = false"
            class="lg:hidden bg-white shadow-md">

            <ul class="flex flex-col p-6 space-y-5">

                <li><a href="{{ route('home') }}" class="text-black !no-underline">Home</a></li>

                <li><a href="{{ route('about') }}" class="text-black !no-underline">About</a></li>

                <li><a href="{{ route('menu') }}" class="text-black !no-underline">Menu</a></li>

                <li><a href="{{ route('services') }}" class="text-black !no-underline">Services</a></li>

                <li><a href="{{ route('contact') }}" class="text-black !no-underline">Contact</a></li> 
              
                <li>
                    <!-- <button
                        @click="loginModal = true; activeForm = 'login'; open = false;"
                        class="text-black w-full text-left">
                        Login / Sign Up
                    </button> -->
                  @auth

    <!-- Profile Dropdown -->
    <div class="relative" x-data="{ profileOpen: false }">

        <button
            @click="profileOpen = !profileOpen"
            @click.outside="profileOpen = false"
            class="flex items-center gap-3 focus:outline-none">

            

                 <div class="w-12 h-12 rounded-full bg-orange-500 text-white flex items-center justify-center font-bold text-lg uppercase">
                    {{ substr(auth()->user()->firstname, 0, 1) }}{{ substr(auth()->user()->lastname, 0, 1) }}
                </div>

            <div class="hidden md:block text-left">
                <h6 class="mb-0 text-sm font-semibold text-black leading-tight">
                    {{ auth()->user()->name }}
                </h6>
            </div>

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4 text-gray-500"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div
            x-show="profileOpen"
            x-transition
            class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-lg py-2 z-50">

            <a href="{{ route('profile') }}"
               class="block px-4 py-2 text-sm text-black hover:bg-orange-50 hover:text-orange-500 !no-underline">
                Profile
            </a>

            <a href="#"
               class="block px-4 py-2 text-sm text-black hover:bg-orange-50 hover:text-orange-500 !no-underline">
                Privacy Setting
            </a>

            <hr class="my-2 border-gray-200">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                    Logout
                </button>
            </form>
        </div>
    </div>

@else

    <!-- Login -->
    <button
        @click="loginModal = true; activeForm = 'login';"
        class="flex items-center gap-2 bg-black text-white px-6 py-3 !rounded-full hover:bg-orange-600 transition">

        <svg xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="w-6 h-6 text-orange-500">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.964 0a9 9 0 10-11.964 0m11.964 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>

        <span>Login / Sign Up</span>
    </button>

@endauth
                </li>
            </ul>    
              
        </div>

    <!-- login model -->
       <div
            x-show="loginModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">

            <div
                @click.outside="loginModal = false"
                :class="activeForm == 'forgot'
                    ? 'relative bg-white rounded-3xl shadow-2xl w-full max-w-md'
                    : 'relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto'">

                <!-- Close Button -->
                <button
                    @click="loginModal = false"
                    class="absolute top-4 right-4 text-3xl text-gray-600 hover:text-red-500 z-20">
                    &times;
                </button>

                <div x-show="activeForm == 'login'">
                    @include('auth.login')
                </div>

                <div x-show="activeForm == 'register'">
                    @include('auth.register')
                </div>

                <div x-show="activeForm == 'forgot'">
                    @include('auth.forgot-password')
                </div>


            </div>

        </div>
    </div>
</div>    