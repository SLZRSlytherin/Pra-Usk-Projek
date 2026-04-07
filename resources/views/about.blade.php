<x-app-layout>
    <x-slot name="header">
    </x-slot>

    <div class="py-16 bg-white min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Manifesto Header Area -->
            <div class="text-center mb-16 relative">
                <!-- Decorative subtle underline -->
                <div class="absolute w-24 h-1.5 bg-[#EC1F27] left-1/2 transform -translate-x-1/2 -top-6"></div>
                
                <h1 class="text-5xl md:text-7xl font-black text-[#111111] uppercase tracking-tighter mb-4 leading-none">
                    BUKU<span class="text-[#EC1F27]">KIRI.</span>
                </h1>
                <p class="text-lg md:text-xl font-bold text-gray-500 tracking-widest uppercase mt-4">
                    Membaca Membuka Jendela Dunia
                </p>
            </div>

            <!-- Content Area - Styled like a political pamphlet/editorial -->
            <div class="bg-gray-50 border-t-4 border-l-4 border-[#111111] p-8 md:p-12 relative shadow-[10px_10px_0px_rgba(0,0,0,0.05)]">
                
                <!-- Large Quote Mark Decoration -->
                <div class="absolute -top-6 -left-6 text-7xl text-[#EC1F27] font-serif leading-none select-none opacity-80" aria-hidden="true">"</div>

                <div class="prose max-w-none text-[#111111] leading-relaxed">
                    
                    <p class="text-xl md:text-2xl font-bold mb-8 leading-snug border-l-4 border-[#EC1F27] pl-6 text-gray-800">
                        Selamat datang di <span class="text-[#EC1F27] font-black uppercase tracking-wider">BUKUKIRI</span>, destinasi utama Anda untuk menemukan berbagai macam literatur berkualitas. Kami adalah toko buku digital yang didirikan dengan semangat untuk menyebarkan ilmu pengetahuan dan hiburan melalui lembaran buku.
                    </p>

                    <p class="mb-6 text-base md:text-lg font-medium text-gray-700">
                        Kami menyediakan beragam kategori buku mulai dari novel fiksi, buku pelajaran, sejarah, hingga buku pengembangan diri. Visi kami adalah menjembatani antara penulis hebat dengan para pembaca yang haus akan wawasan di seluruh pelosok negeri.
                    </p>

                    <div class="my-10 border-t border-b border-gray-200 py-8 text-center bg-white">
                        <h3 class="text-sm font-black uppercase tracking-[0.2em] text-[#EC1F27] mb-2">Komitmen Kami</h3>
                        <p class="text-lg font-bold text-[#111111] max-w-2xl mx-auto">
                            "Menyediakan akses literatur yang setara, meruntuhkan monopoli pengetahuan, dan memastikan setiap ide dapat menjangkau ruang-ruang diskusi terkecil sekalipun."
                        </p>
                    </div>

                    <p class="mb-4 text-base md:text-lg font-medium text-gray-700">
                        Aplikasi ini dikembangkan untuk memberikan pengalaman belanja buku yang mudah, aman, dan nyaman dari rumah Anda. Dengan fitur <strong class="text-[#111111] bg-yellow-100 px-1 font-bold">Payment at Delivery</strong>, kami memastikan buku Anda sampai di tangan dengan aman sebelum Anda melakukan pembayaran.
                    </p>

                </div>
            </div>

            <!-- Bottom CTA -->
            <div class="mt-16 text-center">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-10 transition-colors duration-300 text-sm">
                    Jelajahi Katalog Kami
                </a>
            </div>

        </div>
    </div>
</x-app-layout>