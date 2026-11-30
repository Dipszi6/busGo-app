<x-layouts.public>

    <x-landing.hero />
    <x-landing.features />

    <div class="mx-auto max-w-6xl px-4 sm:px-8">

        <x-landing.search-form :action="route('tiket.cari')" :kota="$kota" />
        <section id="armada" class="py-10">
            <h2 class="text-xl font-bold">Kenali Armada Kami</h2>
            <p class="mt-1 text-xs text-[#1B4D3E]/60">Pilihan armada terbaik untuk menemani perjalanan Anda.</p>

            <div class="mt-5 grid gap-4 md:grid-cols-3">
                @foreach ($armada as $item)
                    <x-landing.fleet-card :nama="$item['nama']" :deskripsi="$item['deskripsi']" :warna="$item['warna']" :label="$item['label']"
                        :fasilitas="$item['fasilitas']" :url="$item['url']" />
                @endforeach
            </div>
        </section>

    </div>

    <section id="kontak" class="mx-auto max-w-6xl px-4 pt-12 pb-4 sm:px-6 lg:px-8">
        <div class="grid gap-8 rounded-3xl border border-[#1B4D3E]/10 bg-white p-6 shadow-sm sm:p-10 lg:grid-cols-2">
            {{-- Kiri: Info Kontak & Kantor Pusat --}}
            <div class="space-y-6">
                <div>
                    <h2 class="mt-3 text-2xl font-bold text-[#253C34]">Hubungi Layanan Pelanggan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#64756D]">
                        Butuh bantuan terkait perubahan jadwal, kendala pembayaran Midtrans, atau informasi titik
                        keberangkatan? Tim kami siap membantu.
                    </p>
                </div>

                <div class="space-y-4 text-sm">
                    <div class="rounded-2xl bg-[#F7F2E8]/70 p-4">
                        <p class="text-xs font-semibold text-[#64756D]">Kantor Pusat Operasional</p>
                        <p class="mt-1 font-bold text-[#253C34]">Jl. Perintis Kemerdekaan No. 45, Kota Tegal, Jawa
                            Tengah</p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-[#F7F2E8]/70 p-4">
                            <p class="text-xs font-semibold text-[#64756D]">WhatsApp CS (24 Jam)</p>
                            <p class="mt-1 font-bold text-[#174E3F]">+62 812-3456-7890</p>
                        </div>
                        <div class="rounded-2xl bg-[#F7F2E8]/70 p-4">
                            <p class="text-xs font-semibold text-[#64756D]">Email Resmi</p>
                            <p class="mt-1 font-bold text-[#174E3F]">tiket@busgo.id</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-3" x-data="{ aktif: 1 }">
                <h3 class="text-base font-bold text-[#253C34] mb-4">Pertanyaan yang Sering Diajukan</h3>

                @foreach ([
        1 => ['tanya' => 'Bagaimana cara mendapatkan E-Tiket setelah membayar?', 'jawab' => 'Begitu pembayaran di Midtrans terkonfirmasi lunas, E-Tiket PDF otomatis dikirim ke email Anda dan juga dapat diunduh langsung melalui menu Dashboard / Riwayat Pemesanan.'],
        2 => ['tanya' => 'Berapa batas waktu pembayaran tiket?', 'jawab' => 'Selesaikan pembayaran sebelum jadwal keberangkatan bus dimulai. Pesanan yang melewati waktu keberangkatan tanpa pembayaran akan otomatis dibatalkan sistem.'],
        3 => ['tanya' => 'Apakah bisa memilih nomor kursi sendiri?', 'jawab' => 'Bisa. Anda dapat memilih posisi kursi yang masih tersedia secara langsung pada denah kabin bus sebelum melanjutkan ke pembayaran.'],
    ] as $no => $faq)
                    <div class="rounded-2xl border border-[#174E3F]/10 bg-[#F6F9F7]/60">
                        <button type="button"
                            @click="aktif = (aktif === {{ $no }} ? 0 : {{ $no }})"
                            class="flex w-full items-center justify-between px-5 py-4 text-left text-xs font-bold text-[#253C34] sm:text-sm">
                            <span>{{ $faq['tanya'] }}</span>
                            <span class="ml-3 text-[#174E3F]" x-text="aktif === {{ $no }} ? '−' : '+'"></span>
                        </button>
                        <div x-show="aktif === {{ $no }}"
                            class="px-5 pb-4 text-xs leading-relaxed text-[#64756D]">
                            {{ $faq['jawab'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.public>
