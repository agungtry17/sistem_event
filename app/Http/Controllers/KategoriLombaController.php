<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;

class KategoriLombaController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $kategori = KategoriLomba::with('event')
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->latest()
            ->get();

        return view('admin.kategori', compact('kategori', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();

        return view('admin.kategoricreate', compact('daftarEvent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required|max:100|unique:kategori_lomba,nama,NULL,id,event_id,' . $request->event_id,
            'jarak_km' => 'required|numeric|min:0.1|max:999',
            'biaya' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:1',
            'usia_minimum' => 'required|integer|between:0,100',
            'jenis_kelamin' => 'required|in:umum,putra,putri',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'batas_waktu_menit' => 'nullable|integer|min:1',
            'nomor_dada_mulai' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable',
            'status' => 'required|in:aktif,nonaktif',
        ], [], $this->namaField());

        KategoriLomba::create([
            'event_id' => $request->event_id,
            'nama' => $request->nama,
            'jarak_km' => $request->jarak_km,
            'biaya' => $request->biaya,
            'kuota' => $request->kuota,
            'usia_minimum' => $request->usia_minimum,
            'jenis_kelamin' => $request->jenis_kelamin,
            'waktu_mulai' => $request->waktu_mulai,
            'batas_waktu_menit' => $request->batas_waktu_menit,
            'nomor_dada_mulai' => $request->nomor_dada_mulai,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('admin-kategori.index')->with(['success' => 'Kategori Lomba Berhasil Ditambahkan']);
    }

    public function show(KategoriLomba $kategori)
    {
        $kategori->load('event');

        return view('admin.kategorishow', compact('kategori'));
    }

    public function edit(KategoriLomba $kategori)
    {
        $daftarEvent = Event::latest()->get();

        return view('admin.kategoriedit', compact('kategori', 'daftarEvent'));
    }

    public function update(Request $request, KategoriLomba $kategori): RedirectResponse
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama' => 'required|max:100|unique:kategori_lomba,nama,' . $kategori->id . ',id,event_id,' . $request->event_id,
            'jarak_km' => 'required|numeric|min:0.1|max:999',
            'biaya' => 'required|integer|min:0',
            'kuota' => 'required|integer|min:1',
            'usia_minimum' => 'required|integer|between:0,100',
            'jenis_kelamin' => 'required|in:umum,putra,putri',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'batas_waktu_menit' => 'nullable|integer|min:1',
            'nomor_dada_mulai' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable',
            'status' => 'required|in:aktif,nonaktif',
        ], [], $this->namaField());

        $kategori->update([
            'event_id' => $request->event_id,
            'nama' => $request->nama,
            'jarak_km' => $request->jarak_km,
            'biaya' => $request->biaya,
            'kuota' => $request->kuota,
            'usia_minimum' => $request->usia_minimum,
            'jenis_kelamin' => $request->jenis_kelamin,
            'waktu_mulai' => $request->waktu_mulai,
            'batas_waktu_menit' => $request->batas_waktu_menit,
            'nomor_dada_mulai' => $request->nomor_dada_mulai,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->route('admin-kategori.index')->with(['success' => 'Kategori Lomba Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        $kategori = KategoriLomba::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin-kategori.index')->with(['success' => 'Kategori Lomba Berhasil Dihapus']);
    }

    private function namaField(): array
    {
        return [
            'event_id' => 'event',
            'nama' => 'nama kategori',
            'jarak_km' => 'jarak',
            'usia_minimum' => 'usia minimum',
            'jenis_kelamin' => 'jenis kelamin',
            'waktu_mulai' => 'waktu start',
            'batas_waktu_menit' => 'batas waktu tempuh',
            'nomor_dada_mulai' => 'nomor dada awal',
        ];
    }
}