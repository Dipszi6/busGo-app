<x-layouts.public title="Rute & Jadwal Keberangkatan">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[#253C34]">Rute & Jadwal Keberangkatan</h1>
            <p class="mt-1 text-sm text-[#64756D]">
                Daftar seluruh trayek aktif, pilihan kelas armada, jam keberangkatan, dan tarif reguler BusGo.
            </p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-[#1B4D3E]/10 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#1B4D3E]/10 bg-[#F6F9F7] text-xs font-bold uppercase text-[#1B4D3E]">
                        <tr>
                            <th class="px-6 py-4">Rute & Terminal</th>
                            <th class="px-6 py-4">Armada & Kelas</th>
                            <th class="px-6 py-4">Jam Berangkat</th>
                            <th class="px-6 py-4">Harga Mulai</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1B4D3E]/10">
                        @forelse ($jadwal as $item)
                            <tr class="hover:bg-[#F7F2E8]/40 transition">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-[#253C34]">
                                        {{ $item->rute->terminalAsal->kota->nama }}
                                        <span class="mx-1 text-[#E2603F]">&rarr;</span>
                                        {{ $item->rute->terminalTujuan->kota->nama }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-[#64756D]">
                                        {{ $item->rute->terminalAsal->nama }} &rarr;
                                        {{ $item->rute->terminalTujuan->nama }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-[#253C34]">{{ $item->bus->nama }}</p>
                                    <span
                                        class="mt-1 inline-block rounded-full bg-[#DCE8E0] px-2.5 py-0.5 text-[11px] font-semibold text-[#1B4D3E]">
                                        {{ $item->bus->kelas }} ({{ $item->bus->denah }})
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-bold text-[#174E3F]">{{ $item->jam_berangkat_tampil }} WIB</p>
                                    <p class="text-xs text-[#64756D]">Estimasi {{ $item->rute->durasi_tampil }}</p>
                                </td>
                                <td class="px-6 py-4 font-bold text-[#E2603F]">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tiket.cari', [
                                        'asal' => $item->rute->terminalAsal->kota->nama,
                                        'tujuan' => $item->rute->terminalTujuan->kota->nama,
                                        'tanggal' => now()->addDay()->toDateString(),
                                        'penumpang' => 1,
                                    ]) }}"
                                        class="inline-block rounded-xl bg-[#1B4D3E] px-4 py-2 text-xs font-bold text-white hover:bg-[#143b2f] transition">
                                        Pilih Jadwal &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-[#64756D]">
                                    Belum ada jadwal aktif yang tersedia saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.public>
