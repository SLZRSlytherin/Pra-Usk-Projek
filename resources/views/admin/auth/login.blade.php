<x-guest-layout>
    <!-- Tambahan Penanda Visual bahwa ini halaman Admin -->
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-red-600">Login Admin</h2>
        <p class="text-gray-600 text-sm">Halaman khusus untuk pengurus BookStore</p>
    </div>

    <!-- Session Status (Untuk menampilkan pesan sukses/error) -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Form dikirim ke rute admin.login.store yang akan kita buat nanti -->
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Admin')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me (Opsional) -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-3 bg-red-600 hover:bg-red-700">
                {{ __('Masuk sebagai Admin') }}
            </x-primary-button>
        </div>
    </form>

    
</x-guest-layout>
