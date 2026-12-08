<?php

namespace App\Http\Controllers;

use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NomorDadaController extends Controller
{
    public function index(Request $request)
    {
        $daftarKategori = KategoriLomba::with('event')->get();

        $daftar = Pendaftaran::with(['peserta', 'kategori.event'])
            ->where('status_bayar', 'lunas')
            ->when($request->kategori_id, fn ($q, $id) => $q->where('kategori_id', $id))
            ->get()
            ->sortBy(fn ($p) => [$p->kategori_id, (int) $p->nomor_dada])
            ->values();

        $belumBernomor = $daftar->whereNull('nomor_dada')->count();

        return view('admin.nomordada', compact('daftarKategori', 'daftar', 'belumBernomor'));
    }

    public function generate(): RedirectResponse
    {
        $daftar = Pendaftaran::where('status_bayar', 'lunas')
            ->whereNull('nomor_dada')
            ->orderBy('id')
            ->get();

        $daftar->each->berikanNomorDada();

        return redirect()->route('admin-nomordada.index')
            ->with(['success' => $daftar->count() . ' nomor dada berhasil dibuat']);
    }
}
