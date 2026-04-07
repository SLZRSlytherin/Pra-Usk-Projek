<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Pusat Distribusi</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Kelola Pesanan Masuk') }}
                </h2>
            </div>
            <div class="hidden md:flex items-center gap-2 bg-[#111111] px-4 py-2">
                <span class="text-[10px] font-black uppercase tracking-widest text-white">Total: {{ $orders->count() }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Brutalist Data Ledger (Replaces generic table) -->
            <div class="bg-white border-2 border-[#111111] shadow-[8px_8px_0px_#111111] overflow-hidden">
                
                <!-- Header Row (Desktop) -->
                <div class="hidden md:flex bg-gray-50 border-b-2 border-[#111111] text-xs font-black uppercase tracking-[0.15em] text-[#111111]">
                    <div class="w-48 py-4 px-6 border-r-2 border-[#111111]">Kode Pesanan</div>
                    <div class="flex-1 py-4 px-6 border-r-2 border-[#111111]">Nama Pemesan</div>
                    <div class="w-48 py-4 px-6 border-r-2 border-[#111111] text-right">Total Tagihan</div>
                    <div class="w-40 py-4 px-6 border-r-2 border-[#111111] text-center">Status</div>
                    <div class="w-36 py-4 px-6 text-center">Aksi</div>
                </div>

                <!-- Data Rows -->
                <div class="flex flex-col">
                    @forelse($orders as $order)
                        <div class="flex flex-col md:flex-row border-b border-gray-200 last:border-b-0 hover:bg-gray-50 transition-colors group">
                            
                            <!-- Order Code -->
                            <div class="md:w-48 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Kode Pesanan</span>
                                <span class="font-mono font-black text-lg md:text-base text-[#111111] uppercase tracking-widest group-hover:text-[#EC1F27] transition-colors">
                                    {{ $order->order_code }}
                                </span>
                            </div>
                            
                            <!-- User Name -->
                            <div class="flex-1 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Nama Pemesan</span>
                                <span class="font-bold text-[#111111] text-lg md:text-base uppercase tracking-wide">
                                    {{ $order->user->name }}
                                </span>
                            </div>
                            
                            <!-- Total Payment -->
                            <div class="md:w-48 py-4 px-6 md:border-r-2 border-[#111111] flex flex-col md:items-end justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mb-1">Total Tagihan</span>
                                <span class="font-black text-xl md:text-lg text-[#111111]">
                                    Rp {{ number_format($order->total_payment, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Status -->
                            <div class="md:w-40 py-4 px-6 md:border-r-2 border-[#111111] flex items-center justify-start md:justify-center border-b md:border-b-0">
                                <span class="md:hidden text-[10px] font-black uppercase tracking-widest text-[#EC1F27] mr-3">Status</span>
                                @if($order->status == 'Pending')
                                    <span class="inline-block border-2 border-[#111111] bg-white text-[#111111] px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-center w-full md:w-auto">
                                        {{ $order->status }}
                                    </span>
                                @elseif($order->status == 'Diproses')
                                    <span class="inline-block border-2 border-[#111111] bg-yellow-300 text-[#111111] px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-center w-full md:w-auto">
                                        {{ $order->status }}
                                    </span>
                                @elseif($order->status == 'Dikirim')
                                    <span class="inline-block border-2 border-[#EC1F27] bg-[#EC1F27] text-white px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-center w-full md:w-auto">
                                        {{ $order->status }}
                                    </span>
                                @else
                                    <span class="inline-block border-2 border-[#111111] bg-[#111111] text-white px-3 py-1.5 text-[10px] font-black uppercase tracking-widest text-center w-full md:w-auto">
                                        {{ $order->status }}
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Actions -->
                            <div class="md:w-36 py-4 px-6 flex items-center justify-start md:justify-center bg-gray-50 md:bg-transparent">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="w-full text-center border-2 border-[#111111] bg-[#111111] text-white hover:bg-white hover:text-[#111111] px-4 py-2 md:py-1.5 text-[10px] font-black uppercase tracking-widest transition-colors">
                                    Detail
                                </a>
                            </div>

                        </div>
                    @empty
                        <div class="py-16 text-center bg-gray-50">
                            <p class="font-black text-lg uppercase tracking-widest text-gray-400">Belum ada pesanan masuk.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>