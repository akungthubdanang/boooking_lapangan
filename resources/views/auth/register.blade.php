<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-green-400 via-green-500 to-emerald-600 dark:from-green-700 dark:via-emerald-800 dark:to-teal-900">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/90 backdrop-blur-sm shadow-2xl overflow-hidden sm:rounded-2xl dark:bg-gray-800/90">
            
            <div class="text-center mb-6">
                <div class="flex justify-center mb-4">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center text-4xl sm:text-5xl shadow-lg p-3 sm:p-4">
                        ⚽
                    </div>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-emerald-700 dark:text-emerald-300 tracking-tight">Daftar</h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2 text-sm sm:text-base">Buat akun baru untuk mulai booking</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="space-y-4">
                    <div>
                        <x-input-label for="name" :value="__('Nama Lengkap')" class="text-emerald-700 dark:text-emerald-300" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg border-emerald-300 dark:border-emerald-600 dark:bg-emerald-800 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-emerald-700 dark:text-emerald-300" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-emerald-300 dark:border-emerald-600 dark:bg-emerald-800 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-emerald-700 dark:text-emerald-300" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-emerald-300 dark:border-emerald-600 dark:bg-emerald-800 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600" type="password" name="password" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-emerald-700 dark:text-emerald-300" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-emerald-300 dark:border-emerald-600 dark:bg-emerald-800 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600" type="password" name="password_confirmation" required autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 space-y-4">
                    <a href="{{ url('/') }}" class="flex items-center justify-center gap-2 text-sm text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-200 py-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Kembali
                    </a>

                    <a class="block text-center text-sm text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-200 py-2" href="{{ route('login') }}">
                        {{ __('Sudah punya akun? Masuk') }}
                    </a>

                    <div class="pt-2">
                        <x-primary-button class="w-full justify-center py-3 rounded-lg font-semibold bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700">
                            {{ __('Daftar') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>