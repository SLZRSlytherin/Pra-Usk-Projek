<x-app-layout>
    <x-slot name="header">
        <div class="flex items-end justify-between border-b-2 border-[#111111] pb-6 pt-4 lg:pt-0">
            <div>
                <p class="text-[#EC1F27] font-bold tracking-widest uppercase text-xs mb-1">Inventaris Pustaka</p>
                <h2 class="font-black text-3xl md:text-4xl text-[#111111] tracking-tight leading-none uppercase">
                    {{ __('Edit Data Buku') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-white min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Brutalist Form Container -->
            <div class="bg-gray-50 border-2 border-[#111111] shadow-[8px_8px_0px_#111111] p-6 md:p-10 relative">
                
                <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Judul -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Judul Buku</label>
                            <input type="text" name="title" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors" value="{{ old('title', $book->title) }}" required>
                        </div>
                        
                        <!-- Kategori Dropdown -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Kategori</label>
                            <select name="category_id" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors appearance-none cursor-pointer" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ (old('category_id', $book->category_id) == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Penulis -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Penulis</label>
                            <input type="text" name="author" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors" value="{{ old('author', $book->author) }}" required>
                        </div>

                        <!-- Penerbit -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Penerbit</label>
                            <input type="text" name="publisher" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors" value="{{ old('publisher', $book->publisher) }}" required>
                        </div>

                        <!-- Tahun Terbit -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Tahun Terbit</label>
                            <input type="number" name="year" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors font-mono" value="{{ old('year', $book->year) }}" required>
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Harga (Rp)</label>
                            <input type="number" name="price" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors font-mono" value="{{ old('price', $book->price) }}" required>
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Stok</label>
                            <input type="number" name="stock" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-bold py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors font-mono" value="{{ old('stock', $book->stock) }}" required>
                        </div>

                        <!-- Gambar / File Upload -->
                        <div class="row-span-2 md:col-start-2 md:row-start-5">
                            <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Ganti Cover Buku</label>
                            
                            <!-- Custom File Input -->
                            <div class="relative bg-white border-2 border-gray-300 hover:border-[#111111] transition-colors h-[52px] flex items-center mb-4">
                                <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                <div class="px-4 text-sm font-bold text-gray-500 pointer-events-none flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    <span>Pilih File Baru</span>
                                </div>
                            </div>
                            
                            <!-- Current Image Preview -->
                            @if($book->image)
                                <div class="p-4 bg-white border-2 border-gray-200">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 border-b border-gray-100 pb-1">Cover Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $book->image) }}" class="h-32 object-cover border border-gray-300 shadow-sm">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-8 border-t border-gray-200 pt-6">
                        <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Deskripsi Buku</label>
                        <textarea name="description" rows="6" class="w-full bg-white border-2 border-gray-300 text-[#111111] font-medium py-3 px-4 rounded-none focus:border-[#111111] focus:ring-0 transition-colors resize-y leading-relaxed" required>{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row-reverse items-center justify-start gap-4 pt-4 border-t-2 border-[#111111] border-dashed mt-4">
                        <button type="submit" class="w-full sm:w-auto bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-8 transition-colors duration-300 text-xs focus:outline-none border-2 border-transparent hover:border-[#111111]">
                            Update Data Buku
                        </button>
                        <a href="{{ route('admin.books.index') }}" class="w-full sm:w-auto text-center font-bold text-xs text-gray-500 hover:text-[#111111] uppercase tracking-widest border-b-2 border-transparent hover:border-[#111111] pb-1 transition-all">
                            Batal
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>