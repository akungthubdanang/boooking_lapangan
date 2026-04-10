<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-green-200 via-emerald-200 to-teal-200">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/95 backdrop-blur shadow-xl overflow-hidden sm:rounded-2xl">
            <x-auth-session-status class="mb-4" :status="session('status')" />

                <div class="text-center mb-6">
                <div class="flex justify-center mb-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-green-400 to-emerald-500 rounded-2xl flex items-center justify-center text-4xl sm:text-5xl shadow-lg p-3 sm:p-4">
                        ⚽
                    </div>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-emerald-600 tracking-tight">Masuk</h1>
                <p class="text-gray-500 mt-2 text-sm sm:text-base">Silakan login untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-emerald-600" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-emerald-200 focus:border-emerald-400 focus:ring-emerald-300" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-emerald-600" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-emerald-200 focus:border-emerald-400 focus:ring-emerald-300" type="password" name="password" required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>
                </div>

                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-emerald-300 text-emerald-500 shadow-sm focus:ring-emerald-400" name="remember">
                        <span class="ms-2 text-sm text-emerald-600">Ingat saya</span>
                    </label>
                </div>

                <div class="mt-8 space-y-4">
                    <a href="{{ url('/') }}" class="flex items-center justify-center gap-2 text-sm text-emerald-500 hover:text-emerald-700 py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>

                    @if (Route::has('register'))
                        <a class="block text-center text-sm text-emerald-500 hover:text-emerald-700 py-2" href="{{ route('register') }}">
                            {{ __('Belum punya akun? Daftar') }}
                        </a>
                    @endif

                    <div class="pt-2">
                        <x-primary-button class="w-full justify-center py-3 rounded-lg font-semibold bg-emerald-500 hover:bg-emerald-600">
                            {{ __('Masuk') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>