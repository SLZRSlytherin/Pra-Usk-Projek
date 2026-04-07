<x-app-layout>
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Sharp, Elegant Flash Messages -->
            @if(session('success'))
                <div class="bg-[#111111] text-white px-6 py-4 mb-8 flex items-center justify-between border-l-4 border-[#EC1F27] shadow-sm">
                    <span class="font-bold tracking-wide text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-[#EC1F27] text-white px-6 py-4 mb-8 flex items-center justify-between shadow-sm">
                    <span class="font-bold tracking-wide text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <div class="flex flex-col lg:flex-row gap-12 lg:gap-8">
                
                <!-- Cart Items Section -->
                <div class="w-full lg:w-2/3">
                    
                    <!-- Clean "Table" Header (Hidden on Mobile) -->
                    <div class="hidden md:grid grid-cols-12 gap-4 border-b-2 border-[#111111] pb-3 mb-6 text-xs font-black uppercase tracking-[0.15em] text-[#111111]">
                        <div class="col-span-6">Buku</div>
                        <div class="col-span-2 text-right">Harga</div>
                        <div class="col-span-1 text-center">Qty</div>
                        <div class="col-span-2 text-right">Total</div>
                        <div class="col-span-1 text-right"></div>
                    </div>

                    @php $grandTotal = 0; @endphp
                            
                    @forelse($carts as $cart)
                        @php $grandTotal += $cart->total_price; @endphp
                        
                        <!-- Modern Cart Row -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center py-6 border-b border-gray-100 group">
                            
                            <!-- Product Image & Title -->
                            <div class="col-span-1 md:col-span-6 flex items-center gap-5">
                                <div class="w-20 md:w-24 aspect-[2/3] shrink-0 bg-gray-50 shadow-[2px_2px_10px_rgba(0,0,0,0.08)] relative overflow-hidden">
                                    @if($cart->book->image)
                                        <img src="{{ asset('storage/' . $cart->book->image) }}" alt="{{ $cart->book->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col">
                                    <h3 class="text-base md:text-lg font-extrabold text-[#111111] leading-tight mb-1 group-hover:text-[#EC1F27] transition-colors duration-300">{{ $cart->book->title }}</h3>
                                    <!-- Optional: you can show author here if you want by adding $cart->book->author -->
                                </div>
                            </div>

                            <!-- Mobile Layout Helpers -->
                            <div class="col-span-1 md:hidden flex justify-between items-center border-t border-gray-50 pt-4 mt-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-gray-500">Harga Satuan:</span>
                                <span class="font-bold text-[#111111]">Rp {{ number_format($cart->book->price, 0, ',', '.') }}</span>
                            </div>

                            <!-- Price (Desktop) -->
                            <div class="hidden md:block col-span-2 text-right">
                                <span class="font-bold text-[#111111]">Rp {{ number_format($cart->book->price, 0, ',', '.') }}</span>
                            </div>

                            <!-- Quantity -->
                            <div class="col-span-1 flex justify-between md:justify-center items-center">
                                <span class="md:hidden text-xs font-bold uppercase tracking-wider text-gray-500">Jumlah:</span>
                                <span class="font-black text-sm bg-gray-50 px-3 py-1 rounded-sm border border-gray-200">{{ $cart->quantity }}</span>
                            </div>

                            <!-- Total Row Price -->
                            <div class="col-span-1 md:col-span-2 flex justify-between md:justify-end items-center">
                                <span class="md:hidden text-xs font-bold uppercase tracking-wider text-gray-500">Total:</span>
                                <span class="font-black text-lg text-[#111111]">Rp {{ number_format($cart->total_price, 0, ',', '.') }}</span>
                            </div>

                            <!-- Delete Action -->
                            <div class="col-span-1 flex justify-end md:justify-end mt-4 md:mt-0">
                                <form action="{{ route('cart.destroy', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini dari keranjang?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-[#EC1F27] transition-colors p-2 focus:outline-none" aria-label="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <!-- Elegant Empty State -->
                        <div class="py-20 text-center">
                            <div class="bg-gray-50 inline-flex rounded-full p-6 mb-6">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-[#111111] mb-2">Keranjang Anda Kosong</h3>
                            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Anda belum menambahkan buku pembebasan ke dalam keranjang. Mari mulai eksplorasi.</p>
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center border-2 border-[#111111] hover:bg-[#111111] hover:text-white text-[#111111] font-bold py-3 px-8 text-sm uppercase tracking-widest transition-colors duration-300">
                                Belanja Sekarang
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Bagian Total & Tombol Checkout -->
                @if($carts->count() > 0)
                    <div class="w-full lg:w-1/3 mt-8 lg:mt-0">
                        <div class="bg-gray-50 border border-gray-200 p-8 sticky top-28">
                            <h3 class="text-sm font-black uppercase tracking-[0.15em] text-[#111111] mb-6 border-b-2 border-[#111111] pb-3">Ringkasan Pesanan</h3>
                            
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between text-gray-600 text-sm">
                                    <span>Subtotal ({{ $carts->sum('quantity') }} Item)</span>
                                    <span>Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                                </div>
                                <!-- If you add shipping later, it goes cleanly here -->
                            </div>

                            <div class="flex justify-between items-end border-t border-gray-200 pt-6 mb-8">
                                <span class="text-xs font-bold uppercase tracking-widest text-[#111111]">Total Akhir</span>
                                <span class="text-3xl font-black text-[#EC1F27] leading-none">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                            </div>
                            
                            <form action="{{ route('checkout.process') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.1em] text-sm py-4 px-4 transition-colors duration-300 shadow-md" onclick="return confirm('Proses pembayaran dengan metode Payment at Delivery (COD)?')">
                                    Lanjut ke Pembayaran
                                </button>
                                <p class="text-[10px] text-gray-500 text-center mt-4 uppercase tracking-widest">*Sistem Pembayaran: Bayar di Tempat (COD)</p>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>