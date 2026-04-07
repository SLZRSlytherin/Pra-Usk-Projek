<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Klasifikasi Literatur</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Kelola Kategori') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Sharp, Elegant Flash Message -->
            @if(session('success'))
                <div class="bg-[#111111] text-white px-6 py-4 mb-8 flex items-center justify-between border-l-4 border-[#EC1F27] shadow-sm">
                    <span class="font-bold tracking-wide text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Top Action Area -->
            <div class="mb-6 flex justify-start">
                <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-widest text-[10px] px-6 py-3 transition-colors duration-300 shadow-[4px_4px_0px_#EC1F27] hover:shadow-[2px_2px_0px_#111111] active:translate-y-1 active:shadow-none">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Kategori Baru
                </a>
            </div>

            <!-- Brutalist Data List (Replaces generic table) -->
            <div class="bg-white border-2 border-[#111111] shadow-[8px_8px_0px_#111111] overflow-hidden">
                
                <!-- Header Row (Desktop) -->
                <div class="hidden md:flex bg-gray-50 border-b-2 border-[#111111] text-xs font-black uppercase tracking-[0.15em] text-[#111111]">
                    <div class="w-16 py-4 px-6 border-r-2 border-[#111111] text-center">No</div>
                    <div class="flex-1 py-4 px-6 border-r-2 border-[#111111]">Nama Kategori</div>
                    <div class="w-48 py-4 px-6 text-center">Aksi</div>
                </div>

                <!-- Data Rows -->
                <div class="flex flex-col">
                    @forelse($categories as $key => $category)
                        <div class="flex flex-col md:flex-row border-b border-gray-200 last:border-b-0 group hover:bg-gray-50 transition-colors">
                            
                            <!-- Mobile Helper / Desktop Number -->
                            <div class="md:w-16 py-4 px-6 md:border-r-2 border-gray-200 md:border-[#111111] flex md:justify-center items-center bg-gray-50 md:bg-transparent border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-gray-400 mr-2">Baris:</span>
                                <span class="font-mono font-bold text-[#111111]">{{ $key + 1 }}</span>
                            </div>
                            
                            <!-- Category Name -->
                            <div class="flex-1 py-4 px-6 md:border-r-2 border-[#111111] flex items-center">
                                <span class="font-black text-lg md:text-xl uppercase tracking-wide text-[#111111] group-hover:text-[#EC1F27] transition-colors">
                                    {{ $category->name }}
                                </span>
                            </div>
                            
                            <!-- Actions -->
                            <div class="md:w-48 py-4 px-6 flex items-center justify-start md:justify-center gap-3 bg-gray-50 md:bg-transparent border-t md:border-t-0 border-gray-100">
                                <!-- Tombol Edit -->
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="border-2 border-[#111111] bg-white text-[#111111] hover:bg-[#111111] hover:text-white px-4 py-1.5 text-[10px] font-black uppercase tracking-widest transition-colors">
                                    Edit
                                </a>
                                
                                <!-- Tombol Hapus -->
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kategori ini? Buku yang terhubung mungkin akan kehilangan referensi.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="border-2 border-[#EC1F27] bg-white text-[#EC1F27] hover:bg-[#EC1F27] hover:text-white px-4 py-1.5 text-[10px] font-black uppercase tracking-widest transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <div class="py-16 text-center bg-gray-50">
                            <p class="font-black text-lg uppercase tracking-widest text-gray-400">Belum ada data kategori.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>