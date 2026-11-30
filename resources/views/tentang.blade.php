<x-layouts.public title="Tentang Kami">
    {{-- Hero Section --}}
    <section class="bg-[#174E3F] py-16 text-white">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <span class="inline-block rounded-full bg-white/10 px-3.5 py-1 text-xs font-semibold text-[#DDEAE3]">
                Profil Perusahaan
            </span>
            <h1 class="mt-4 max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl">
                Menghubungkan Perjalanan Antarkota dengan Kenyamanan Modern
            </h1>
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                PT BusGo Transportasi Nusantara adalah layanan transportasi bus antarkota antarprovinsi (AKAP) yang
                mengintegrasikan pemesanan kursi real-time, E-Tiket digital instan, dan armada berstandar tinggi.
            </p>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8 space-y-12">
        {{-- Statistik Operasional dari Database --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-6 text-center shadow-sm">
                <p class="text-3xl font-bold text-[#174E3F]">{{ $statistik['kota'] }}+</p>
                <p class="mt-1 text-xs font-semibold text-[#64756D]">Kota Terjangkau</p>
            </div>
            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-6 text-center shadow-sm">
                <p class="text-3xl font-bold text-[#DF603F]">{{ $statistik['rute'] }}</p>
                <p class="mt-1 text-xs font-semibold text-[#64756D]">Rute Perjalanan</p>
            </div>
            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-6 text-center shadow-sm">
                <p class="text-3xl font-bold text-[#174E3F]">{{ $statistik['armada'] }}</p>
                <p class="mt-1 text-xs font-semibold text-[#64756D]">Unit Armada Aktif</p>
            </div>
            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-6 text-center shadow-sm">
                <p class="text-3xl font-bold text-[#253C34]">24/7</p>
                <p class="mt-1 text-xs font-semibold text-[#64756D]">Reservasi & E-Tiket</p>
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-8 shadow-sm">
                <span class="rounded-lg bg-[#DDEAE3] px-3 py-1 text-xs font-bold text-[#174E3F]">Visi Kami</span>
                <h2 class="mt-4 text-xl font-bold text-[#253C34]">
                    Menjadi Standar Baru Transportasi Darat Digital di Indonesia
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-[#64756D]">
                    Menghadirkan pengalaman perjalanan darat yang aman, tepat waktu, dan transparan sejak tahap
                    pemilihan kursi hingga penumpang tiba di terminal tujuan.
                </p>
            </div>

            <div class="rounded-2xl border border-[#174E3F]/10 bg-white p-8 shadow-sm">
                <span class="rounded-lg bg-[#F6E1D8] px-3 py-1 text-xs font-bold text-[#DF603F]">Misi Kami</span>
                <ul class="mt-4 space-y-2.5 text-sm text-[#253C34]">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#174E3F]"></span>
                        <span>Menyediakan pilihan kelas armada (Executive, Sleeper, hingga First Class) yang terawat
                            berkala.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#174E3F]"></span>
                        <span>Memangkas antrean loket melalui sistem E-Tiket QR dan pembayaran digital otomatis.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#174E3F]"></span>
                        <span>Mengutamakan keselamatan kru dan kenyamanan penumpang di setiap kilometer
                            perjalanan.</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- CTA ke Rute & Jadwal --}}
        <div
            class="flex flex-col items-center justify-between gap-4 rounded-2xl bg-[#174E3F] p-8 text-white sm:flex-row">
            <div>
                <h3 class="text-lg font-bold">Siap Merencanakan Perjalanan Berikutnya?</h3>
                <p class="mt-1 text-xs text-white/80">Cek jadwal keberangkatan dan pilih kursi favoritmu sekarang.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('rute.jadwal') }}"
                    class="rounded-xl border border-white/25 px-5 py-2.5 text-xs font-bold text-white hover:bg-white/10 transition">
                    Lihat Rute & Jadwal
                </a>
                <a href="{{ route('home') }}"
                    class="rounded-xl bg-[#DF603F] px-5 py-2.5 text-xs font-bold text-white hover:bg-[#cb5436] transition">
                    Pesan Tiket
                </a>
            </div>
        </div>
    </div>
</x-layouts.public>
