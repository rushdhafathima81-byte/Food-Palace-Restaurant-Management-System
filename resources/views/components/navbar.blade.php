<nav class="bg-white shadow-sm">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-center justify-between h-20">

            <!-- Logo -->
            <div class="flex items-center">

                <img src="{{ asset('dummy/logo.png') }}" class="w-12 h-12" alt="Logo">

                <span class="ml-3 text-2xl font-bold text-orange-500">Food</span>
                <span class="ml-3 text-2xl font-bold text-black-500">Palace</span>

            </div>

            <!-- Menu -->
            <ul class="hidden md:flex space-x-8 font-medium">

                <li>
                    <a href="/" class="{{ request()->is('/') ? 'bg-orange-600 text-white px-5 py-2 rounded-full !no-underline' : 'text-black hover:text-orange-500' }}">Home</a>
                </li>

                <li>
                    <a href="#" class="hover:text-orange-500">About</a>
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

            <!-- Button -->
            <a href="#"
               class="hidden md:block bg-orange-500 text-white px-6 py-3 rounded-full hover:bg-orange-600 transition">
                Login
            </a>

        </div>

    </div>
</nav>