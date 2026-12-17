<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class JerseyController extends Controller
{
    // ukuran standar yang selalu tampil (sesuai pilihan di form peserta)
    private const UKURAN_STANDAR = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    private const URUTAN = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', '2XL', 'XXXL', '3XL', '4XL', '5XL'];

    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();
        $eventId = $request->event_id ?: $daftarEvent->first()?->id;

        $kategori = KategoriLomba::where('event_id', $eventId)
            ->orderBy('jarak_km')
            ->get();

        $pendaftaran = Pendaftaran::with('peserta')
            ->where('status_bayar', 'lunas')
            ->whereIn('kategori_id', $kategori->pluck('id'))
            ->get();

        // normalisasi ukuran: kosong jadi '-'
        $ukuranDari = function ($p) {
            $u = strtoupper(trim($p->peserta->ukuran_jersey ?? ''));
            return $u === '' ? '-' : $u;
        };

        $peringkat = function ($ukuran) {
            if ($ukuran === '-') return 1000;                     // "belum diisi" paling akhir
            $i = array_search($ukuran, self::URUTAN);
            return $i === false ? 500 : $i;                       // ukuran tak dikenal sebelum "-"
        };

        $grupPerUkuran = $pendaftaran->groupBy($ukuranDari);

        // ukuran standar selalu tampil (walau 0) + ukuran lain yang ada di data
        $semuaUkuran = collect(self::UKURAN_STANDAR)
            ->merge($grupPerUkuran->keys())
            ->unique();

        $baris = $semuaUkuran
            ->sortBy(fn ($u) => [$peringkat($u), $u])
            ->map(function ($ukuran) use ($grupPerUkuran, $kategori) {
                $grup = $grupPerUkuran->get($ukuran, collect());

                return [
                    'ukuran'       => $ukuran,
                    'per_kategori' => $kategori->mapWithKeys(
                        fn ($k) => [$k->id => $grup->where('kategori_id', $k->id)->count()]
                    ),
                    'total'        => $grup->count(),
                    'sudah'        => $grup->where('status_racepack', 'sudah')->count(),
                ];
            })
            ->values();

        $totalKategori = $kategori->mapWithKeys(
            fn ($k) => [$k->id => $pendaftaran->where('kategori_id', $k->id)->count()]
        );

        // ukuran terbanyak: tampilkan semua yang seri, '-' kalau belum ada data
        $bukanKosong = $baris->where('ukuran', '!=', '-');
        $maks = $bukanKosong->max('total');

        $ringkasan = [
            'total'     => $pendaftaran->count(),
            'sudah'     => $pendaftaran->where('status_racepack', 'sudah')->count(),
            'tanpa'     => $baris->firstWhere('ukuran', '-')['total'] ?? 0,
            'terbanyak' => $maks > 0
                ? $bukanKosong->where('total', $maks)->pluck('ukuran')->implode(', ')
                : '-',
        ];
        $ringkasan['belum'] = $ringkasan['total'] - $ringkasan['sudah'];

        return view('Admin.jersey', compact(
            'daftarEvent', 'eventId', 'kategori', 'baris', 'totalKategori', 'ringkasan'
        ));
    }
}