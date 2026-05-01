<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professional Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animate CSS -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-indigo-900 via-purple-900 to-gray-900 min-h-screen text-white">

<!-- NAVBAR -->
<nav class="bg-white/10 backdrop-blur-lg shadow-lg p-4">
    <div class="max-w-7xl mx-auto flex justify-between items-center">

        <h1 class="text-2xl font-bold tracking-wide animate__animated animate__fadeInLeft">
            🚀 Admin Dashboard
        </h1>

        <div class="space-x-6 flex items-center">

            <a href="{{ route('home') }}" class="hover:text-indigo-400 transition">
                Home
            </a>

            <a href="{{ route('shop') }}" class="hover:text-indigo-400 transition">
                Products
            </a>

            <!-- LOGOUT BUTTON -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition transform hover:scale-105 shadow-lg">
                    Logout
                </button>
            </form>

        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="max-w-7xl mx-auto p-8">

    <!-- WELCOME SECTION -->
    <div class="glass rounded-2xl p-8 shadow-2xl mb-10 animate__animated animate__fadeInDown">
        <h2 class="text-3xl font-bold mb-2">
            Welcome Back 👋 {{ Auth::user()->name ?? '' }}
        </h2>
        <p class="text-gray-300">
            You're logged in successfully. Manage your products and monitor performance below.
        </p>
    </div>

    <!-- STATS CARDS -->
    <div class="grid md:grid-cols-3 gap-8 mb-12">

        <div class="glass p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
            <h3 class="text-lg text-gray-300">Total Products</h3>
            <p class="text-4xl font-bold mt-2">120</p>
        </div>

        <div class="glass p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
            <h3 class="text-lg text-gray-300">Orders</h3>
            <p class="text-4xl font-bold mt-2">540</p>
        </div>

        <div class="glass p-6 rounded-xl shadow-xl hover:scale-105 transition transform duration-300">
            <h3 class="text-lg text-gray-300">Revenue</h3>
            <p class="text-4xl font-bold mt-2">$12,430</p>
        </div>

    </div>

    <!-- ADD PRODUCT SECTION -->
    <div class="glass rounded-2xl p-10 shadow-2xl animate__animated animate__fadeInUp">
        <h2 class="text-2xl font-bold mb-6 border-b border-gray-600 pb-3">
            ➕ Add New Product
        </h2>

        <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block mb-2 text-gray-300">Product Name</label>
                <input type="text"
                       name="name"
                       required
                       class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                       placeholder="Enter product name">
            </div>

            <div>
                <label class="block mb-2 text-gray-300">Product Price</label>
                <input type="number"
                       name="price"
                       required
                       class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                       placeholder="Enter product price">
            </div>

            <div>
                <label class="block mb-2 text-gray-300">Product Description</label>
                <textarea rows="4"
                          name="description"
                          required
                          class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                          placeholder="Enter product description"></textarea>
            </div>

            <div>
                <label class="block mb-2 text-gray-300">Product Image</label>
                <input type="file"
                       name="image"
                       required
                       class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition">
            </div>

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition transform duration-300">
                Save Product
            </button>

        </form>
    </div>


</div>


<!-- FOOTER -->
<footer class="text-center py-6 text-gray-400 text-sm">
    © 2025 Professional Admin Dashboard. All rights reserved.
</footer>

</body>
</html>