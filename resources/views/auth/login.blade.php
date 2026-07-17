    <div class="grid grid-cols-1 lg:grid-cols-2">

        <!-- Left Image -->
        <div class="p-6">

            <img
                src="{{ asset('dummy/login-food.jpg') }}"
                alt="Food Palace"
                class="w-full h-[500px] object-cover rounded-3xl">

        </div>

        <!-- Right Side -->
        <div class="flex flex-col justify-center p-8">

            <!-- Buttons -->
            <div class="flex gap-6 mb-5">
                <button
                    type="button"
                    @click="activeForm='login'"
                    class="bg-orange-500 text-white px-8 py-3 !rounded-full">
                    Login
                </button>

                <button
                    type="button"
                    @click="activeForm='register'"
                    class="bg-orange-500 text-white px-8 py-3 !rounded-full">
                    Register
                </button>

            </div>

            <h2 class="text-3xl font-bold mb-6">
                Welcome to Food Palace        
                    
            </h2>

            <form action="{{ route('auth.login') }}" method="POST" class="space-y-8">

                @csrf
                @include('message')

                <div>
                    <label class="block mb-2 font-medium">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                        placeholder="Enter your email">
                </div>

                <div>
                    <label class="block mb-2 font-medium">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-2 pl-2"
                        placeholder="Enter password">
                </div>

                <div>
                    <button
                        type="button"
                        @click="activeForm='forgot'"
                        class="text-orange-500 hover:underline">
                        Forgot Password?
                    </button>
                </div>

                <div class="flex justify-end">

                    <button
                        type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white text-xl font-bold px-10 py-2 !rounded-full transition">

                        OK

                    </button>
                    
                </div>
                @error('email')
                    <div class="text-red-500 ">
                        {{ $message }}
                    </div>
                    
                @enderror

            </form>

        </div>

    </div>

           