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
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-orange-500 bg-orange-50 font-semibold transition">
                            <i class="fa fa-user w-5 text-center"></i>
                            My Profile
                        </a>
                    </li>

                    <li>
                        <a href="#"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-gray-600 hover:text-orange-500 hover:bg-orange-50 transition">
                            <i class="fa fa-box w-5 text-center"></i>
                            My Orders
                        </a>
                    </li>

                    <li>
                        <a href="#"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-gray-600 hover:text-orange-500 hover:bg-orange-50 transition">
                            <i class="fa fa-cart-shopping w-5 text-center"></i>
                            My Cart
                        </a>
                    </li>

                    <li>
                        <a href="#"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-gray-600 hover:text-orange-500 hover:bg-orange-50 transition">
                            <i class="fa fa-location-dot w-5 text-center"></i>
                            Address
                        </a>
                    </li>

                    <li>
                        <a href="#"
                           class="flex items-center gap-3 px-3 py-2 rounded-xl text-gray-600 hover:text-orange-500 hover:bg-orange-50 transition">
                            <i class="fa fa-lock w-5 text-center"></i>
                            Change Password
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button
                                class="flex items-center gap-3 w-full px-3 py-2 rounded-xl text-red-500 hover:text-red-700 hover:bg-red-50 font-semibold transition">
                                <i class="fa fa-right-from-bracket w-5 text-center"></i>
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
                <div class="bg-white rounded-2xl shadow-xl p-8">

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

                </div>

            </div>

        </div>

    </div>

</div>
@endsection