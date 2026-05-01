<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management System</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animate CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

</head>

<body class="bg-gradient-to-br from-indigo-600 to-purple-700 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="flex justify-between items-center p-6 text-white">
        <div class="flex items-center gap-3 animate__animated animate__fadeInLeft">
            <div class="bg-white text-indigo-600 font-bold text-xl px-3 py-1 rounded-lg shadow-lg">
                PMS
            </div>
            <h1 class="text-2xl font-semibold">Product Management</h1>
        </div>

        <div class="space-x-4 animate__animated animate__fadeInRight">
            <a href="{{ route('login') }}"
                class="bg-white text-indigo-600 px-4 py-2 rounded-lg shadow hover:bg-gray-100 transition">
                Login
            </a>
            <a href="{{ route('register') }}"
                class="border border-white px-4 py-2 rounded-lg hover:bg-white hover:text-indigo-600 transition">
                Register
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="flex flex-col items-center justify-center flex-grow text-center text-white px-6">

        <h2 class="text-5xl font-bold mb-6 animate__animated animate__fadeInDown">
            Manage Your Products Easily 🚀
        </h2>

        <p class="text-lg mb-8 max-w-2xl animate__animated animate__fadeInUp">
            A powerful and simple Product Management System to manage inventory,
            track stock, organize categories and grow your business efficiently.
        </p>

        <div class="space-x-4 animate__animated animate__zoomIn">
            <a href="{{ route('register') }}"
                class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition transform">
                Get Started
            </a>

            <a href="{{ route('login') }}"
                class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-600 transition transform hover:scale-105">
                Login
            </a>
        </div>

    </div>

    <!-- Footer -->
    <footer class="text-center text-white p-4 bg-black bg-opacity-20">
        © {{ date('Y') }} Product Management System | All Rights Reserved
    </footer>

</body>
</html>