<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Panel Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @vite('resources/css/app.css') {{-- Your CSS import method --}}
</head>
<body
  class="min-h-screen flex items-center justify-center"
  style="background: linear-gradient(135deg, #0d3b66 0%, #145374 50%, #1e90ff 100%);"
>
    <div
      class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 w-full max-w-md flex flex-col"
      style="min-height: 550px;"
    >
        <!-- Logo & Heading -->
        <div class="text-center mb-6">
            <a href="/">
                <img src="{{ asset('images/mtz.jpeg') }}" class="w-20 mx-auto" alt="MTZInfotech Logo" />
            </a>
            <h2 class="text-2xl font-extrabold text-gray-800 dark:text-white mt-4">
                Admin Panel Login
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Welcome back! Please enter your credentials.
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="flex flex-col flex-grow justify-between">
            @csrf

            <div class="px-2">
                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between mb-6">
                    <label for="remember_me" class="flex items-center">
                        <input
                            id="remember_me"
                            name="remember"
                            type="checkbox"
                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500"
                        />
                        <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            class="text-sm text-indigo-600 hover:underline dark:text-indigo-400"
                            href="{{ route('password.request') }}"
                        >
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-primary-button class="w-full justify-center">{{ __('Log in') }}</x-primary-button>
                </div>
            </div>
        </form>

        <!-- Register Link -->
        <div class="text-center mt-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Don’t have an account?
                <a href="{{ route('register') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">
                    Register here
                </a>
            </p>
        </div>
    </div>
</body>
</html>
