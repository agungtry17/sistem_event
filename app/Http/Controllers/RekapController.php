<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function pendaftar(Request $request)
    {
        $eventList = Event::orderByDesc('id')->get();
        $event = $request->event
            ? ($eventList->firstWhere('id', (int) $request->event) ?? $eventList->first())
            : $eventList->first();

        $kategori = collect();
        $total = [];

        if ($event) {
            $kategori = KategoriLomba::where('event_id', $event->id)
                ->orderBy('nama')
                ->withCount([
                    'pendaftaran as total',
                    'pendaftaran as lunas'          => fn ($q) => $q->where('status_bayar', 'lunas'),
                    'pendaftaran as menunggu'       => fn ($q) => $q->where('status_bayar', 'menunggu'),
                    'pendaftaran as batal'          => fn ($q) => $q->where('status_bayar', 'batal'),
                    'pendaftaran as racepack_sudah' => fn ($q) => $q->where('status_racepack', 'sudah'),
                    'pendaftaran as hadir'          => fn ($q) => $q->whereNotNull('checkin_at'),
                ])
                ->get();

            $total = [
                'kuota'          => $kategori->sum('kuota'),
                'total'          => $kategori->sum('total'),
                'lunas'          => $kategori->sum('lunas'),
                'menunggu'       => $kategori->sum('menunggu'),
                'batal'          => $kategori->sum('batal'),
                'racepack_sudah' => $kategori->sum('racepack_sudah'),
                'hadir'          => $kategori->sum('hadir'),
            ];
        }

        return view('Admin.rekappendaftar', compact('eventList', 'event', 'kategori', 'total'));
    }

    public function pendapatan(Request $request)
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ], [
            'sampai.after_or_equal' => 'Tanggal sampai harus sama dengan atau setelah tanggal dari.',
        ]);

        $eventList = Event::orderByDesc('id')->get();

        $eventDefault = Pembayaran::with('pendaftaran.kategori')->latest('id')->first()?->pendaftaran?->kategori?->event_id;

        $event = $request->event
            ? ($eventList->firstWhere('id', (int) $request->event) ?? $eventList->first())
            : ($eventList->firstWhere('id', $eventDefault) ?? $eventList->first());

        $ringkasan = ['pendapatan' => 0, 'transaksi' => 0, 'menunggu_rp' => 0, 'menunggu' => 0, 'ditolak' => 0];
        $kategori = collect();
        $metode = collect();

        if ($event) {
            $pembayaran = Pembayaran::with('pendaftaran.kategori')
                ->whereHas('pendaftaran.kategori', fn ($q) => $q->where('event_id', $event->id))
                ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal_bayar', '>=', $d))
                ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal_bayar', '<=', $d))
                ->get();

            $ok = $pembayaran->where('status', 'diverifikasi');
            $menunggu = $pembayaran->where('status', 'menunggu');

            $ringkasan = [
                'pendapatan'  => $ok->sum('jumlah'),
                'transaksi'   => $ok->count(),
                'menunggu_rp' => $menunggu->sum('jumlah'),
                'menunggu'    => $menunggu->count(),
                'ditolak'     => $pembayaran->where('status', 'ditolak')->count(),
            ];

            $kategori = KategoriLomba::where('event_id', $event->id)
                ->orderBy('nama')
                ->get()
                ->map(function ($k) use ($pembayaran) {
                    $milik = $pembayaran->filter(fn ($p) => $p->pendaftaran?->kategori_id === $k->id);
                    $lunas = $milik->where('status', 'diverifikasi');

                    return (object) [
                        'nama'        => $k->nama,
                        'biaya'       => $k->biaya,
                        'transaksi'   => $lunas->count(),
                        'pendapatan'  => $lunas->sum('jumlah'),
                        'menunggu_rp' => $milik->where('status', 'menunggu')->sum('jumlah'),
                    ];
                });

            $metode = $ok->groupBy('metode')->map(fn ($g) => [
                'transaksi' => $g->count(),
                'total'     => $g->sum('jumlah'),
            ]);
        }

        return view('Admin.rekappendapatan', compact('eventList', 'event', 'ringkasan', 'kategori', 'metode'));
    }
}