<x-guest-layout>
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-blue-50 px-4">
        <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8 border border-blue-100 border-b-4 border-blue-500">

            <!-- Logo -->
            <div class="flex justify-center mb-8">
                <img src="{{ asset('images/KEMNAKER.png') }}" alt="Logo" class="h-28 w-auto">
            </div>

            <div class="text-center mb-6">
                <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                    Login
                </h1>
                <p class="text-md text-gray-600 mt-1">
                    Akses Logbook Bahan Kimia
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2"
                        type="email" name="email" :value="old('email')" required autofocus
                        placeholder="email@contoh.com" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2"
                        type="password" name="password" required autocomplete="current-password"
                        placeholder="••••••••" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <label for="remember_me" class="ml-2 text-sm text-gray-600">
                        {{ __('Ingat saya') }}
                    </label>
                </div>

                <!-- Login Button & Forgot Password -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-gray-500 hover:text-blue-600 underline">
                        Lupa password?
                    </a>
                    @endif

                    <button type="submit"
                        class="inline-flex items-center px-5 py-2 bg-blue-600 text-white text-md font-semibold rounded-lg shadow hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
                        {{ __('Login') }}
                    </button>
                </div>
            </form>

            <p class="mt-6 text-sm text-center text-gray-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">
                    Register
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>