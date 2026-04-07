<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Inventaris Pustaka</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Kelola Data Buku') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-[#111111] text-white px-5 py-3 mb-6 flex items-center justify-between border-l-4 border-[#EC1F27] shadow-sm">
                    <span class="font-bold tracking-wide text-xs">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Top Action Area -->
            <div class="mb-5 flex justify-start">
                <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-widest text-[10px] px-5 py-2.5 transition-colors duration-300 shadow-[4px_4px_0px_#EC1F27] hover:shadow-[2px_2px_0px_#111111] active:translate-y-1 active:shadow-none">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Buku Baru
                </a>
            </div>

            <!-- Table -->
            <div class="bg-white border-2 border-[#111111] shadow-[6px_6px_0px_#111111] overflow-hidden">

                <!-- Header Row (Desktop) -->
                <div class="hidden md:flex bg-gray-50 border-b-2 border-[#111111] text-[10px] font-black uppercase tracking-[0.15em] text-[#111111]">
                    <div class="w-20 py-3 px-4 border-r-2 border-[#111111] text-center">Cover</div>
                    <div class="flex-1 py-3 px-4 border-r-2 border-[#111111]">Identitas Buku</div>
                    <div class="w-36 py-3 px-4 border-r-2 border-[#111111] text-center">Kategori</div>
                    <div class="w-20 py-3 px-4 border-r-2 border-[#111111] text-center">Stok</div>
                    <div class="w-36 py-3 px-4 border-r-2 border-[#111111] text-right">Harga</div>
                    <div class="w-40 py-3 px-4 text-center">Aksi</div>
                </div>

                <!-- Data Rows -->
                <div class="flex flex-col">
                    @forelse($books as $book)
                        <div class="flex flex-col md:flex-row border-b border-gray-200 last:border-b-0 group hover:bg-gray-50 transition-colors">

                            <!-- Cover Image -->
                            <div class="md:w-20 py-3 px-4 md:border-r-2 border-[#111111] flex justify-center items-center bg-gray-50 md:bg-transparent border-b md:border-b-0 shrink-0">
                                @if($book->image)
                                    <div class="w-12 aspect-[2/3] border border-gray-300 shadow-sm bg-white overflow-hidden">
                                        <img src="{{ asset('storage/' . $book->image) }}" alt="Cover" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-12 aspect-[2/3] border border-dashed border-gray-300 bg-gray-100 flex items-center justify-center text-gray-400 flex-col">
                                        <svg class="w-4 h-4 mb-0.5 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[7px] font-bold uppercase">No Img</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Identity -->
                            <div class="flex-1 py-3 px-4 md:border-r-2 border-[#111111] flex flex-col justify-center">
                                <span class="font-black text-base md:text-lg uppercase tracking-tight text-[#111111] group-hover:text-[#EC1F27] transition-colors leading-tight mb-0.5">
                                    {{ $book->title }}
                                </span>
                                <span class="text-xs font-bold text-gray-500 italic">{{ $book->author }}</span>
                            </div>

                            <!-- Category -->
                            <div class="md:w-36 py-2 md:py-3 px-4 md:border-r-2 border-[#111111] flex items-center justify-between md:justify-center">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-gray-400">Kategori:</span>
                                <span class="text-[9px] font-black uppercase tracking-widest text-[#111111] bg-gray-100 px-2 py-1 border border-gray-200">
                                    {{ $book->category->name }}
                                </span>
                            </div>

                            <!-- Stock -->
                            <div class="md:w-20 py-2 md:py-3 px-4 md:border-r-2 border-[#111111] flex items-center justify-between md:justify-center">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-gray-400">Stok:</span>
                                <span class="font-mono font-bold text-base {{ $book->stock == 0 ? 'text-[#EC1F27]' : 'text-[#111111]' }}">
                                    {{ $book->stock }}
                                </span>
                            </div>

                            <!-- Price -->
                            <div class="md:w-36 py-2 md:py-3 px-4 md:border-r-2 border-[#111111] flex items-center justify-between md:justify-end">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-gray-400">Harga:</span>
                                <span class="font-black text-sm text-[#111111]">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="md:w-40 py-3 px-4 flex items-center justify-end md:justify-center gap-2 bg-gray-50 md:bg-transparent border-t md:border-t-0 border-gray-100">
                                <a href="{{ route('admin.books.edit', $book->id) }}" class="border-2 border-[#111111] bg-white text-[#111111] hover:bg-[#111111] hover:text-white px-3 py-1 text-[9px] font-black uppercase tracking-widest transition-colors">
                                    Edit
                                </a>
                                <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin hapus buku ini? Data yang terhapus tidak dapat dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="border-2 border-[#EC1F27] bg-white text-[#EC1F27] hover:bg-[#EC1F27] hover:text-white px-3 py-1 text-[9px] font-black uppercase tracking-widest transition-colors">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                        </div>
                    @empty
                        <div class="py-12 text-center bg-gray-50">
                            <p class="font-black text-base uppercase tracking-widest text-gray-400">Belum ada data buku.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>