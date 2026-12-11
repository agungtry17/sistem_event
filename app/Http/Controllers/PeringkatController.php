<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HasilLomba;
use App\Models\KategoriLomba;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class PeringkatController extends Controller
{
    // peringkat keseluruhan per event
    public function index(Request $request)
    {
        $eventList = Event::orderByDesc('id')->get();

        // event terpilih, atau event terbaru kalau belum memilih
        $event = $eventList->firstWhere('id', (int) $request->event) ?? $eventList->first();

        $peringkat = collect();
        $rekap = collect();

        if ($event) {
            $peringkat = HasilLomba::with(['pendaftaran.peserta', 'pendaftaran.kategori'])
                ->where('status', 'finish')
                ->whereNotNull('waktu_tempuh_detik')
                ->whereHas('pendaftaran.kategori', fn ($k) => $k->where('event_id', $event->id))
                ->orderBy('waktu_tempuh_detik')
                ->get();

            $this->beriPeringkat($peringkat);

            $rekap = HasilLomba::whereHas('pendaftaran.kategori', fn ($k) => $k->where('event_id', $event->id))
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
        }

        return view('Admin.peringkat', compact('eventList', 'event', 'peringkat', 'rekap'));
    }

    // peringkat per kategori lomba
    public function perKategori(Request $request)
    {
        $kategoriList = KategoriLomba::with('event')->orderBy('event_id')->orderBy('nama')->get();

        // kategori terpilih, atau kategori pertama kalau belum memilih
        $kategori = $kategoriList->firstWhere('id', (int) $request->kategori) ?? $kategoriList->first();

        $peringkat = collect();
        $rekap = collect();

        if ($kategori) {
            $peringkat = HasilLomba::with('pendaftaran.peserta')
                ->where('status', 'finish')
                ->whereNotNull('waktu_tempuh_detik')
                ->whereHas('pendaftaran', fn ($p) => $p->where('kategori_id', $kategori->id))
                ->orderBy('waktu_tempuh_detik')
                ->get();

            $this->beriPeringkat($peringkat);

            $rekap = HasilLomba::whereHas('pendaftaran', fn ($p) => $p->where('kategori_id', $kategori->id))
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');
        }

        return view('Admin.peringkatkategori', compact('kategoriList', 'kategori', 'peringkat', 'rekap'));
    }

    // peringkat sama untuk waktu yang sama (1, 2, 2, 4) + selisih dari juara
    private function beriPeringkat(Collection $hasil): void
    {
        $peringkat = 0;
        $waktuSebelumnya = null;
        $tercepat = $hasil->first()->waktu_tempuh_detik ?? 0;

        foreach ($hasil->values() as $i => $h) {
            if ($h->waktu_tempuh_detik !== $waktuSebelumnya) {
                $peringkat = $i + 1;
                $waktuSebelumnya = $h->waktu_tempuh_detik;
            }

            $h->peringkat = $peringkat;

            $selisih = $h->waktu_tempuh_detik - $tercepat;
            $h->selisih_format = $selisih === 0
                ? '-'
                : sprintf('+%02d:%02d:%02d', intdiv($selisih, 3600), intdiv($selisih % 3600, 60), $selisih % 60);
        }
    }
}