<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Tinjauan Resolusi</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase flex items-center gap-3">
                    {{ __('Detail Pesanan') }}
                </h2>
            </div>
            <div class="hidden md:block">
                <a href="{{ route('admin.orders.index') }}" class="font-bold text-xs uppercase tracking-widest text-gray-500 hover:text-[#111111] transition-colors border-b-2 border-transparent hover:border-[#111111] pb-1">
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-white min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-8">
            
            <!-- Kolom Kiri: Info Pemesan & Daftar Buku -->
            <div class="w-full lg:w-2/3 flex flex-col gap-8">
                
                @if(session('success'))
                    <div class="bg-[#111111] text-white px-6 py-4 flex items-center justify-between border-l-4 border-[#EC1F27] shadow-sm">
                        <span class="font-bold tracking-wide text-sm">{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Official Order Header Tag -->
                <div class="bg-[#111111] text-white p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-1">Nomor Identifikasi</p>
                        <p class="font-mono text-2xl md:text-3xl font-black tracking-widest text-[#EC1F27]">{{ $order->order_code }}</p>
                    </div>
                    <div class="text-left md:text-right">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-1">Tanggal Transaksi</p>
                        <p class="font-bold text-sm">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <!-- Informasi Pemesan -->
                <div class="bg-white border-2 border-[#111111] p-6 md:p-8 relative">
                    <h3 class="text-sm font-black uppercase tracking-[0.15em] text-[#111111] mb-6 border-b-2 border-[#111111] pb-3">Informasi Pemesan</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-1">Nama Lengkap</p>
                            <p class="font-bold text-[#111111] text-lg uppercase">{{ $order->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-1">Kontak Telepon</p>
                            <p class="font-mono font-bold text-[#111111] text-lg">{{ $order->user->phone ?? '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-2">Alamat Pengiriman</p>
                            <p class="bg-gray-50 border-l-4 border-[#111111] p-4 text-[#111111] font-medium leading-relaxed">{{ $order->user->address ?? 'Alamat tidak diisi.' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Buku yang Dipesan -->
                <div class="bg-white border-2 border-[#111111] shadow-[8px_8px_0px_#111111] overflow-hidden mb-6">
                    <h3 class="text-sm font-black uppercase tracking-[0.15em] text-[#111111] m-6 border-b-2 border-[#111111] pb-3">Rincian Buku yang Dipesan</h3>
                    
                    <!-- Items List (Brutalist Rows) -->
                    <div class="flex flex-col border-t-2 border-[#111111]">
                        <!-- Hidden Header for Desktop -->
                        <div class="hidden md:flex bg-gray-50 border-b-2 border-[#111111] text-[10px] font-black uppercase tracking-widest text-[#111111]">
                            <div class="flex-1 py-3 px-6 border-r-2 border-[#111111]">Judul Buku</div>
                            <div class="w-20 py-3 px-6 border-r-2 border-[#111111] text-center">Qty</div>
                            <div class="w-36 py-3 px-6 border-r-2 border-[#111111] text-right">Harga</div>
                            <div class="w-40 py-3 px-6 text-right">Subtotal</div>
                        </div>

                        @foreach($order->orderDetails as $detail)
                            <div class="flex flex-col md:flex-row border-b border-gray-200 last:border-b-0">
                                <div class="flex-1 py-4 px-6 md:border-r-2 border-gray-200 md:border-[#111111] border-b md:border-b-0">
                                    <span class="font-bold text-[#111111] uppercase tracking-wide">{{ $detail->book->title }}</span>
                                </div>
                                <div class="md:w-20 py-2 md:py-4 px-6 md:border-r-2 border-[#111111] flex justify-between md:justify-center items-center">
                                    <span class="md:hidden text-[10px] font-black uppercase text-gray-400">Qty:</span>
                                    <span class="font-black text-[#111111]">{{ $detail->quantity }}</span>
                                </div>
                                <div class="md:w-36 py-2 md:py-4 px-6 md:border-r-2 border-[#111111] flex justify-between md:justify-end items-center">
                                    <span class="md:hidden text-[10px] font-black uppercase text-gray-400">Harga:</span>
                                    <span class="font-medium text-[#111111]">Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="md:w-40 py-2 md:py-4 px-6 flex justify-between md:justify-end items-center bg-gray-50 md:bg-transparent border-t md:border-t-0 border-gray-100">
                                    <span class="md:hidden text-[10px] font-black uppercase text-gray-400">Subtotal:</span>
                                    <span class="font-black text-[#EC1F27]">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach

                        <!-- Total Footer -->
                        <div class="bg-[#111111] text-white flex flex-col md:flex-row justify-end items-center p-6 gap-4">
                            <span class="text-xs font-black uppercase tracking-widest text-gray-400">Total Pembayaran:</span>
                            <span class="font-black text-2xl md:text-3xl tracking-tight text-white">Rp {{ number_format($order->total_payment, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Form Update Status Admin -->
            <div class="w-full lg:w-1/3">
                <div class="bg-gray-50 border-2 border-[#111111] shadow-[8px_8px_0px_#111111] p-6 md:p-8 lg:sticky lg:top-28">
                    <h3 class="text-sm font-black uppercase tracking-[0.15em] text-[#111111] mb-6 border-b-2 border-[#111111] pb-3 flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#EC1F27]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Update Pergerakan
                    </h3>
                    
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6">
                            <label class="block text-[#111111] text-[10px] font-black uppercase tracking-[0.15em] mb-2">Status Pesanan</label>
                            <select name="status" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors appearance-none cursor-pointer">
                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="Diproses" {{ $order->status == 'Diproses' ? 'selected' : '' }}>Diproses (Disiapkan)</option>
                                <option value="Dikirim" {{ $order->status == 'Dikirim' ? 'selected' : '' }}>Dikirim (Menuju alamat)</option>
                                <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai (Sudah diterima)</option>
                            </select>
                        </div>

                        <div class="mb-8">
                            <label class="block text-[#111111] text-[10px] font-black uppercase tracking-[0.15em] mb-2">Nomor Resi Pengiriman</label>
                            <input type="text" name="resi" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-mono font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors" value="{{ old('resi', $order->resi) }}" placeholder="KOSONG">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-gray-500 mt-2 border-l-2 border-gray-300 pl-2">Wajib diisi jika status "Dikirim"</p>
                        </div>

                        <button type="submit" class="w-full flex justify-center items-center gap-2 bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-4 transition-colors duration-300 text-xs focus:outline-none border-2 border-transparent hover:border-[#111111]">
                            Simpan Perubahan
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>