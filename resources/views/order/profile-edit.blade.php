@extends('main.layouts.app')

@section('content')

    <div class="bg-gray-100 min-h-screen py-12">

        <div class="max-w-4xl mx-auto px-5">


            <!-- Page Header -->

            <div class="mb-8">

                <h1 class="text-4xl font-bold text-gray-800">
                    Edit Profile
                </h1>

                <p class="text-gray-500 mt-2">
                    Update your personal information and profile details
                </p>

            </div>





            <!-- Main Card -->

            <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 p-10">



                @if(session('success'))

                    <div class="mb-6 bg-green-100 text-green-700 px-5 py-3 rounded-xl">

                        {{ session('success') }}

                    </div>

                @endif






                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">


                    @csrf
                    @method('PUT')







                    <!-- Profile Image -->


                    <div class="text-center">


                        <div class="relative inline-block">


                            <img src="{{ $user->profile_picture
        ? asset('storage/' . $user->profile_picture)
        : 'https://i.pravatar.cc/150?img=12' }}"
                                class="w-40 h-40 rounded-full object-cover border-4 border-orange-500 shadow-xl">





                            <label class="absolute bottom-2 right-2 
                            bg-orange-500 hover:bg-orange-600
                            text-white w-12 h-12 rounded-full
                            flex items-center justify-center
                            cursor-pointer shadow-lg transition">


                                <!-- Camera Icon (SVG) -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                    </path>
                                    <circle cx="12" cy="13" r="4"></circle>
                                </svg>


                                <input type="file" name="profile_picture" class="hidden">


                            </label>



                        </div>




                        <h3 class="text-xl font-bold mt-5">

                            {{ $user->firstname }} {{ $user->lastname }}

                        </h3>


                        <p class="text-gray-500">

                            Change your profile photo

                        </p>



                        @error('profile_picture')

                            <p class="text-red-500 text-sm mt-2">

                                {{ $message }}

                            </p>

                        @enderror


                    </div>








                    <!-- Form Fields -->


                    <div class="grid md:grid-cols-2 gap-6">





                        <div>

                            <label class="block font-semibold text-gray-700 mb-2">

                                First Name

                            </label>


                            <input type="text" name="firstname" value="{{ old('firstname', $user->firstname) }}" class="
                            w-full bg-gray-50
                            border border-gray-200
                            rounded-xl px-5 py-3
                            focus:bg-white
                            focus:ring-2
                            focus:ring-orange-400
                            outline-none
                            transition">




                            @error('firstname')

                                <p class="text-red-500 text-sm mt-1">
                                    {{ $message }}
                                </p>

                            @enderror


                        </div>






                        <div>

                            <label class="block font-semibold text-gray-700 mb-2">

                                Last Name

                            </label>


                            <input type="text" name="lastname" value="{{ old('lastname', $user->lastname) }}" class="
                            w-full bg-gray-50
                            border border-gray-200
                            rounded-xl px-5 py-3
                            focus:bg-white
                            focus:ring-2
                            focus:ring-orange-400
                            outline-none
                            transition">



                        </div>








                        <div>

                            <label class="block font-semibold text-gray-700 mb-2">

                                Phone Number

                            </label>


                            <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                class="
                            w-full bg-gray-50
                            border border-gray-200
                            rounded-xl px-5 py-3
                            focus:bg-white
                            focus:ring-2
                            focus:ring-orange-400
                            outline-none
                            transition">


                        </div>








                        <div>


                            <label class="block font-semibold text-gray-700 mb-2">

                                Gender

                            </label>



                            <select name="gender" class="
                            w-full bg-gray-50
                            border border-gray-200
                            rounded-xl px-5 py-3
                            focus:bg-white
                            focus:ring-2
                            focus:ring-orange-400
                            outline-none">


                                <option value="">
                                    Select Gender
                                </option>


                                <option value="Male" {{ old('gender', $user->gender) == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>


                                <option value="Female" {{ old('gender', $user->gender) == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>


                                <option value="Other" {{ old('gender', $user->gender) == 'Other' ? 'selected' : '' }}>
                                    Other
                                </option>


                            </select>


                        </div>







                        <div class="md:col-span-2">


                            <label class="block font-semibold text-gray-700 mb-2">

                                Address

                            </label>



                            <textarea name="address" rows="4" class="
                            w-full bg-gray-50
                            border border-gray-200
                            rounded-xl px-5 py-3
                            focus:bg-white
                            focus:ring-2
                            focus:ring-orange-400
                            outline-none
                            transition">{{ old('address', $user->address) }}</textarea>



                        </div>





                    </div>







                    <!-- Action Buttons -->


                    <div class="flex justify-end gap-4 border-t pt-8">



                        <a href="{{ route('profile') }}" class="
                        px-8 py-3
                        rounded-xl
                        border border-gray-300
                        text-gray-700
                        font-semibold
                        hover:bg-gray-100
                        transition">


                            Cancel


                        </a>







                        <button type="submit" class="
                        px-10 py-3
                        rounded-xl
                        bg-gradient-to-r
                        from-orange-500
                        to-orange-600
                        text-white
                        font-semibold
                        shadow-lg
                        shadow-orange-200
                        hover:scale-105
                        transition
                        inline-flex items-center justify-center">


                            <!-- Save Icon (SVG) -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                <polyline points="7 3 7 8 15 8"></polyline>
                            </svg>

                            Save Changes


                        </button>




                    </div>




                </form>




            </div>



        </div>


    </div>


@endsection