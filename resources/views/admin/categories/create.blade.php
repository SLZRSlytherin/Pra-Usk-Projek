<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Klasifikasi Literatur</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Tambah Kategori') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Brutalist Form Container -->
            <div class="bg-gray-50 border-2 border-[#111111] shadow-[8px_8px_0px_#111111] p-6 md:p-10 relative">
                
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-8">
                        <label for="name" class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Nama Kategori</label>
                        <input type="text" name="name" id="name" 
                            class="w-full bg-white border-2 text-[#111111] font-bold text-lg py-3 px-4 focus:outline-none focus:ring-0 transition-colors rounded-none placeholder-gray-400 {{ $errors->has('name') ? 'border-[#EC1F27] focus:border-[#EC1F27]' : 'border-gray-300 focus:border-[#111111]' }}" 
                            value="{{ old('name') }}" 
                            placeholder="Contoh: Fiksi, Marxisme, Sejarah..." 
                            required>
                        
                        <!-- Menampilkan pesan error validasi -->
                        @error('name')
                            <p class="text-[#EC1F27] font-bold text-xs uppercase tracking-wider mt-2 border-l-2 border-[#EC1F27] pl-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row-reverse items-center justify-start gap-4 pt-4 border-t-2 border-[#111111] border-dashed mt-4">
                        <button type="submit" class="w-full sm:w-auto bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-8 transition-colors duration-300 text-xs focus:outline-none border-2 border-transparent hover:border-[#111111]">
                            Simpan Kategori
                        </button>
                        <a href="{{ route('admin.categories.index') }}" class="w-full sm:w-auto text-center font-bold text-xs text-gray-500 hover:text-[#111111] uppercase tracking-widest border-b-2 border-transparent hover:border-[#111111] pb-1 transition-all">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>