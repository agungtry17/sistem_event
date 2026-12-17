<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use App\Models\Sponsor;

class HomeController extends Controller
{
    public function index()
    {
        // event unggulan untuk hero
        $featured = Event::where('status', 'published')
            ->where('is_featured', true)
            ->first();

        // event terdekat
        $eventList = Event::where('status', 'published')
            ->whereDate('end_date', '>=', now())
            ->orderBy('start_date')
            ->get();

        // kategori milik event unggulan + jumlah peserta lunas
        $kategoriList = $featured
            ? KategoriLomba::where('event_id', $featured->id)
                ->withCount(['pendaftaran as terdaftar' => fn ($q) => $q->where('status_bayar', 'lunas')])
                ->get()
            : collect();

        $sponsorList = $featured
            ? Sponsor::where('event_id', $featured->id)
                ->where('status', 'aktif')
                ->orderBy('urutan')
                ->get()
            : collect();

        return view('Landing.home', [
            'featured'      => $featured,
            'eventList'     => $eventList,
            'kategoriList'  => $kategoriList,
            'sponsorList'   => $sponsorList,
            'totalEvent'    => Event::where('status', 'published')->count(),
            'totalKategori' => KategoriLomba::count(),
            'totalPeserta'  => Pendaftaran::where('status_bayar', 'lunas')->count(),
        ]);
    }
}