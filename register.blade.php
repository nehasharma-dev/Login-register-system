<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Elegant Jewelry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Animate.css -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        .glass {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-purple-900 to-indigo-900 text-white">

<div class="w-full max-w-md p-8 glass rounded-2xl shadow-2xl animate__animated animate__fadeInUp">

    <!-- Title -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold mb-2">✨ Create Account</h1>
        <p class="text-gray-300 text-sm">Join Elegant Jewelry today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label class="block mb-2 text-gray-300">Full Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required autofocus
                   class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                   placeholder="Enter your full name">

            @error('name')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label class="block mb-2 text-gray-300">Email Address</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                   placeholder="Enter your email">

            @error('email')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label class="block mb-2 text-gray-300">Password</label>
            <input type="password"
                   name="password"
                   required
                   class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                   placeholder="Create a password">

            @error('password')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="block mb-2 text-gray-300">Confirm Password</label>
            <input type="password"
                   name="password_confirmation"
                   required
                   class="w-full p-3 rounded-lg bg-gray-800 border border-gray-600 focus:ring-2 focus:ring-indigo-500 outline-none transition"
                   placeholder="Confirm your password">

            @error('password_confirmation')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Register Button -->
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition transform duration-300">
            Register
        </button>

        <!-- Login Link -->
        <p class="text-center text-sm text-gray-400 mt-4">
            Already registered?
            <a href="{{ route('login') }}"
               class="text-indigo-400 hover:text-indigo-300 transition">
                Login here
            </a>
        </p>

    </form>

</div>

</body>
</html> 