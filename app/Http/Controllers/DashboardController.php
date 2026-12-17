<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $eventId = $request->event_id;
        $daftarEvent = Event::latest()->get();

        // semua hitungan dibatasi ke event terpilih (kosong = semua event)
        $pendaftaran = fn () => Pendaftaran::query()
            ->when($eventId, fn ($q, $id) => $q->whereHas('kategori', fn ($k) => $k->where('event_id', $id)));

        $pembayaran = fn () => Pembayaran::query()
            ->when($eventId, fn ($q, $id) => $q->whereHas('pendaftaran.kategori', fn ($k) => $k->where('event_id', $id)));

        $totalPendaftar     = $pendaftaran()->count();
        $totalLunas         = $pendaftaran()->where('status_bayar', 'lunas')->count();
        $racepackSudah      = $pendaftaran()->where('status_racepack', 'sudah')->count();
        $menungguVerifikasi = $pembayaran()->where('status', 'menunggu')->count();
        $totalPendapatan    = $pembayaran()->where('status', 'diverifikasi')->sum('jumlah');
        $persenRacepack     = $totalLunas > 0 ? round($racepackSudah / $totalLunas * 100) : 0;

        // grafik pendaftaran 14 hari terakhir
        $hari = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());

        $perHari = $pendaftaran()
            ->where('created_at', '>=', $hari->first())
            ->get(['created_at'])
            ->groupBy(fn ($p) => $p->created_at->format('Y-m-d'))
            ->map->count();

        $labelGrafik = $hari->map(fn ($d) => $d->translatedFormat('d M'))->all();
        $dataGrafik  = $hari->map(fn ($d) => $perHari[$d->format('Y-m-d')] ?? 0)->all();

        // kuota terisi per kategori
        $kategori = KategoriLomba::with('event')
            ->withCount('pendaftaran')
            ->when($eventId, fn ($q, $id) => $q->where('event_id', $id))
            ->orderBy('event_id')
            ->orderBy('jarak_km')
            ->get();

        $terbaru = $pendaftaran()->with(['peserta', 'kategori.event'])->latest()->take(5)->get();
        $grafikStatus = [
            'label' => ['Lunas', 'Menunggu', 'Batal'],
            'data'  => [
                $pendaftaran()->where('status_bayar', 'lunas')->count(),
                $pendaftaran()->where('status_bayar', 'menunggu')->count(),
                $pendaftaran()->where('status_bayar', 'batal')->count(),
            ],
        ];

        return view('Admin.dashboard', compact(
            'daftarEvent', 'totalPendaftar', 'totalLunas', 'racepackSudah', 'menungguVerifikasi',
            'totalPendapatan', 'persenRacepack', 'labelGrafik', 'dataGrafik', 'kategori', 'terbaru',
            'grafikStatus'
        ));
    }
}