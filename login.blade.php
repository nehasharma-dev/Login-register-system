<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Elegant Jewelry</title>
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

<div class="w-full max-w-md p-8 glass rounded-2xl shadow-2xl animate__animated animate__fadeInDown">

    <!-- Logo / Title -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold mb-2">✨ Elegant Jewelry</h1>
        <p class="text-gray-300 text-sm">Sign in to your account</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 text-green-400 text-sm text-center">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email -->
        <div>
            <label class="block mb-2 text-gray-300">Email Address</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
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
                   placeholder="Enter your password">

            @error('password')
                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember + Forgot -->
        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center space-x-2">
                <input type="checkbox"
                       name="remember"
                       class="rounded bg-gray-800 border-gray-600 text-indigo-600 focus:ring-indigo-500">
                <span class="text-gray-300">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   class="text-indigo-400 hover:text-indigo-300 transition">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Login Button -->
        <button type="submit"
                class="w-full bg-indigo-600 hover:bg-indigo-700 py-3 rounded-lg font-semibold shadow-lg hover:scale-105 transition transform duration-300">
            Log In
        </button>

        <!-- Register Link -->
        @if (Route::has('register'))
        <p class="text-center text-sm text-gray-400 mt-4">
            Don’t have an account?
            <a href="{{ route('register') }}"
               class="text-indigo-400 hover:text-indigo-300 transition">
                Register
            </a>
        </p>
        @endif

    </form>

</div>

</body>
</html>