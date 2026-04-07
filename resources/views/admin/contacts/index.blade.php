<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Saluran Komunikasi</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Kotak Masuk Pesan') }}
                </h2>
            </div>
            <div class="hidden md:flex items-center gap-2 bg-[#111111] px-4 py-2">
                <span class="text-[10px] font-black uppercase tracking-widest text-white">Total: {{ $messages->count() }} Pesan</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <!-- THE MESSAGE BOX: Left completely untouched as requested -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="flex flex-col">
                    @forelse($messages as $msg)
                        <!-- Modern, Professional Email-style Row -->
                        <div class="p-6 border-b border-gray-50 hover:bg-gray-50/50 transition duration-200">
                            <div class="flex items-start gap-4 md:gap-5">
                                
                                <!-- Sender Avatar (Initial) -->
                                <div class="w-10 h-10 rounded-full bg-red-50 text-[#EC1F27] flex items-center justify-center font-bold text-sm shrink-0 border border-red-100">
                                    {{ strtoupper(substr($msg->sender->name ?? 'G', 0, 1)) }}
                                </div>
                                
                                <!-- Message Content -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex justify-between items-start mb-1">
                                        <div class="truncate pr-4">
                                            <h4 class="text-sm font-bold text-gray-900 inline-block">
                                                {{ $msg->sender->name ?? 'Guest' }}
                                            </h4>
                                            <span class="text-xs font-medium text-gray-500 ml-2 hidden sm:inline-block">
                                                {{ $msg->sender->email ?? '-' }}
                                            </span>
                                        </div>
                                        <span class="text-xs text-gray-400 font-medium whitespace-nowrap shrink-0 pt-0.5">
                                            {{ $msg->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    
                                    <h5 class="text-sm font-semibold text-gray-800 mb-2">
                                        {{ $msg->subject }}
                                    </h5>
                                    
                                    <div class="bg-gray-50 rounded-xl p-4 text-sm text-gray-600 leading-relaxed border border-gray-100">
                                        <p class="whitespace-pre-wrap">{{ $msg->message }}</p>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    @empty
                        <!-- Clean Empty State -->
                        <div class="py-20 flex flex-col items-center justify-center text-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-900 mb-1">Tidak ada pesan masuk</h3>
                            <p class="text-sm text-gray-500">Kotak masuk Anda saat ini kosong.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>