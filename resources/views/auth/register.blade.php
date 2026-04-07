<x-guest-layout>
    <!-- DSA Style Heading -->
    <div class="mb-8">
        <h2 class="text-3xl font-black uppercase tracking-tight text-[#111111] font-heading border-l-4 border-[#EC1F27] pl-4">Bergabung</h2>
        <p class="text-gray-500 mt-2 text-sm font-medium">Jadilah bagian dari gerakan literasi kita.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div>
            <x-input-label for="phone" value="No. Telepon" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" required placeholder="Contoh: 08123456789" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div>
            <x-input-label for="address" value="Alamat Lengkap" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <textarea id="address" name="address" rows="3" class="block mt-1 w-full border-gray-300 focus:border-[#111111] focus:ring-0 rounded-none shadow-sm transition-all" required placeholder="Masukkan alamat lengkap pengiriman...">{{ old('address') }}</textarea>
            <x-input-error :messages="$errors->get('address')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="font-bold text-gray-700 uppercase text-xs tracking-wider" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-[#EC1F27] font-bold text-sm" />
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-end pt-6 gap-5 border-t-2 border-gray-100 mt-2">
            <a class="text-sm font-bold text-gray-500 hover:text-[#EC1F27] hover:underline underline-offset-4 focus:outline-none w-full sm:w-auto text-center sm:text-left transition-colors" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>