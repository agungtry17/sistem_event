<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class JerseyController extends Controller
{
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

        $urutan = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', '2XL', 'XXXL', '3XL', '4XL', '5XL'];

        $peringkat = function ($ukuran) use ($urutan) {
            if ($ukuran === '-') return 1000;          // "belum diisi" paling akhir
            $i = array_search($ukuran, $urutan);
            return $i === false ? 500 : $i;            // ukuran tak dikenal sebelum "-"
        };

        $baris = $pendaftaran
            ->groupBy(function ($p) {
                $u = strtoupper(trim($p->peserta->ukuran_jersey ?? ''));
                return $u === '' ? '-' : $u;
            })
            ->sortKeysUsing(fn ($a, $b) => [$peringkat($a), $a] <=> [$peringkat($b), $b])
            ->map(function ($grup, $ukuran) use ($kategori) {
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

        $ringkasan = [
            'total'     => $pendaftaran->count(),
            'sudah'     => $pendaftaran->where('status_racepack', 'sudah')->count(),
            'tanpa'     => $baris->firstWhere('ukuran', '-')['total'] ?? 0,
            'terbanyak' => $baris->where('ukuran', '!=', '-')->sortByDesc('total')->first()['ukuran'] ?? '-',
        ];
        $ringkasan['belum'] = $ringkasan['total'] - $ringkasan['sudah'];

        return view('Admin.jersey', compact(
            'daftarEvent', 'eventId', 'kategori', 'baris', 'totalKategori', 'ringkasan'
        ));
    }
}