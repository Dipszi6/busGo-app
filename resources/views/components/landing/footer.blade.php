<footer id="kontak" class="mt-16 bg-[#174E3F] text-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Kolom 1: Brand & Tagline --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo {{ config('app.name') }}"
                        class="h-9 w-9 rounded-full">
                    <span class="text-lg font-bold tracking-tight text-white">BusGo</span>
                </a>
                <p class="text-xs leading-relaxed text-white/75">
                    Platform pemesanan tiket bus antarkota dengan pemilihan kursi langsung, E-Tiket instan, dan
                    pembayaran digital yang aman.
                </p>
            </div>

            {{-- Kolom 2: Navigasi Cepat --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#DDEAE3]">Navigasi</h3>
                <ul class="mt-4 space-y-2.5 text-xs text-white/80">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('tiket.cari') }}" class="hover:text-white transition">Cari Jadwal & Tiket</a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard Akun</a>
                        </li>
                        <li>
                            <a href="{{ route('riwayat.index') }}" class="hover:text-white transition">Riwayat Pemesanan</a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="hover:text-white transition">Daftar Penumpang</a>
                        </li>
                    @endauth
                </ul>
            </div>

            {{-- Kolom 3: Bantuan & Kontak --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#DDEAE3]">Layanan Pelanggan</h3>
                <ul class="mt-4 space-y-2.5 text-xs text-white/80">
                    <li class="flex items-start gap-2.5">
                        <span class="font-semibold text-white">Email:</span>
                        <a href="mailto:tiket@busgo.id" class="hover:text-white transition">tiket@busgo.id</a>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="font-semibold text-white">WhatsApp:</span>
                        <span>+62 812-3456-7890</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="font-semibold text-white">Operasional:</span>
                        <span>Senin – Minggu, 06.00 – 22.00 WIB</span>
                    </li>
                </ul>
            </div>

            {{-- Kolom 4: Pembayaran & Jaminan --}}
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#DDEAE3]">Metode Pembayaran</h3>
                <p class="mt-4 text-xs leading-relaxed text-white/75">
                    Transaksi diproses otomatis dan terenkripsi melalui gerbang pembayaran resmi:
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach (['QRIS', 'Virtual Account', 'GoPay', 'Transfer Bank'] as $metode)
                        <span
                            class="rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-[11px] font-semibold text-white/90">
                            {{ $metode }}
                        </span>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div
            class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-[11px] text-white/70 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'BusGo') }}. Seluruh hak cipta dilindungi.</p>
            <p>E-Tiket Resmi &bull; Terintegrasi Midtrans Payment Gateway</p>
        </div>
    </div>
</footer>
