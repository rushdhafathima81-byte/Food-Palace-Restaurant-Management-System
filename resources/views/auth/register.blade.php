        <div class="grid grid-cols-1 lg:grid-cols-2">

            <!-- Left Image -->
            <div class="p-6">

                <img
                    src="{{ asset('dummy/login-food.jpg') }}"
                    alt="Food Palace"
                    class="w-full h-full object-cover rounded-3xl">

            </div>

            <!-- Right Side -->
            <div class="flex flex-col justify-center p-10">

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

                <h2 class="text-4xl font-bold mb-10">
                    Welcome to Food Palace        
                        
                </h2>

                <form action="{{ route('register.store') }}" method="POST" class="space-y-8">

                    @csrf

                    <div>
                        <label class="block mb-2 font-medium">
                            User Name 
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                            placeholder="Enter your name">
                    </div>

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
                            class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                            placeholder="Enter password">
                    </div>

                    <div>
                        <label class="block mb-2 font-medium">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                            placeholder="Confirm password">
                    </div>

                    
                    <div class="flex justify-end">

                        <button
                            type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white text-xl font-bold px-10 py-3 !rounded-full transition">

                            OK
                        </button>    
                    </div>

                </form>

            </div>

        </div>
