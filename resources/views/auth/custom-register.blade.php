<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <title>Register - MTZ Infotech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center px-4 bg-gradient-to-tr from-indigo-900 via-purple-900 to-pink-900" style="background-color: #0d3b66;">
    
    <div class="w-full max-w-sm sm:max-w-md bg-white dark:bg-gray-900 rounded-2xl shadow-xl px-6 py-10 animate-fadeIn">

        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/mtz.jpeg') }}" alt="MTZ Infotech Logo" class="w-16 h-16 rounded-full">
        </div>

        <!-- Header -->
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-indigo-900 dark:text-indigo-400"  style="border-color: #0d3b66;">Create Account</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400"  style="border-color: #0d3b66;">Register For Admin Dashboard</p>
        </div>

        <!-- Errors -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-400 text-red-700 px-4 py-2 rounded">
                <ul class="text-sm list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Registration Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4" novalidate>
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="John Doe"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white
                              dark:placeholder-gray-500 dark:border-gray-700"  style="border-color: #0d3b66;"/>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="admin@example.com"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white
                              dark:placeholder-gray-500 dark:border-gray-700"  style="border-color: #0d3b66;"/>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white
                              dark:placeholder-gray-500 dark:border-gray-700"  style="border-color: #0d3b66;"/>
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400
                              focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white
                              dark:placeholder-gray-500 dark:border-gray-700"  style="border-color: #0d3b66;"/>
            </div>

            <!-- Register Button -->
            <button type="submit"
                    class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg
                           shadow-sm transition duration-300">
                Register
            </button>
        </form>

        <!-- Login Redirect -->
        <p class="mt-4 text-center text-xs text-gray-600 dark:text-gray-400">
            Already have an account?
            <a href="{{ route('login') }}" class="text-indigo-500 hover:underline font-medium">Login here</a>
        </p>
    </div>

    <!-- Animation -->
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out forwards;
        }
        button {
            background-color: #0d3b66;
        }
    </style>
</body>
</html>
