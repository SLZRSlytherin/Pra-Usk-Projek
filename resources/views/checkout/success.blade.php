<x-app-layout>
    <div class="py-12 bg-[#fcfcfc] min-h-screen flex items-center justify-center">
        <div class="max-w-xl w-full mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Brutalist "Receipt/Voucher" Container -->
            <div class="bg-white border-[4px] border-[#111111] shadow-[12px_12px_0px_#EC1F27] relative overflow-hidden group">
                
                <!-- Top Decorative Banner -->
                <div class="h-4 w-full bg-[#111111] flex space-x-1">
                    <div class="w-full h-full bg-[#EC1F27]"></div>
                    <div class="w-full h-full bg-[#111111]"></div>
                    <div class="w-full h-full bg-[#EC1F27]"></div>
                    <div class="w-full h-full bg-[#111111]"></div>
                </div>

                <div class="p-8 md:p-12 text-center">
                    
                    <!-- Sharp Stamp Icon (Replaces soft green check) -->
                    <div class="flex justify-center mb-8">
                        <div class="w-20 h-20 bg-[#111111] text-white flex items-center justify-center transform rotate-3 group-hover:rotate-0 transition-transform duration-300 border-4 border-white outline outline-4 outline-[#111111]">
                            <svg class="h-10 w-10 text-[#EC1F27]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                                <path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <h2 class="text-3xl md:text-5xl font-black text-[#111111] uppercase tracking-tighter mb-2 leading-none">
                        TRANSAKSI <br> <span class="text-[#EC1F27]">TERCATAT.</span>
                    </h2>
                    <p class="text-[10px] md:text-xs font-black uppercase tracking-[0.2em] text-gray-500 mb-10">
                        Distribusi literatur segera diproses ke alamat Anda.
                    </p>

                    <!-- Order Code Ticket -->
                    <div class="bg-gray-50 border-2 border-dashed border-[#111111] p-6 mb-10 relative mt-4">
                        <span class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-4 text-[10px] font-black uppercase tracking-[0.2em] text-[#EC1F27]">
                            KODE REFERENSI
                        </span>
                        <p class="text-3xl md:text-4xl font-mono font-black text-[#111111] tracking-[0.15em] py-2">
                            {{ $order->order_code }}
                        </p>
                    </div>

                    <!-- Details Ledger Grid -->
                    <div class="text-left max-w-md mx-auto mb-10 border-2 border-[#111111]">
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center p-4 border-b-2 border-[#111111] gap-2">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Total Pembayaran</span>
                            <span class="font-black text-xl text-[#EC1F27]">Rp {{ number_format($order->total_payment, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center p-4 border-b-2 border-[#111111] bg-gray-50 gap-2">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Sistem Pembayaran</span>
                            <span class="font-bold text-[#111111] uppercase tracking-wide text-sm">{{ $order->payment_method }}</span>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row justify-between sm:items-center p-4 gap-2">
                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-500">Status Saat Ini</span>
                            <span class="inline-block bg-[#111111] text-white px-3 py-1 text-[10px] font-black uppercase tracking-widest text-center self-start sm:self-auto">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Ideological Footer Note -->
                    <div class="border-l-4 border-[#EC1F27] pl-4 max-w-md mx-auto mb-10 text-left">
                        <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest leading-relaxed">
                            * PENTING: Silakan siapkan uang tunai pas saat kurir mendistribusikan paket ke alamat Anda.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row justify-center gap-4 border-t-2 border-gray-100 pt-8 mt-2">
                        <a href="{{ route('orders.history') }}" class="w-full sm:w-auto flex justify-center items-center bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-8 text-xs transition-colors duration-300 focus:outline-none">
                            Lihat Riwayat
                        </a>
                        <a href="{{ route('dashboard') }}" class="w-full sm:w-auto flex justify-center items-center border-2 border-[#111111] bg-white text-[#111111] hover:bg-[#111111] hover:text-white font-black uppercase tracking-[0.15em] py-4 px-8 text-xs transition-colors duration-300 focus:outline-none">
                            Kembali ke Katalog
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>