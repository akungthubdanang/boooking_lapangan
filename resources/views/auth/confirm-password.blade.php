<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-green-400 via-green-500 to-emerald-600 dark:from-green-700 dark:via-emerald-800 dark:to-teal-900">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/90 backdrop-blur-sm shadow-2xl overflow-hidden sm:rounded-2xl dark:bg-gray-800/90">
            
            <div class="text-center mb-6">
                <div class="flex justify-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-emerald-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg">
                        🔐
                    </div>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-emerald-700 dark:text-emerald-300 tracking-tight">Konfirmasi Password</h1>
            </div>

            <div class="mb-4 text-sm text-emerald-600 dark:text-emerald-400">
                {{ __('Ini adalah area aman. Silakan konfirmasi password Anda sebelum melanjutkan.') }}
            </div>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf

                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-emerald-700 dark:text-emerald-300" />

                    <x-text-input id="password" class="block mt-1 w-full rounded-lg border-emerald-300 dark:border-emerald-600 dark:bg-emerald-800 dark:text-white focus:border-emerald-500 dark:focus:border-emerald-600 focus:ring-emerald-500 dark:focus:ring-emerald-600"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex justify-end mt-6">
                    <x-primary-button class="bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700">
                        {{ __('Konfirmasi') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>