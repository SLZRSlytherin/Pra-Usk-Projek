<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Data Massa</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Daftar Pelanggan') }}
                </h2>
            </div>
            <div class="hidden md:flex items-center gap-2 bg-gray-50 px-4 py-2 border border-gray-200">
                <span class="text-[10px] font-black uppercase tracking-widest text-[#111111]">Total: {{ $users->count() }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Brutalist Data Directory (Replaces generic table) -->
            <div class="bg-white border-2 border-[#111111] shadow-[8px_8px_0px_#111111] overflow-hidden">
                
                <!-- Header Row (Desktop) -->
                <div class="hidden md:flex bg-gray-50 border-b-2 border-[#111111] text-[11px] font-black uppercase tracking-[0.15em] text-[#111111]">
                    <div class="w-1/3 py-4 px-6 border-r-2 border-[#111111]">Profil Pelanggan</div>
                    <div class="w-1/4 py-4 px-6 border-r-2 border-[#111111]">Kontak</div>
                    <div class="flex-1 py-4 px-6 border-r-2 border-[#111111]">Alamat</div>
                    <div class="w-32 py-4 px-6 text-center">Tgl Daftar</div>
                </div>

                <!-- Data Rows -->
                <div class="flex flex-col">
                    @forelse($users as $user)
                        <div class="flex flex-col md:flex-row border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors group">
                            
                            <!-- Profile Info -->
                            <div class="md:w-1/3 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Profil</span>
                                <span class="font-black text-lg uppercase tracking-tight text-[#111111] leading-tight mb-0.5">
                                    {{ $user->name }}
                                </span>
                                <span class="text-sm font-bold text-gray-500">{{ $user->email }}</span>
                            </div>
                            
                            <!-- Contact Info -->
                            <div class="md:w-1/4 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Telepon</span>
                                <span class="font-mono font-bold text-sm text-[#111111]">
                                    {{ $user->phone ?? 'TIDAK TERSEDIA' }}
                                </span>
                            </div>

                            <!-- Address -->
                            <div class="flex-1 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Alamat</span>
                                <span class="text-sm font-medium text-gray-700 leading-snug">
                                    {{ $user->address ?? 'TIDAK TERSEDIA' }}
                                </span>
                            </div>
                            
                            <!-- Registration Date -->
                            <div class="md:w-32 py-4 px-6 flex flex-col justify-center items-start md:items-center bg-gray-50 md:bg-transparent">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Tgl Daftar</span>
                                <span class="text-[10px] font-black uppercase tracking-widest text-[#111111] bg-white md:bg-transparent border border-gray-200 md:border-none px-3 py-1 md:px-0 md:py-0">
                                    {{ $user->created_at->format('d M Y') }}
                                </span>
                            </div>

                        </div>
                    @empty
                        <div class="py-16 text-center bg-gray-50">
                            <p class="font-black text-lg uppercase tracking-widest text-gray-400">Belum ada pelanggan terdaftar.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>