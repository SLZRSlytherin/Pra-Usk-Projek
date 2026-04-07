<x-app-layout>
 <div class="py-16 bg-white min-h-screen">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Sharp, Elegant Flash Message -->
            @if(session('success'))
                <div class="bg-[#111111] text-white px-6 py-4 mb-8 flex items-center justify-between border-l-4 border-[#EC1F27] shadow-sm">
                    <span class="font-bold tracking-wide text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Ideological Intro Text -->
            <div class="mb-10 border-l-4 border-[#EC1F27] pl-6">
                <p class="text-xl font-extrabold text-[#111111] leading-snug mb-2">
                    Punya pertanyaan, keluhan, atau request literatur?
                </p>
                <p class="text-gray-600 font-medium text-base">
                    Jangan ragu untuk mengirimkan pesan kepada Admin melalui saluran di bawah ini. Kritik, saran, dan suara Anda adalah bagian dari gerakan kita.
                </p>
            </div>

            <!-- Brutalist/Flat Form Container -->
            <div class="bg-gray-50 border border-gray-200 p-6 md:p-10 relative">
                
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Subjek / Topik</label>
                        <input type="text" name="subject" class="w-full bg-white border-2 border-gray-200 text-[#111111] font-medium py-3 px-4 focus:outline-none focus:border-[#111111] focus:ring-0 transition-colors rounded-none placeholder-gray-400" placeholder="Contoh: Request Buku Koding" required>
                    </div>

                    <div class="mb-8">
                        <label class="block text-[#111111] text-xs font-black uppercase tracking-[0.15em] mb-2">Pesan Anda</label>
                        <textarea name="message" rows="6" class="w-full bg-white border-2 border-gray-200 text-[#111111] font-medium py-3 px-4 focus:outline-none focus:border-[#111111] focus:ring-0 transition-colors rounded-none placeholder-gray-400 resize-y" placeholder="Tuliskan pesan detail Anda di sini..." required></textarea>
                    </div>

                    <div class="flex items-center justify-end border-t border-gray-200 pt-8 mt-2">
                        <button type="submit" class="w-full md:w-auto flex justify-center items-center gap-3 bg-[#111111] hover:bg-[#EC1F27] text-white font-black uppercase tracking-[0.15em] py-4 px-10 transition-colors duration-300 text-sm focus:outline-none">
                            <span>Kirim Pesan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </form>

            </div>

            <!-- Optional Contact Detail Footer (Adds authenticity to the layout) -->
            <div class="mt-12 text-center text-sm font-bold text-gray-400 uppercase tracking-widest">
                <p>Respons Admin maksimal 1x24 Jam Hari Kerja.</p>
            </div>

        </div>
    </div>
</x-app-layout>