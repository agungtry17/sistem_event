<?php

namespace App\Http\Controllers;

use App\Models\Event;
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

        return view('landing.eventshow', compact('event', 'kategoriList'));
    }
}