<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Pusat Komando</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Control Panel') }}
                </h2>
            </div>
            <div class="hidden md:flex items-center gap-2 bg-[#f4f4f4] px-4 py-2 border border-gray-200">
                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-widest text-gray-600">Sistem Aktif</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Welcome Banner (Brutalist style) -->
            <div class="bg-gray-50 border-l-[6px] border-[#111111] p-6 md:p-8 mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
                <div>
                    <h3 class="text-xl md:text-2xl font-black text-[#111111] uppercase tracking-wide mb-1">
                        Selamat Datang, {{ Auth::user()->name }}!
                    </h3>
                    <p class="text-gray-500 font-medium text-sm">
                        Anda berada di panel kendali utama. Kelola inventaris, pantau pesanan, dan awasi pergerakan.
                    </p>
                </div>
                <!-- Mini Quick Action -->
                <div class="shrink-0">
                    <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 bg-[#EC1F27] text-white font-black uppercase tracking-widest text-[10px] px-6 py-3 hover:bg-[#111111] transition-colors duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Buku Baru
                    </a>
                </div>
            </div>

            <!-- Kartu Ringkasan (Statistik) - Adapted from React Template to Brutalist -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                
                <!-- Total Buku (Primary Card) -->
                <div class="bg-[#111111] p-8 relative overflow-hidden group border-2 border-[#111111] shadow-[8px_8px_0px_#EC1F27] hover:translate-y-1 hover:shadow-[4px_4px_0px_#EC1F27] transition-all duration-300">
                    <div class="flex justify-between items-start mb-8 relative z-10">
                        <div class="w-12 h-12 bg-white/10 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <a href="{{ route('admin.books.index') }}" class="flex items-center gap-1 text-[10px] font-black uppercase tracking-widest text-white bg-white/10 hover:bg-[#EC1F27] px-3 py-1.5 transition-colors">
                            Kelola <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                    <div class="relative z-10">
                        <h2 class="text-5xl md:text-6xl font-black text-white mb-1 leading-none tracking-tighter">{{ $bookCount }}</h2>
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-[0.2em]">Total Buku Katalog</p>
                    </div>
                    <!-- Decorative Background Graphic -->
                    <svg class="absolute -bottom-10 -right-10 w-48 h-48 text-white/5 pointer-events-none transform -rotate-12 group-hover:rotate-0 transition-transform duration-700" fill="currentColor" viewBox="0 0 20 20"><path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path></svg>
                </div>

                <!-- Total Pesanan -->
                <div class="bg-[#EC1F27] p-8 relative overflow-hidden group border-2 border-[#EC1F27] shadow-[8px_8px_0px_#111111] hover:translate-y-1 hover:shadow-[4px_4px_0px_#111111] transition-all duration-300">
                    <div class="flex justify-between items-start mb-8 relative z-10">
                        <div class="w-12 h-12 bg-white/20 flex items-center justify-center text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-1 text-[10px] font-black uppercase tracking-widest text-white bg-white/20 hover:bg-[#111111] px-3 py-1.5 transition-colors">
                            Tinjau <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                    <div class="relative z-10">
                        <h2 class="text-5xl md:text-6xl font-black text-white mb-1 leading-none tracking-tighter">{{ $orderCount }}</h2>
                        <p class="text-white/80 text-[11px] font-bold uppercase tracking-[0.2em]">Pesanan Masuk</p>
                    </div>
                </div>

                <!-- Total Pelanggan -->
                <div class="bg-white p-8 relative overflow-hidden group border-2 border-[#111111] shadow-[8px_8px_0px_#111111] hover:translate-y-1 hover:shadow-[4px_4px_0px_#111111] transition-all duration-300">
                    <div class="flex justify-between items-start mb-8 relative z-10">
                        <div class="w-12 h-12 bg-gray-100 flex items-center justify-center text-[#111111]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-1 text-[10px] font-black uppercase tracking-widest text-[#111111] bg-gray-100 hover:bg-[#111111] hover:text-white px-3 py-1.5 transition-colors">
                            Lihat <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                    <div class="relative z-10">
                        <h2 class="text-5xl md:text-6xl font-black text-[#111111] mb-1 leading-none tracking-tighter">{{ $userCount }}</h2>
                        <p class="text-gray-500 text-[11px] font-bold uppercase tracking-[0.2em]">Total Pelanggan</p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>