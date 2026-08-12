@extends('main.layouts.app')

@section('content')
@vite(['resources/css/app.css', 'resources/js/app.js'])
<div class="bg-gray-100 min-h-screen py-12">

    <div class="max-w-7xl mx-auto px-5">

        <!-- Dashboard Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800">Welcome, {{ $user->firstname }}!</h1>
            <p class="text-gray-500 mt-2">Manage your profile and account information</p>
        </div>

        <div class="grid lg:grid-cols-4 gap-8">

            <!-- Sidebar -->
            <div class="bg-white rounded-2xl shadow-xl p-6 h-fit sticky top-5">

                <div class="text-center">
                    <img
                        src="{{ $user->profile_picture
                            ? asset('storage/'.$user->profile_picture)
                            : 'https://i.pravatar.cc/150?img=12' }}"
                        alt="{{ $user->firstname }} {{ $user->lastname }}"
                        class="w-32 h-32 object-cover rounded-full mx-auto border-4 border-orange-500 shadow-lg">

                    <h2 class="text-2xl font-bold mt-5 text-gray-800">
                        {{ $user->firstname }} {{ $user->lastname }}
                    </h2>

                    <p class="text-gray-500">
                        {{ ucfirst($user->role ?? 'Customer') }}
                    </p>
                </div>

                <hr class="my-6 border-gray-100">

            <ul class="space-y-2">
    <li>
       

        <a href="{{ route('profile') }}"
        class="flex items-center gap-3 w-full px-3 py-2 rounded-xl font-semibold transition"
        style="color:#ef4444 !important; text-decoration:none !important;"onmouseover="this.style.color='#b91c1c'" onmouseout="this.style.color='#ef4444'">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path fill-rule="evenodd"
                    d="M12 2.25a4.5 4.5 0 00-2.962 7.926A7.501 7.501 0 004.5 17.25a.75.75 0 001.5 0 6 6 0 1112 0 .75.75 0 001.5 0 7.5 7.5 0 00-4.538-7.074A4.5 4.5 0 0012 2.25zm0 1.5a3 3 0 11-3 3 3 3 0 013-3z"
                    clip-rule="evenodd" />
            </svg>
            My Profile
        </a>


    </li>

    <li>
        <a href="#"
        class="flex items-center gap-3 w-full px-3 py-2 rounded-xl font-semibold transition"
        style="color:#ef4444 !important; text-decoration:none !important;" onmouseover="this.style.color='#b91c1c'" onmouseout="this.style.color='#ef4444'">
           <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path fill-rule="evenodd"
                    d="M7.5 6a4.5 4.5 0 019 0h1.794a1.5 1.5 0 011.489 1.278l.75 5.25A4.5 4.5 0 0116.08 17.25H7.92a4.5 4.5 0 01-4.453-4.722l.75-5.25A1.5 1.5 0 015.706 6H7.5zm1.5 0a3 3 0 116 0H9z"
                    clip-rule="evenodd" />
            </svg>
            My Orders
        </a>
    </li>

    <li>
        <a href="#"
        class="flex items-center gap-3 w-full px-3 py-2 rounded-xl font-semibold transition"
        style="color:#ef4444 !important; text-decoration:none !important;" onmouseover="this.style.color='#b91c1c'" onmouseout="this.style.color='#ef4444'">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path
                    d="M2.25 3a.75.75 0 000 1.5h1.386a.75.75 0 01.728.568l.548 2.192 1.316 8.1A2.25 2.25 0 008.442 17.25h8.808a2.25 2.25 0 002.214-1.89l.75-4.5A.75.75 0 0019.476 10.5H7.052l-.342-2.1h12.74a.75.75 0 000-1.5H6.75L6.33 3.818A2.25 2.25 0 003.636 3H2.25z" />
                <path
                    d="M8.25 19.5a1.5 1.5 0 100 3 1.5 1.5 0 000-3zm8.25 1.5a1.5 1.5 0 111.5 1.5 1.5 1.5 0 01-1.5-1.5z" />
            </svg>
            My Cart
        </a>
    </li>

    <li>
       <a href="#"
        class="flex items-center gap-3 w-full px-3 py-2 rounded-xl font-semibold transition"
        style="color:#ef4444 !important; text-decoration:none !important;" onmouseover="this.style.color='#b91c1c'" onmouseout="this.style.color='#ef4444'">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path fill-rule="evenodd"
                    d="M12 2.25a6.75 6.75 0 00-6.75 6.75c0 1.966.633 3.473 1.597 4.81.946 1.311 2.182 2.49 3.378 3.604l.045.042c.827.773 1.617 1.512 2.231 2.246a.75.75 0 001.148 0c.614-.734 1.404-1.473 2.231-2.246l.045-.042c1.196-1.114 2.432-2.293 3.378-3.604.964-1.337 1.597-2.844 1.597-4.81A6.75 6.75 0 0012 2.25zm0 4.5a2.25 2.25 0 100 4.5 2.25 2.25 0 000-4.5z"
                    clip-rule="evenodd" />
            </svg>
            Address
        </a>
    </li>

    <li>
        <!-- <a href="#"
           class="flex items-center gap-3 px-3 py-2 rounded-xl text-red-500 hover:text-red-700 hover:bg-red-50 font-semibold transition no-underline">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                <path fill-rule="evenodd" d="M12 1.5a5.25 5.25 0 00-5.25 5.25v3a3 3 0 00-3 3v6.75a3 3 0 003 3h10.5a3 3 0 003-3v-6.75a3 3 0 00-3-3v-3c0-2.9-2.35-5.25-5.25-5.25zm3.75 8.25v-3a3.75 3.75 0 10-7.5 0v3h7.5z" clip-rule="evenodd" />
            </svg>
            Change Password
        </a> -->
        <a href="#"
        class="flex items-center gap-3 w-full px-3 py-2 rounded-xl font-semibold transition"
        style="color:#ef4444 !important; text-decoration:none !important;"onmouseover="this.style.color='#b91c1c'" onmouseout="this.style.color='#ef4444'">
            <svg xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                class="w-5 h-5">
                <path fill-rule="evenodd"
                    d="M12 1.5a4.5 4.5 0 00-4.5 4.5v3h-.75A2.25 2.25 0 004.5 11.25v7.5A2.25 2.25 0 006.75 21h10.5A2.25 2.25 0 0019.5 18.75v-7.5A2.25 2.25 0 0017.25 9h-.75v-3A4.5 4.5 0 0012 1.5zm-3 7.5v-3a3 3 0 116 0v3h-6z"
                    clip-rule="evenodd" />
            </svg>
            Change Password
        </a>
    </li>

    <li>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="flex items-center gap-3 w-full px-3 py-2 rounded-xl text-red-500 hover:text-red-700 hover:bg-red-50 font-semibold transition border-0 bg-transparent text-left">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 006 5.25v13.5a1.5 1.5 0 001.5 1.5h6a1.5 1.5 0 001.5-1.5V15a.75.75 0 011.5 0v3.75a3 3 0 01-3 3h-6a3 3 0 01-3-3V5.25a3 3 0 013-3h6a3 3 0 013 3V9A.75.75 0 0115 9V5.25a1.5 1.5 0 00-1.5-1.5h-6zm10.72 4.72a.75.75 0 011.06 0l3 3a.75.75 0 010 1.06l-3 3a.75.75 0 11-1.06-1.06l1.72-1.72H9a.75.75 0 010-1.5h10.94l-1.72-1.72a.75.75 0 010-1.06z" clip-rule="evenodd" />
                </svg>
                Logout
            </button>
        </form>
    </li>
