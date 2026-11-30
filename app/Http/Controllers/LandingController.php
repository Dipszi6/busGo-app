<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Jadwal;
use App\Models\Kota;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $urutanKelas = ['Executive', 'Sleeper', 'First Class'];

        $busPerKelas = Bus::all()->groupBy('kelas');

        $armada = collect($urutanKelas)
            ->filter(fn(string $kelas) => $busPerKelas->has($kelas))
            ->values()
            ->map(function (string $kelas, int $index) use ($busPerKelas) {
                $daftarBus = $busPerKelas->get($kelas);
                $contohBus = $daftarBus->first();

                // Cari 1 jadwal aktif untuk kelas ini sebagai rute default saat "Lihat detail ->" diklik
                $jadwalContoh = Jadwal::with(['rute.terminalAsal.kota', 'rute.terminalTujuan.kota'])
                    ->whereIn('bus_id', $daftarBus->pluck('id'))
                    ->where('aktif', true)
                    ->first();

                $url = $jadwalContoh
                    ? route('tiket.cari', [
                        'asal'      => $jadwalContoh->rute->terminalAsal->kota->nama,
                        'tujuan'    => $jadwalContoh->rute->terminalTujuan->kota->nama,
                        'tanggal'   => now()->addDay()->toDateString(),
                        'penumpang' => 1,
                        'kelas'     => [$kelas],
                    ])
                    : '#cari-tiket';

                return [
                    'nama'      => str_ends_with($kelas, 'Class') ? $kelas : "{$kelas} Class",
                    'deskripsi' => $contohBus->deskripsi ?: "Armada kelas {$kelas} dengan kenyamanan terbaik.",
                    'label'     => "{$contohBus->kapasitas} Kursi • Denah {$contohBus->denah}",
                    'fasilitas' => array_slice($contohBus->fasilitas ?? [], 0, 3),
                    'warna'     => $index % 2 === 1 ? 'oranye' : 'hijau',
                    'url'       => $url,
                ];
            });

        return view('landing', [
            'armada' => $armada,
            'kota'   => Kota::orderBy('nama')->pluck('nama'),
        ]);
    }
}
