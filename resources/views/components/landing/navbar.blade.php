<header x-data="{
    open: false,
    hash: window.location.hash,
    isHome: {{ request()->routeIs('home') ? 'true' : 'false' }},
    aktif(target) {
        if (!this.isHome) return false;
        if (target === '') return this.hash !== '#armada' && this.hash !== '#kontak';
        return this.hash === target;
    }
}" @hashchange.window="hash = window.location.hash"
    class="sticky top-0 z-50 mb-0 w-full bg-[#1B4D3E] text-white shadow-md">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Logo --}}
        <a href="{{ route('home') }}" @click="hash = ''" class="flex items-center gap-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ config('app.name') }}"
                class="h-9 w-9 rounded-full object-cover">
            <span class="text-lg font-bold leading-none">{{ config('app.name') }}</span>
        </a>

        {{-- Menu Desktop --}}
        <ul class="hidden items-center gap-2 text-sm md:flex lg:gap-4">
            <li>
                <a href="{{ route('home') }}" @click="hash = ''"
                    :class="aktif('') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:text-[#F0B94A]'"
                    class="rounded-lg px-4 py-2 transition-colors">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('tentang') }}"
                    class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('tentang') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:text-[#F0B94A]' }}">
                    Tentang Kami
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#armada" @click="hash = '#armada'"
                    :class="aktif('#armada') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:text-[#F0B94A]'"
                    class="rounded-lg px-4 py-2 transition-colors">
                    Armada
                </a>
            </li>
            <li>
                <a href="{{ route('rute.jadwal') }}"
                    class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('rute.jadwal') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:text-[#F0B94A]' }}">
                    Rute &amp; Jadwal
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#kontak" @click="hash = '#kontak'"
                    :class="aktif('#kontak') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:text-[#F0B94A]'"
                    class="rounded-lg px-4 py-2 transition-colors">
                    Kontak
                </a>
            </li>
        </ul>

        {{-- Tombol Auth & Hamburger Mobile --}}
        <div class="flex items-center gap-2 text-sm font-semibold">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="rounded-lg bg-[#E2603F] px-4 py-2 transition-colors hover:bg-[#cf5434] sm:px-5">
                    {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'Dashboard' }}
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="rounded-lg border border-white/70 px-4 py-2 transition-colors hover:bg-white/10 sm:px-5">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                    class="rounded-lg bg-[#E2603F] px-4 py-2 transition-colors hover:bg-[#cf5434] sm:px-5">
                    Daftar
                </a>
            @endauth

            {{-- Tombol Menu Mobile --}}
            <button type="button" @click="open = !open" aria-label="Toggle Menu"
                class="ml-1 inline-flex items-center justify-center rounded-lg border border-white/25 p-2 text-white hover:bg-white/10 md:hidden">
                <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" style="display: none;" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Dropdown Menu Mobile --}}
    <div x-show="open" @click.outside="open = false" style="display: none;"
        class="border-t border-white/10 bg-[#174E3F] px-4 py-4 md:hidden">
        <ul class="space-y-1.5 text-sm">
            <li>
                <a href="{{ route('home') }}" @click="open = false; hash = ''"
                    :class="aktif('') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:bg-white/10'"
                    class="block rounded-lg px-3.5 py-2.5">
                    Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('tentang') }}" @click="open = false"
                    class="block rounded-lg px-3.5 py-2.5 {{ request()->routeIs('tentang') ? 'bg-white/15 font-semibold' : 'text-white/90 hover:bg-white/10' }}">
                    Tentang Kami
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#armada" @click="open = false; hash = '#armada'"
                    :class="aktif('#armada') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:bg-white/10'"
                    class="block rounded-lg px-3.5 py-2.5">
                    Armada
                </a>
            </li>
            <li>
                <a href="{{ route('rute.jadwal') }}" @click="open = false"
                    class="block rounded-lg px-3.5 py-2.5 {{ request()->routeIs('rute.jadwal') ? 'bg-white/15 font-semibold' : 'text-white/90 hover:bg-white/10' }}">
                    Rute &amp; Jadwal
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#kontak" @click="open = false; hash = '#kontak'"
                    :class="aktif('#kontak') ? 'bg-white/15 font-semibold text-white' : 'text-white/90 hover:bg-white/10'"
                    class="block rounded-lg px-3.5 py-2.5">
                    Kontak
                </a>
            </li>
        </ul>
    </div>
</header>
