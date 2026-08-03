<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-5">

    <div class="grid lg:grid-cols-4 gap-8">

        <!-- Sidebar -->
        <div class="bg-white rounded-xl shadow-lg p-6">

            <div class="text-center">

                <img src="https://i.pravatar.cc/150?img=12"
                    class="w-28 h-28 rounded-full mx-auto border-4 border-orange-500">

                <h2 class="text-2xl font-bold mt-4">
                    Fathima Rushdha
                </h2>

                <p class="text-gray-500">
                    Customer
                </p>

            </div>

            <hr class="my-6">

            <ul class="space-y-3">

                <li>
                    <a href="#" class="flex items-center gap-3 text-orange-500 font-semibold">
                        <i class="fa fa-user"></i>
                        My Profile
                    </a>
                </li>

                <li>
                    <a href="#" class="flex items-center gap-3 hover:text-orange-500">
                        <i class="fa fa-box"></i>
                        My Orders
                    </a>
                </li>

                <li>
                    <a href="#" class="flex items-center gap-3 hover:text-orange-500">
                        <i class="fa fa-cart-shopping"></i>
                        My Cart
                    </a>
                </li>

                <li>
                    <a href="#" class="flex items-center gap-3 hover:text-orange-500">
                        <i class="fa fa-location-dot"></i>
                        Address
                    </a>
                </li>

                <li>
                    <a href="#" class="flex items-center gap-3 hover:text-orange-500">
                        <i class="fa fa-lock"></i>
                        Change Password
                    </a>
                </li>

                <li>
                    <a href="#" class="flex items-center gap-3 text-red-500">
                        <i class="fa fa-right-from-bracket"></i>
                        Logout
                    </a>
                </li>

            </ul>

        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-8">

            <!-- Profile Card -->
            <div class="bg-white rounded-xl shadow-lg p-8">

                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-3xl font-bold">
                        Personal Information
                    </h2>

                    <button
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-lg">
                        Edit Profile
                    </button>

                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="text-gray-500">Full Name</label>

                        <p class="font-semibold text-lg">
                            Fathima Rushdha
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500">Email</label>

                        <p class="font-semibold text-lg">
                            fathima@gmail.com
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500">Phone</label>

                        <p class="font-semibold text-lg">
                            +94 77 1234567
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500">Gender</label>

                        <p class="font-semibold text-lg">
                            Female
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500">Address</label>

                        <p class="font-semibold text-lg">
                            Colombo, Sri Lanka
                        </p>

                    </div>

                    <div>

                        <label class="text-gray-500">Joined</label>

                        <p class="font-semibold text-lg">
                            10 January 2026
                        </p>

                    </div>

                </div>

            </div>

            <!-- Statistics -->
            <div class="grid md:grid-cols-4 gap-5">

                <div class="bg-white shadow-lg rounded-xl p-6 text-center">

                    <h2 class="text-4xl font-bold text-orange-500">
                        18
                    </h2>

                    <p class="text-gray-500">
                        Total Orders
                    </p>

                </div>

                <div class="bg-white shadow-lg rounded-xl p-6 text-center">

                    <h2 class="text-4xl font-bold text-yellow-500">
                        2
                    </h2>

                    <p class="text-gray-500">
                        Pending
                    </p>

                </div>

                <div class="bg-white shadow-lg rounded-xl p-6 text-center">

                    <h2 class="text-4xl font-bold text-green-500">
                        15
                    </h2>

                    <p class="text-gray-500">
                        Delivered
                    </p>

                </div>

                <div class="bg-white shadow-lg rounded-xl p-6 text-center">

                    <h2 class="text-4xl font-bold text-red-500">
                        1
                    </h2>

                    <p class="text-gray-500">
                        Cancelled
                    </p>

                </div>

            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-lg p-8">

                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-2xl font-bold">
                        Recent Orders
                    </h2>

                    <button class="text-orange-500 font-semibold">
                        View All
                    </button>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-orange-500 text-white">

                            <tr>

                                <th class="p-3">Order ID</th>
                                <th class="p-3">Item</th>
                                <th class="p-3">Price</th>
                                <th class="p-3">Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr class="border-b">

                                <td class="p-3">#1001</td>
                                <td class="p-3">Chicken Burger</td>
                                <td class="p-3">Rs.1200</td>
                                <td class="p-3">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        Delivered
                                    </span>
                                </td>

                            </tr>

                            <tr class="border-b">

                                <td class="p-3">#1002</td>
                                <td class="p-3">Pizza</td>
                                <td class="p-3">Rs.2400</td>
                                <td class="p-3">
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                                        Pending
                                    </span>
                                </td>

                            </tr>

                            <tr>

                                <td class="p-3">#1003</td>
                                <td class="p-3">Fried Rice</td>
                                <td class="p-3">Rs.1500</td>
                                <td class="p-3">
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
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

</body>
</html>