</ul>
            </div>

            <!-- Main Content -->
            <div class="lg:col-span-3 space-y-8">

                <!-- Personal Information -->
                <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">

                    <div class="flex justify-between items-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800">Personal Information</h2>

                        <a href="{{ route('profile.edit') }}"
                           class="bg-orange-500 hover:bg-orange-600 transition text-white px-6 py-3 rounded-xl shadow-md font-medium">
                            Edit Profile
                        </a>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-gray-500 text-sm">Full Name</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->firstname }} {{ $user->lastname }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Email</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->email }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Phone</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->phone_number ?? '+94 77 1234567' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Gender</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->gender ?? 'Not Added' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Address</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->address ?? 'Not Added' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Joined</p>
                            <p class="font-semibold text-lg text-gray-800">
                                {{ $user->created_at
                                    ? $user->created_at->format('d F Y')
                                    : '-' }}
                            </p>
                        </div>

                    </div>

                </div>

                <!-- Statistics -->
                <div class="grid md:grid-cols-4 gap-5">

                    <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:-translate-y-1 hover:shadow-xl transition duration-200">
                        <h2 class="text-4xl font-bold text-orange-500">18</h2>
                        <p class="text-gray-500 mt-1">Total Orders</p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:-translate-y-1 hover:shadow-xl transition duration-200">
                        <h2 class="text-4xl font-bold text-yellow-500">2</h2>
                        <p class="text-gray-500 mt-1">Pending</p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:-translate-y-1 hover:shadow-xl transition duration-200">
                        <h2 class="text-4xl font-bold text-green-500">15</h2>
                        <p class="text-gray-500 mt-1">Delivered</p>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:-translate-y-1 hover:shadow-xl transition duration-200">
                        <h2 class="text-4xl font-bold text-red-500">1</h2>
                        <p class="text-gray-500 mt-1">Cancelled</p>
                    </div>

                </div>

                <!-- Recent Orders -->
                <!-- <div class="bg-white rounded-2xl shadow-xl p-8">

                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Recent Orders</h2>
                        <a href="#" class="text-orange-500 font-semibold hover:text-orange-600 transition text-sm">
                            View All
                        </a>
                    </div>

                    <div class="overflow-x-auto rounded-xl border border-gray-100">
                        <table class="w-full text-sm md:text-base">

                            <thead class="bg-orange-500 text-white">
                                <tr>
                                    <th class="p-4 text-left">Order ID</th>
                                    <th class="p-4 text-left">Item</th>
                                    <th class="p-4 text-left">Price</th>
                                    <th class="p-4 text-left">Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4 font-medium text-gray-700">#1001</td>
                                    <td class="p-4">Chicken Burger</td>
                                    <td class="p-4">Rs.1200</td>
                                    <td class="p-4">
                                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Delivered
                                        </span>
                                    </td>
                                </tr>

                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="p-4 font-medium text-gray-700">#1002</td>
                                    <td class="p-4">Pizza</td>
                                    <td class="p-4">Rs.2400</td>
                                    <td class="p-4">
                                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Pending
                                        </span>
                                    </td>
                                </tr>

                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 font-medium text-gray-700">#1003</td>
                                    <td class="p-4">Fried Rice</td>
                                    <td class="p-4">Rs.1500</td>
                                    <td class="p-4">
                                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                            Cancelled
                                        </span>
                                    </td>
                                </tr>

                            </tbody>

                        </table>
                    </div>

                </div> -->

            </div>

        </div>

    </div>

</div>
@endsection