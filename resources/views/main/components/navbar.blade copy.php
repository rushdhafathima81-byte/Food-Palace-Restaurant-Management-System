<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <div class="flex items-center">

                <img src="{{ asset('dummy/logo.png') }}" class="w-12 h-12" alt="Logo">

                <span class="ml-3 text-2xl font-bold text-orange-500">Food</span>
                <span class="ml-1 text-2xl font-bold text-black">Palace</span>

            </div>

            <!-- Menu -->
            <ul class="hidden md:flex space-x-8 font-medium">

                <li>
                    <a href="/" class="{{ request()->is('/') ? 'bg-orange-600 text-white px-5 py-2 rounded-full !no-underline' : 'text-black hover:text-orange-500' }}">Home</a>
                </li>

                <li>
                    <a href="/about" class="{{ request()->is('about') ? 'bg-orange-600 text-white px-5 py-2 rounded-full !no-underline' : 'text-black hover:text-orange-500' }}">About</a>
                </li>

                <li>
                    <a href="#" class="hover:text-orange-500">Menu</a>
                </li>

                <li>
                    <a href="#" class="hover:text-orange-500">Services</a>
                </li>

                <li>
                    <a href="#" class="hover:text-orange-500">Contact</a>
                </li>

            </ul>

            <!-- Search Icon -->
                <a href="#" class="text-gray-700 hover:text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                    </svg>
                </a>

                <!-- Cart Icon -->
                <a href="#" class="relative text-gray-700 hover:text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                        fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1 5h12m-9 0a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2"/>
                    </svg>
                </a>    



            <!-- Button -->
            <!-- <a href="#"
               class="hidden md:block bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600 transition">
                Login/Register
            </a> -->

            <a href="#"
                class="flex items-center gap-2 bg-black text-white px-5 py-2 rounded-full hover:bg-orange-600">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M5.121 17.804A9.001 9.001 0 1112 21a8.96 8.96 0 01-6.879-3.196zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>

                <span>Login / Register</span>
            </a>

        </div>

    </div>
</nav>