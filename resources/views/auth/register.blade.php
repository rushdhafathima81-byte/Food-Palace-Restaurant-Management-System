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


            <!-- First Name -->
            <div>
                <label class="block mb-2 font-medium">
                    First Name
                </label>

                <input
                    type="text"
                    name="firstname"
                    value="{{ old('firstname') }}"
                    class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                    placeholder="Enter your first name">

                @error('firstname')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>


            <!-- Last Name -->
            <div>
                <label class="block mb-2 font-medium">
                    Last Name
                </label>

                <input
                    type="text"
                    name="lastname"
                    value="{{ old('lastname') }}"
                    class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                    placeholder="Enter your last name">

                @error('lastname')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>


            <!-- Email -->
            <div>
                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                    placeholder="Enter your email">

                @error('email')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <!-- Phone Number -->
    <div>
        <label class="block mb-2 font-medium">
             Phone Number
         </label>

         <input
             type="text"
             name="phone_number"
             value="{{ old('phone_number') }}"
            class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
             placeholder="Enter your phone number">

             @error('phone_number')
          <span class="text-red-500 text-sm">
            {{ $message }}
         </span>
              @enderror
             </div>


            <!-- Password -->
            <div>
                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border-b-2 border-gray-400 focus:border-orange-500 outline-none py-3 pl-4"
                    placeholder="Enter password">

                @error('password')
                    <span class="text-red-500 text-sm">
                        {{ $message }}
                    </span>
                @enderror
            </div>


            <!-- Confirm Password -->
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


            <!-- Submit -->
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