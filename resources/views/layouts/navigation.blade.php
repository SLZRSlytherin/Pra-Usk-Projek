@if(Auth::user()->role === 'admin')
    <!-- ==========================================
         ADMIN NAVIGATION (SIDEBAR DESKTOP / TOPBAR MOBILE)
         ========================================== -->
    <style>
        /* This pushes the standard Laravel Breeze content to the right so it doesn't hide behind the fixed sidebar */
        @media (min-width: 1024px) {
            .max-w-7xl { max-width: none !important; }
            main > div, header > div { padding-left: 18rem !important; padding-right: 2rem !important; }
        }
    </style>

    <!-- Admin Mobile Topbar (Hidden on Desktop) -->
    <nav x-data="{ open: false }" class="lg:hidden bg-white sticky top-0 z-50">
        <div class="px-4 sm:px-6">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black uppercase tracking-tighter text-[#111111]">
                        BUKU<span class="text-[#EC1F27]">KIRI.</span>
                    </a>
                </div>
                <div class="flex items-center">
                    <button @click="open = ! open" class="p-2 text-[#111111] focus:outline-none focus:bg-gray-50 focus:text-[#EC1F27] transition-colors rounded-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Admin Mobile Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden bg-gray-50 border-t border-gray-200">
            <div class="pt-2 pb-3 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.dashboard') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.categories.*') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Kategori</a>
                <a href="{{ route('admin.books.index') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.books.*') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Buku</a>
                <a href="{{ route('admin.users.index') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.users.*') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Users</a>
                <a href="{{ route('admin.orders.index') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.orders.*') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Pesanan</a>
                <a href="{{ route('admin.messages.index') }}" class="block pl-4 py-3 border-l-[6px] font-black uppercase tracking-widest text-xs {{ request()->routeIs('admin.messages.*') ? 'border-[#EC1F27] text-white bg-[#111111]' : 'border-transparent text-gray-500 hover:text-[#111111]' }}">Pesan</a>
                
                <div class="border-t border-gray-200 mt-4 pt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block pl-4 py-3 border-l-[6px] border-transparent font-black uppercase tracking-widest text-xs text-[#EC1F27]">Log Out</a>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Admin Desktop Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white hidden lg:flex flex-col shadow-[10px_0_20px_rgba(0,0,0,0.03)]">
        <!-- Logo Area -->
        <div class="h-24 flex items-center px-8 border-b-2 border-gray-100 shrink-0">
            <a href="/" class="flex items-center">
                <img src="{{ asset('images/bukukirilogo.png') }}" alt="BukuKiri" class="h-20 w-auto">
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 py-8 flex flex-col gap-2 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Kategori</span>
            </a>
            <a href="{{ route('admin.books.index') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.books.*') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span>Buku</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Pelanggan</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>Pesanan</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="flex items-center gap-4 px-8 py-4 font-black uppercase tracking-widest text-[11px] border-l-[6px] transition-all duration-200 {{ request()->routeIs('admin.messages.*') ? 'border-[#EC1F27] bg-[#111111] text-white' : 'border-transparent text-gray-400 hover:bg-gray-50 hover:text-[#111111] hover:border-[#111111]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span>Pesan</span>
            </a>
        </nav>

        <!-- Admin Profile / Bottom Area -->
        <div class="p-6 border-t-2 border-gray-100 shrink-0">
            <div class="bg-gray-50 border border-gray-200 p-4">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-500 mb-1">Logged in as</p>
                <p class="text-sm font-bold text-[#111111] truncate mb-3">{{ Auth::user()->name }}</p>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-white border-2 border-[#111111] hover:bg-[#EC1F27] hover:border-[#EC1F27] hover:text-white text-[#111111] font-black uppercase tracking-widest text-[10px] py-2 transition-all">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </aside>

@else
    <!-- ==========================================
         CUSTOMER NAVIGATION (TOP NAVBAR)
         ========================================== -->
    <nav x-data="{ open: false }" class="bg-white border-[#EC1F27] sticky top-0 z-50 shadow-md border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-28">
                <div class="flex">
                    <!-- Logo Brand -->
                    <div class="shrink-0 flex items-center mr-8 lg:mr-12">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/bukukirilogo.png') }}" alt="BukuKiri" class="h-20 w-auto">
                    </a>
                    </div>
                    
                    <!-- Desktop Navigation Links -->
                    <div class="hidden space-x-1 lg:space-x-2 sm:-my-px sm:flex items-center">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 lg:px-4 text-[13px] font-extrabold uppercase tracking-[0.1em] transition-all duration-200 h-full border-b-[3px] {{ request()->routeIs('dashboard') ? 'border-[#EC1F27] text-[#EC1F27]' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:border-[#EC1F27]' }}">
                            {{ __('Katalog') }}
                        </a>
                        
                        <a href="{{ route('cart.index') }}" class="inline-flex items-center px-3 lg:px-4 text-[13px] font-extrabold uppercase tracking-[0.1em] transition-all duration-200 h-full border-b-[3px] {{ request()->routeIs('cart.index') ? 'border-[#EC1F27] text-[#EC1F27]' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:border-[#EC1F27]' }}">
                            {{ __('Keranjang') }} 
                            @php $cartCount = \App\Models\Cart::where('user_id', Auth::id())->count(); @endphp
                            @if($cartCount > 0)
                                <span class="ml-1.5 bg-[#EC1F27] text-white text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                            @endif
                        </a>

                        <a href="{{ route('orders.history') }}" class="inline-flex items-center px-3 lg:px-4 text-[13px] font-extrabold uppercase tracking-[0.1em] transition-all duration-200 h-full border-b-[3px] {{ request()->routeIs('orders.history') ? 'border-[#EC1F27] text-[#EC1F27]' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:border-[#EC1F27]' }}">
                            {{ __('Riwayat') }}
                        </a>

                        <a href="{{ route('about') }}" class="inline-flex items-center px-3 lg:px-4 text-[13px] font-extrabold uppercase tracking-[0.1em] transition-all duration-200 h-full border-b-[3px] {{ request()->routeIs('about') ? 'border-[#EC1F27] text-[#EC1F27]' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:border-[#EC1F27]' }}">
                            {{ __('About') }}
                        </a>
                        <a href="{{ route('contact') }}" class="inline-flex items-center px-3 lg:px-4 text-[13px] font-extrabold uppercase tracking-[0.1em] transition-all duration-200 h-full border-b-[3px] {{ request()->routeIs('contact') ? 'border-[#EC1F27] text-[#EC1F27]' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:border-[#EC1F27]' }}">
                            {{ __('Contact') }}
                        </a>
                    </div>
                </div>

                <!-- Profile Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:ms-6 h-full">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-2 py-2 text-[13px] font-extrabold uppercase tracking-[0.1em] text-[#111111] hover:text-[#EC1F27] focus:outline-none transition-all duration-200 group">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4 transition-transform duration-200 group-hover:rotate-180" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="bg-white border border-gray-100 shadow-xl py-1">
                                <x-dropdown-link :href="route('profile.edit')" class="font-bold uppercase text-xs tracking-wider text-[#111111] hover:bg-[#f9f9f9] hover:text-[#EC1F27] transition-colors px-6 py-3">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="font-bold uppercase text-xs tracking-wider text-[#EC1F27] hover:bg-[#f9f9f9] transition-colors px-6 py-3 border-t border-gray-50">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </div>
                        </x-slot>
                    </x-dropdown>
                </div>

                <!-- Hamburger (Mobile) -->
                <div class="-me-2 flex items-center sm:hidden">
                    <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-[#111111] hover:text-[#EC1F27] hover:bg-gray-50 focus:outline-none focus:bg-gray-50 focus:text-[#EC1F27] transition-colors rounded-md">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-100 shadow-lg">
            <div class="pt-2 pb-3 space-y-1">
                <a href="{{ route('dashboard') }}" class="block pl-4 pr-4 py-3 border-l-4 font-black uppercase tracking-widest text-sm {{ request()->routeIs('dashboard') ? 'border-[#EC1F27] text-[#EC1F27] bg-gray-50' : 'border-transparent text-[#111111] hover:text-[#EC1F27] hover:bg-gray-50 transition-colors' }}">
                    {{ __('Dashboard') }}
                </a>
            </div>
            <div class="pt-4 pb-2 border-t border-gray-100 bg-white">
                <div class="px-4 mb-3">
                    <div class="font-black uppercase text-sm text-[#111111] tracking-wide">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block pl-4 pr-4 py-3 border-l-4 border-transparent font-bold uppercase tracking-widest text-xs text-[#111111] hover:text-[#EC1F27] hover:bg-gray-50 transition-colors">
                        {{ __('Profile') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="block pl-4 pr-4 py-3 border-l-4 border-transparent font-bold uppercase tracking-widest text-xs text-[#EC1F27] hover:bg-gray-50 transition-colors">
                            {{ __('Log Out') }}
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endif