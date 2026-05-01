<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Elegant Jewelry Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animate.css -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        html {
            scroll-behavior: smooth;
        }
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-indigo-900 text-white">

<!-- NAVBAR -->
<nav class="fixed w-full z-50 bg-white/10 backdrop-blur-lg shadow-lg">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <h1 class="text-2xl font-bold tracking-wide animate__animated animate__fadeInLeft">
            ✨ Elegant Jewelry
        </h1>
        <div class="space-x-6">
            <a href="{{ route('home') }}" class="hover:text-indigo-400 transition">Home</a>
            <a href="{{ route('about') }}" class="hover:text-indigo-400 transition">About</a>
            <a href="{{ route('dashboard') }}" class="hover:text-indigo-400 transition">Dashboard</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section id="home" class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="animate__animated animate__fadeInDown">
        <h2 class="text-5xl md:text-6xl font-extrabold mb-6 leading-tight">
            Discover Timeless <span class="text-indigo-400">Elegance</span>
        </h2>
        <p class="text-gray-300 max-w-2xl mx-auto mb-8">
            Handcrafted jewelry designed to shine with your personality.
            Minimal. Elegant. Unforgettable.
        </p>
        <a href="#products"
           class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 transition transform duration-300">
            Shop Now
        </a>
    </div>
</section>

<!-- FEATURED PRODUCT -->
<section id="products" class="py-20 px-6">
    <div class="max-w-6xl mx-auto">

        <h2 class="text-4xl font-bold text-center mb-12 animate__animated animate__fadeInUp">
            🌿 Featured Product
        </h2>

        <div class="grid md:grid-cols-2 gap-10 items-center glass p-10 rounded-2xl shadow-2xl">

            <div class="animate__animated animate__fadeInLeft">
                <img src="https://images.unsplash.com/photo-1617038220319-276d3cfab638"
                     alt="Bracelet"
                     class="rounded-2xl shadow-xl hover:scale-105 transition duration-500">
            </div>

            <div class="animate__animated animate__fadeInRight">
                <h3 class="text-3xl font-bold mb-4">Silver Vine Leaf Bracelet</h3>
                <p class="text-gray-300 mb-6">
                    Inspired by nature, this delicate vine bracelet wraps gracefully
                    around your wrist, adding a soft shimmer and refined charm
                    to every outfit.
                </p>
                <p class="text-2xl font-semibold text-indigo-400 mb-6">$29.99</p>

                <button
                    class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition transform duration-300">
                    Add to Cart
                </button>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="py-20 bg-black/30 px-6">
    <div class="max-w-5xl mx-auto text-center animate__animated animate__fadeInUp">
        <h2 class="text-4xl font-bold mb-6">About Our Brand</h2>
        <p class="text-gray-300 leading-relaxed">
            We create jewelry that blends simplicity with sophistication.
            Each piece is carefully designed to reflect beauty, confidence,
            and timeless style. Our mission is to make luxury accessible
            while maintaining exceptional quality and elegance.
        </p>
    </div>
</section>

<!-- CALL TO ACTION -->
<section class="py-16 text-center px-6">
    <div class="glass max-w-4xl mx-auto p-10 rounded-2xl shadow-2xl animate__animated animate__zoomIn">
        <h2 class="text-3xl font-bold mb-4">Ready to Shine?</h2>
        <p class="text-gray-300 mb-6">Explore our exclusive collection and elevate your style today.</p>
        <a href="/dashboard"
           class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 transition transform duration-300">
            Go to Dashboard
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-6 text-gray-400 text-sm">
    © 2025 Elegant Jewelry. All rights reserved.
</footer>

</body>
</html>