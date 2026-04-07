<x-app-layout>
    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="space-y-6">
                @forelse($orders as $order)
                    <!-- Modern E-commerce Order Card -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                        
                        <!-- Card Header: Date, Order ID & Status -->
                        <div class="bg-gray-50/50 px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded-lg border border-gray-200 shadow-sm hidden sm:block">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 font-medium mb-0.5">Belanja • {{ $order->created_at->format('d M Y') }}</p>
                                    <p class="text-sm font-bold text-[#111111] tracking-wide uppercase">{{ $order->order_code }}</p>
                                </div>
                            </div>
                            
                            <!-- Soft Status Badges -->
                            <div>
                                @if($order->status == 'Pending')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-orange-50 text-orange-600 border border-orange-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2"></span> Menunggu Proses
                                    </span>
                                @elseif($order->status == 'Diproses')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-2"></span> Sedang Disiapkan
                                    </span>
                                @elseif($order->status == 'Dikirim')
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 mr-2"></span> Sedang Dikirim
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-green-50 text-green-600 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2"></span> Selesai
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Card Body: Book List (Cover + Title) -->
                        <div class="px-6 py-2">
                            @foreach($order->orderDetails as $detail)
                                <div class="flex items-start sm:items-center py-4 border-b border-gray-50 last:border-0 gap-4">
                                    
                                    <!-- Thumbnail Cover Buku -->
                                    <div class="w-16 sm:w-20 aspect-[2/3] flex-shrink-0 bg-gray-100 rounded-md shadow-sm overflow-hidden border border-gray-200 relative">
                                        @if($detail->book && $detail->book->image)
                                            <img src="{{ asset('storage/' . $detail->book->image) }}" alt="{{ $detail->book->title }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <svg class="w-6 h-6 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Rincian Judul & Harga Satuan -->
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-base font-bold text-[#111111] line-clamp-2 hover:text-[#EC1F27] transition-colors duration-300">
                                            {{ $detail->book ? $detail->book->title : 'Buku telah dihapus dari sistem' }}
                                        </h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ $detail->quantity }} Barang x Rp {{ number_format($detail->price, 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <!-- Subtotal per item -->
                                    <div class="text-right hidden sm:block ml-4">
                                        <p class="text-xs text-gray-500 mb-1">Total Harga</p>
                                        <p class="font-bold text-[#111111]">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                                    </div>
                                    
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Card Footer: Payment Method, Resi & Grand Total -->
                        <div class="bg-gray-50/50 px-6 py-4 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Metode: <span class="font-semibold text-gray-700">{{ $order->payment_method }}</span></p>
                                <p class="text-sm font-medium text-[#111111]">
                                    No. Resi: <span class="font-bold {{ $order->resi ? 'text-indigo-600 tracking-wide' : 'text-gray-400 italic' }}">{{ $order->resi ?? 'Belum tersedia' }}</span>
                                </p>
                            </div>
                            
                            <div class="text-left sm:text-right border-t sm:border-0 border-gray-200 pt-3 sm:pt-0">
                                <p class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Total Belanja</p>
                                <p class="text-xl font-black text-[#EC1F27] leading-none">Rp {{ number_format($order->total_payment, 0, ',', '.') }}</p>
                            </div>
                        </div>

                    </div>
                @empty
                    <!-- Elegant Empty State -->
                    <div class="bg-white rounded-2xl border border-gray-200 py-20 text-center shadow-sm">
                        <div class="inline-flex rounded-full bg-gray-50 p-6 mb-6 border border-gray-100">
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-[#111111] mb-2">Belum Ada Riwayat</h3>
                        <p class="text-gray-500 mb-8 max-w-sm mx-auto text-sm">Anda belum pernah melakukan pemesanan. Mulai eksplorasi literatur pembebasan sekarang.</p>
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center bg-[#111111] hover:bg-[#EC1F27] text-white font-bold py-3 px-8 rounded-full text-sm tracking-wide transition-colors duration-300 shadow-md hover:shadow-lg">
                            Lihat Katalog Buku
                        </a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>