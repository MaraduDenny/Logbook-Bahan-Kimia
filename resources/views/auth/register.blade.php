<x-guest-layout>
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-100 via-white to-blue-50 px-4">
            <div class="w-full max-w-md bg-white shadow-lg rounded-2xl p-8 border border-blue-100 border-b-4 border-blue-500">

                {{-- Logo --}}
                <div class="flex justify-center mb-8">
                    <img src="{{ asset('images/KEMNAKER.png') }}" alt="Logo Kemnaker" class="h-28 w-auto">
                </div>

                <div class="text-center mb-6">
                    <h1 class="text-3xl font-extrabold text-blue-700 mb-2">
                        Register
                    </h1>
                    <p class="text-md text-gray-600 mt-1">
                        Buat akun baru untuk Logbook Bahan Kimia
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2" type="text" name="name" :value="old('name')"
                            required autofocus placeholder="Nama lengkap Anda" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2" type="email" name="email" :value="old('email')"
                            required placeholder="email@domain.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <x-input-label for="password" :value="__('Password')" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2" type="password" name="password" required
                            autocomplete="new-password" placeholder="••••••••" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 p-2" type="password"
                            name="password_confirmation" required placeholder="Ulangi password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a class="text-sm text-gray-500 hover:text-blue-600 underline" href="{{ route('login') }}">
                            Sudah punya akun?
                        </a>

                        <button type="submit"
                            class="inline-flex items-center px-5 py-2 bg-blue-600 text-white text-md font-semibold rounded-lg shadow hover:bg-blue-700 transition duration-300 transform hover:-translate-y-1">
                            {{ __('Register') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
</x-guest-layout>