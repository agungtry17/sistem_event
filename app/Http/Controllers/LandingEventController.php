<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HasilLomba;
use Illuminate\Http\Request;

class LandingEventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::where('status', 'published')
            ->when($request->search, fn ($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->orderBy('start_date')
            ->paginate(6)
            ->withQueryString();

        return view('landing.event', compact('events'));
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)
            ->whereIn('status', ['published', 'finished'])
            ->firstOrFail();

        $kategoriList = $event->kategori()
            ->withCount(['pendaftaran' => fn ($q) => $q->whereIn('status_bayar', ['pending', 'lunas'])])
            ->orderBy('jarak_km')
            ->get();

        $hasilLists = [];
        foreach ($kategoriList as $kategori) {
            $hasilLists[$kategori->id] = HasilLomba::whereHas('pendaftaran.kategori', function ($q) use ($event) {
                $q->where('event_id', $event->id);
            })
            ->whereHas('pendaftaran', function ($q) use ($kategori) {
                $q->where('kategori_id', $kategori->id);
            })
            ->whereIn('status', ['finish', 'dnf', 'dns', 'dsq'])
            ->with(['pendaftaran.peserta', 'pendaftaran.kategori'])
            ->orderBy('waktu_tempuh_detik', 'asc')
            ->paginate(100)
            ->appends(['tab' => 'hasil', 'kategori' => $kategori->id]);
        }

        return view('landing.eventshow', compact('event', 'kategoriList', 'hasilLists'));
    }
}