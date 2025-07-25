@extends('frontend.layouts.main')
@section('main-content')

<main class="flex items-center justify-center py-40 bg-white sm:px-6 lg:px-8 font-galano">

    <div class="w-full max-w-sm px-8 py-10 border-2 shadow-2xl border-cyan-500 bg-blue-50 rounded-xl">
        <!-- Header -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Add New Realtor</h1>
            <p class="text-sm text-gray-500">Add a new realtor by filling in the information below</p>
        </div>

        <!-- Register Form -->
        <form method="POST" action="{{ route('admin.register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" class="text-sm font-bold text-gray-700" />
                <x-text-input
                    id="name"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Enter the name"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm font-bold text-gray-700" />
                <x-text-input
                    id="email"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="Enter the email"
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
                    autocomplete="new-password"
                    placeholder="Set a password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-bold text-gray-700" />
                <x-text-input
                    id="password_confirmation"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Confirm the password"
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Role Selection (New Field) -->
            <div>
                <x-input-label for="role" :value="__('User Role')" class="text-sm font-bold text-gray-700" />
                <select
                    id="role"
                    name="role"
                    class="block w-full px-3 py-2 mt-1 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent"
                    required
                >
                    <option value="">Select a role</option>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>Realtor</option>
                    {{-- <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator</option> --}}
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <!-- Footer -->
            <div class="flex flex-col items-center pt-2">
                <x-primary-button
                    class="justify-center w-full py-2 mb-2 font-semibold text-white transition-all duration-300 bg-black rounded-md hover:bg-amber-500 hover:text-black"
                >
                    {{ __('Create User') }}
                </x-primary-button>

                <a class="text-sm text-slate-800 hover:underline" href="{{ route('admin.dashboard') }}">
                    {{ __('Back to Dashboard') }}
                </a>
            </div>
        </form>
    </div>

</main>
@endsection
