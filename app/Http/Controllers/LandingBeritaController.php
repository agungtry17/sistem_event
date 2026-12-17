<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class LandingBeritaController extends Controller
{
    public function index(Request $request)
    {
        $beritaList = Berita::with(['event', 'penulis'])
            ->where('status', 'terbit')
            ->where(function ($query) {
                $query->whereNull('terbit_at')
                    ->orWhere('terbit_at', '<=', now());
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $search = $request->search;
                    $query->where('judul', 'like', "%{$search}%")
                        ->orWhere('ringkasan', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('terbit_at')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('landing.berita', compact('beritaList'));
    }

    public function show(string $slug)
    {
        $berita = Berita::with(['event', 'penulis'])
            ->where('slug', $slug)
            ->where('status', 'terbit')
            ->where(function ($query) {
                $query->whereNull('terbit_at')
                    ->orWhere('terbit_at', '<=', now());
            })
            ->firstOrFail();

        $beritaTerkait = Berita::with(['event'])
            ->whereKeyNot($berita->id)
            ->where('status', 'terbit')
            ->where(function ($query) {
                $query->whereNull('terbit_at')
                    ->orWhere('terbit_at', '<=', now());
            })
            ->orderByDesc('terbit_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('landing.beritadetail', compact('berita', 'beritaTerkait'));
    }
}
