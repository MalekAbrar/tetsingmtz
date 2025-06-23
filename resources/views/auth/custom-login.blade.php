<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <title>Admin Login - MTZ Infotech</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-indigo-900 via-purple-900 to-pink-900" style="background-color: #0d3b66;">
    
    <!-- Login Card -->
     <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xl w-full max-w-sm sm:max-w-md px-6 py-10 animate-fadeIn">

        
        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/mtz.jpeg') }}" alt="MTZ Infotech Logo" class="w-16 h-16 mx-auto mb-2">
        </div>

        <!-- Heading -->
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-indigo-900 dark:text-indigo-400">Admin Login</h1>
            <p class="text-sm text-gray-600 dark:text-gray-400">Login For Admin Dashboard</p>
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

        @if(session('status'))
            <div class="mb-4 bg-yellow-50 border border-yellow-400 text-yellow-700 px-4 py-2 rounded">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="admin@example.com"
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500"
                    style="border-color: #0d3b66;"
                />
            </div>

            <!-- Password -->
            <div class="relative">
                <label for="password" class="block mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500"
                    style="border-color: #0d3b66;"
                />
                <button
                    type="button"
                    id="togglePassword"
                    class="absolute right-3 top-9 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-sm"
                >
                    👁️
                </button>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded shadow-sm transition duration-300"
            >
                Sign In
            </button>
        </form>

        <!-- Footer -->
        <p class="mt-4 text-center text-xs text-gray-600 dark:text-gray-400">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-indigo-500 hover:underline font-medium">Register</a>
        </p>
    </div>

    <!-- Password Toggle -->
    <script>
        const togglePassword = document.getElementById("togglePassword");
        const password = document.getElementById("password");

        togglePassword.addEventListener("click", () => {
            const type = password.type === "password" ? "text" : "password";
            password.type = type;
            togglePassword.textContent = type === "password" ? "👁️" : "🙈";
        });
    </script>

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
