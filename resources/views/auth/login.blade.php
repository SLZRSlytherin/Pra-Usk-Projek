<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- DSA Style Heading -->
    <div class="mb-8">
        <h2 class="text-3xl font-black uppercase tracking-tight text-[#111111] font-heading border-l-4 border-[#EC1F27] pl-4">Masuk</h2>
        <p class="text-gray-500 mt-2 text-sm font-medium">Akses kembali perpustakaan pembebasanmu.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <!-- Remember Me -->
        <div class="block pt-2">
            <label for="remember_me" class="inline-flex items-center group cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded-none border-gray-400 text-[#EC1F27] shadow-sm focus:ring-[#111111]" name="remember">
                <span class="ms-2 text-sm font-medium text-gray-600 group-hover:text-gray-900">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between pt-4 gap-4">
            @if (Route::has('password.request'))
                <a class="text-sm font-bold text-gray-500 hover:text-[#EC1F27] hover:underline underline-offset-4 focus:outline-none transition-colors" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

         <div class="mt-8 pt-6 border-t-2 border-gray-100 text-center">
            <p class="text-sm text-gray-600 font-medium">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-black text-[#111111] hover:text-[#EC1F27] ml-1 uppercase tracking-wide border-b-2 border-transparent hover:border-[#EC1F27] transition-all pb-1">
                    Daftar sekarang
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>