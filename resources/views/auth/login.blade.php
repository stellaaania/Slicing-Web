<x-guest-layout>
    <div class="bg-white shadow-xl rounded-2xl w-full max-w-md p-8">
            
        <!-- Logo -->
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="mx-auto w-20 h-20 mb-3">

        <!-- Judul -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-purple-700">Selamat Datang 👋</h1>
                <p class="text-sm text-gray-500">Silakan login untuk melanjutkan</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-purple-700 font-semibold"/>
                    <x-text-input id="email"
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:ring-purple-500 focus:border-purple-500"
                        type="email" 
                        name="email" 
                        :value="old('email')" 
                        required 
                        autofocus 
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-purple-700 font-semibold"/>
                    <x-text-input id="password" 
                        class="block mt-1 w-full rounded-lg border-gray-300 focus:ring-purple-500 focus:border-purple-500"
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" 
                            class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500" 
                            name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Tombol Login -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-purple-600 hover:text-purple-800 font-medium" 
                           href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <x-primary-button 
                        class="ms-3 bg-purple-600 hover:bg-purple-700 focus:ring-purple-500 px-6 py-2 rounded-lg">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>

            <!-- Link Register -->
            <p class="text-center text-sm text-gray-600 mt-6">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-purple-600 hover:underline font-medium">Daftar</a>
            </p>
        </div>
    </div>
</x-guest-layout>