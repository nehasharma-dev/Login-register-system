<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Elegant Jewelry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animate.css -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        html { scroll-behavior: smooth; }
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
            <a href="/dashboard" class="hover:text-indigo-400 transition">Dashboard</a>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="min-h-screen flex items-center justify-center text-center px-6">
    <div class="animate__animated animate__fadeInDown">
        <h2 class="text-5xl md:text-6xl font-extrabold mb-6">
            About <span class="text-indigo-400">Our Brand</span>
        </h2>
        <p class="text-gray-300 max-w-2xl mx-auto">
            Where elegance meets craftsmanship.  
            We create jewelry that tells your story.
        </p>
    </div>
</section>

<!-- OUR STORY -->
<section class="py-20 px-6">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center glass p-10 rounded-2xl shadow-2xl">

        <div class="animate__animated animate__fadeInLeft">
            <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338"
                 alt="Jewelry Craft"
                 class="rounded-2xl shadow-xl hover:scale-105 transition duration-500">
        </div>

        <div class="animate__animated animate__fadeInRight">
            <h3 class="text-3xl font-bold mb-4">Our Story</h3>
            <p class="text-gray-300 leading-relaxed">
                Founded with a passion for timeless beauty, Elegant Jewelry was created
                to offer minimal yet luxurious designs. Every piece is inspired by
                nature, elegance, and modern femininity.
                <br><br>
                We believe jewelry should not just accessorize — it should express
                confidence, individuality, and grace.
            </p>
        </div>

    </div>
</section>

<!-- MISSION & VISION -->
<section class="py-20 bg-black/30 px-6">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10">

        <div class="glass p-8 rounded-2xl shadow-xl animate__animated animate__fadeInUp">
            <h3 class="text-2xl font-bold mb-4">🌟 Our Mission</h3>
            <p class="text-gray-300">
                To create high-quality, elegant jewelry that empowers
                individuals and enhances their everyday style with sophistication.
            </p>
        </div>

        <div class="glass p-8 rounded-2xl shadow-xl animate__animated animate__fadeInUp">
            <h3 class="text-2xl font-bold mb-4">🚀 Our Vision</h3>
            <p class="text-gray-300">
                To become a globally recognized brand known for timeless
                craftsmanship, innovative design, and accessible luxury.
            </p>
        </div>

    </div>
</section>

<!-- TEAM SECTION -->
<section class="py-20 px-6">
    <div class="max-w-6xl mx-auto text-center">

        <h2 class="text-4xl font-bold mb-12 animate__animated animate__fadeInUp">
            Meet Our Team
        </h2>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="glass p-6 rounded-2xl shadow-xl hover:scale-105 transition duration-300 animate__animated animate__fadeInUp">
                <img src="https://randomuser.me/api/portraits/women/44.jpg"
                     class="w-28 h-28 mx-auto rounded-full mb-4 shadow-lg">
                <h4 class="font-semibold text-lg">Sophia Carter</h4>
                <p class="text-gray-400 text-sm">Founder & Designer</p>
            </div>

            <div class="glass p-6 rounded-2xl shadow-xl hover:scale-105 transition duration-300 animate__animated animate__fadeInUp">
                <img src="https://randomuser.me/api/portraits/men/32.jpg"
                     class="w-28 h-28 mx-auto rounded-full mb-4 shadow-lg">
                <h4 class="font-semibold text-lg">Daniel Smith</h4>
                <p class="text-gray-400 text-sm">Creative Director</p>
            </div>

            <div class="glass p-6 rounded-2xl shadow-xl hover:scale-105 transition duration-300 animate__animated animate__fadeInUp">
                <img src="https://randomuser.me/api/portraits/women/68.jpg"
                     class="w-28 h-28 mx-auto rounded-full mb-4 shadow-lg">
                <h4 class="font-semibold text-lg">Emma Johnson</h4>
                <p class="text-gray-400 text-sm">Marketing Lead</p>
            </div>

        </div>

    </div>
</section>

<!-- CALL TO ACTION -->
<section class="py-16 text-center px-6">
    <div class="glass max-w-4xl mx-auto p-10 rounded-2xl shadow-2xl animate__animated animate__zoomIn">
        <h2 class="text-3xl font-bold mb-4">Join Our Journey</h2>
        <p class="text-gray-300 mb-6">
            Discover elegance crafted with passion and designed to shine with you.
        </p>
        <a href="/"
           class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 transition transform duration-300">
            Explore Collection
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-6 text-gray-400 text-sm">
    © 2025 Elegant Jewelry. All rights reserved.
</footer>

</body>
</html>