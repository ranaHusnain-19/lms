<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--=============== FAVICON ===============-->
    <link rel="shortcut icon" href="{{ asset('frontend/img/lms-logo1.png') }}" type="image/x-icon">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- Load Tailwind CSS & JS --}}
</head>
<body class="flex items-center justify-center object-cover w-full h-auto min-h-screen bg-center bg-cover font-galano" style="background-image: url('{{ asset('frontend/img/sign-in.png') }}');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div> <!-- Overlay -->
    <div class="relative w-full max-w-sm px-8 py-10 shadow-2xl bg-blue-50 rounded-xl">
        <!-- Header -->
        <div class="mb-4 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Welcome Back</h1>
            <p class="text-sm text-gray-500">Please log in to your account</p>
            <p class="mt-1 text-sm text-gray-400">This portal is for accessing the Leads Management System.</p>
        </div>        

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm font-bold text-gray-700" />
                <x-text-input
                    id="email"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your email"
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm font-bold text-gray-700" />
                <x-text-input
                    id="password"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label for="remember_me" class="inline-flex items-center text-gray-600">
                    <input id="remember_me" type="checkbox" class="mr-2 accent-black" name="remember">
                    <span>{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Submit and Forgot Password -->
            <div class="flex flex-col items-center">
                <x-primary-button
                    class="justify-center w-full py-2 mb-2 font-semibold text-white transition-all duration-300 bg-black rounded-md hover:bg-blue-300 hover:text-black"
                >
                    {{ __('Log in') }}
                </x-primary-button>

                {{-- @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-slate-700 hover:underline">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif --}}
            </div>
        </form>
    </div>

</body>
</html>
