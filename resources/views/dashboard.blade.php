<x-app-layout>
    <x-slot name="header">
        <!-- Hero Section Full-Width Overlay (Keluar dari batas container Laravel) -->
        <div class="relative w-[100vw] left-1/2 -translate-x-1/2 h-[350px] md:h-[450px] overflow-hidden -mt-6 -mb-6">
            <!-- Background Image (Memenuhi lebar penuh layar) -->
            <img src="{{ asset('images/hero.png') }}" alt="Hero Bukukiri" class="absolute inset-0 w-full h-full object-cover object-center">
            
            <!-- Dark Gradient Overlay (Agar teks tetap terbaca jelas) -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#111111]/90 via-[#111111]/60 to-[#111111]/20"></div>

            <!-- Text Content (Dibungkus max-w-7xl lagi agar sejajar rapi dengan konten bawahnya) -->
            <div class="absolute inset-0 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col justify-center z-10">
                <p class="text-[#EC1F27] font-black tracking-[0.2em] uppercase text-xs md:text-sm mb-3 border-l-4 border-[#EC1F27] pl-3">
                    Perpustakaan Kiri
                </p>
                <h2 class="font-black text-4xl md:text-5xl lg:text-6xl text-white tracking-tighter leading-none mb-4 uppercase">
                    Katalog<br><span class="text-[#EC1F27]">Buku</span> Kami.
                </h2>
                <p class="text-gray-300 font-medium text-sm md:text-base max-w-lg leading-relaxed">
                    Temukan bacaan pembebasanmu. Sentral literatur pergerakan, sejarah, dan ideologi progresif.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Modern Centered Search Bar -->
            <div class="mb-12 max-w-3xl mx-auto">
                <form action="{{ route('dashboard') }}" method="GET" class="relative group">
                    <!-- Menyimpan state kategori jika sedang filter kategori tapi ingin mencari teks -->
                    @if(request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif

                    <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400 group-focus-within:text-[#EC1F27] transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" placeholder="Cari judul, penulis, atau penerbit..." class="block w-full p-4 pl-14 text-sm text-[#111111] bg-gray-50 border border-gray-200 rounded-full focus:ring-0 focus:border-[#EC1F27] focus:bg-white shadow-sm hover:shadow-md transition-all duration-300" value="{{ request('search') }}">
                    <button type="submit" class="text-white absolute right-2.5 bottom-2.5 bg-[#111111] hover:bg-[#EC1F27] focus:ring-4 focus:outline-none focus:ring-red-300 font-bold tracking-wide rounded-full text-sm px-6 py-2 transition-colors duration-300">
                        Cari
                    </button>
                </form>
            </div>

            <!-- LAYOUT SPLIT: SIDEBAR & KONTEN -->
            <div class="flex flex-col lg:flex-row gap-10">
                
                <!-- KIRI: Sidebar Kategori -->
                <div class="w-full lg:w-1/4 shrink-0">
                    <div class="sticky top-6">
                        <h3 class="text-lg font-black text-[#111111] mb-5 uppercase tracking-widest border-l-4 border-[#EC1F27] pl-3">Kategori Buku</h3>
                        
                        <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                            <ul class="space-y-1.5">
                                <li>
                                    <!-- Link "Semua Kategori" -->
                                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 {{ !request('category_id') ? 'bg-[#111111] text-white shadow-md' : 'text-gray-600 hover:bg-gray-200 hover:text-[#111111]' }}">
                                        Semua Kategori
                                    </a>
                                </li>
                                
                                <!-- Looping Kategori dari Database -->
                                @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('dashboard', ['category_id' => $category->id, 'search' => request('search')]) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 {{ request('category_id') == $category->id ? 'bg-[#111111] text-white shadow-md' : 'text-gray-600 hover:bg-gray-200 hover:text-[#111111]' }}">
                                        <span>{{ $category->name }}</span>
                                        
                                        <!-- Ceklis Icon if active -->
                                        @if(request('category_id') == $category->id)
                                            <svg class="w-4 h-4 text-[#EC1F27]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        @endif
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- KANAN: Modern Book Gallery Grid -->
                <div class="w-full lg:w-3/4">
                    <!-- Adjusted grid columns slightly because sidebar takes up space -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 gap-x-6 gap-y-12">
                        @forelse($books as $book)
                            <div class="group flex flex-col h-full relative">
                                
                                <!-- Book Cover (Realistic Aspect Ratio & Shadow) -->
                                <div class="relative w-full aspect-[2/3] mb-5 bg-gray-100 rounded-sm shadow-[4px_4px_15px_rgba(0,0,0,0.1)] group-hover:shadow-[8px_8px_25px_rgba(0,0,0,0.15)] transition-all duration-500 transform group-hover:-translate-y-2 overflow-hidden z-10">
                                    @if($book->image)
                                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                                            <svg class="w-8 h-8 mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Stock Badge (Absolute) -->
                                    @if($book->stock < 5 && $book->stock > 0)
                                        <div class="absolute top-2 right-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow-sm">
                                            Sisa {{ $book->stock }}
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Info Buku (Minimalist & Typographic) -->
                                <div class="flex flex-col flex-grow">
                                    <p class="text-[11px] text-[#EC1F27] font-bold uppercase tracking-[0.2em] mb-1.5">{{ $book->category->name }}</p>
                                    <h3 class="text-base font-extrabold text-[#111111] leading-snug mb-1 line-clamp-2 group-hover:text-[#EC1F27] transition-colors duration-300">{{ $book->title }}</h3>
                                    <p class="text-sm text-gray-500 mb-3 italic">{{ $book->author }}</p>
                                    
                                    <!-- Hidden description -->
                                    <p class="hidden">{{ $book->description }}</p>
                                    
                                    <!-- Spacer to push pricing and button to the bottom -->
                                    <div class="mt-auto pt-2">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-lg font-black text-[#111111]">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                        </div>
                                        
                                        <!-- Tombol Add to Cart (Modern Pill Style) -->
                                        @if($book->stock > 0)
                                            <form action="{{ route('cart.store', $book->id) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit" class="w-full bg-white border-2 border-gray-200 hover:border-[#111111] text-[#111111] hover:bg-[#111111] hover:text-white font-bold py-2.5 px-4 rounded-full text-xs tracking-wide uppercase transition-all duration-300 flex justify-center items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                                    Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <button disabled class="w-full bg-gray-100 border border-transparent text-gray-400 font-bold py-2.5 px-4 rounded-full text-xs tracking-wide uppercase cursor-not-allowed flex justify-center items-center">
                                                Habis
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <!-- Elegant Empty State -->
                            <div class="col-span-full flex flex-col items-center justify-center py-20">
                                <div class="bg-gray-50 rounded-full p-8 mb-6">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <h3 class="text-2xl font-extrabold text-[#111111] mb-2">Buku tidak ditemukan</h3>
                                <p class="text-gray-500 text-center max-w-md">Kami tidak dapat menemukan buku yang cocok dengan filter atau pencarian Anda.</p>
                                <a href="{{ route('dashboard') }}" class="mt-6 text-[#EC1F27] font-bold hover:underline underline-offset-4">Reset Pencarian & Filter</a>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-16 border-t border-gray-100 pt-8">
                        {{ $books->links() }}
                    </div>
                </div>

            </div> <!-- End of Split Layout -->

        </div>
    </div>
</x-app-layout>