<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriLombaController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $kategori = KategoriLomba::with('event')
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->latest()
            ->get();

        return view('Admin.kategori', compact('kategori', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();

        return view('Admin.kategoricreate', compact('daftarEvent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'          => 'required|exists:events,id',
            'nama'              => 'required|max:100|unique:kategori_lomba,nama,NULL,id,event_id,' . $request->event_id,
            'jarak_km'          => 'required|numeric|min:0.1|max:999',
            'biaya'             => 'required|integer|min:0',
            'kuota'             => 'required|integer|min:1',
            'usia_minimum'      => 'required|integer|between:0,100',
            'jenis_kelamin'     => 'required|in:umum,putra,putri',
            'waktu_mulai'       => 'nullable|date_format:H:i',
            'batas_waktu_menit' => 'nullable|integer|min:1',
            'nomor_dada_mulai'  => 'nullable|integer|min:1',
            'deskripsi'         => 'nullable',
            'status'            => 'required|in:aktif,nonaktif',
        ]); 

        KategoriLomba::create([
            'event_id'          => $request->event_id,
            'nama'              => $request->nama,
            'jarak_km'          => $request->jarak_km,
            'biaya'             => $request->biaya,
            'kuota'             => $request->kuota,
            'usia_minimum'      => $request->usia_minimum,
            'jenis_kelamin'     => $request->jenis_kelamin,
            'waktu_mulai'       => $request->waktu_mulai,
            'batas_waktu_menit' => $request->batas_waktu_menit,
            'nomor_dada_mulai'  => $request->nomor_dada_mulai,
            'deskripsi'         => $request->deskripsi,
            'status'            => $request->status,
        ]);

        return redirect()->route('admin-kategori.index')->with(['success' => 'Data Berhasil Ditambahkan']);
    }

    public function show(string $id)
    {
        $kategori = KategoriLomba::with('event')->findOrFail($id);

        $terisi = Pendaftaran::where('kategori_id', $kategori->id)
            ->where('status_bayar', '!=', 'batal')
            ->count();

        $lunas = Pendaftaran::where('kategori_id', $kategori->id)
            ->where('status_bayar', 'lunas')
            ->count();

        return view('Admin.kategorishow', compact('kategori', 'terisi', 'lunas'));
    }

    public function edit(string $id)
    {
        $kategori = KategoriLomba::findOrFail($id);
        $daftarEvent = Event::latest()->get();

        return view('Admin.kategoriupdate', compact('kategori', 'daftarEvent'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $kategori = KategoriLomba::findOrFail($id);

        $terisi = Pendaftaran::where('kategori_id', $kategori->id)
            ->where('status_bayar', '!=', 'batal')
            ->count();

        $request->validate([
            'event_id'          => 'required|exists:events,id',
            'nama'              => 'required|max:100|unique:kategori_lomba,nama,' . $kategori->id . ',id,event_id,' . $request->event_id,
            'jarak_km'          => 'required|numeric|min:0.1|max:999',
            'biaya'             => 'required|integer|min:0',
            'kuota'             => 'required|integer|min:' . max(1, $terisi),
            'usia_minimum'      => 'required|integer|between:0,100',
            'jenis_kelamin'     => 'required|in:umum,putra,putri',
            'waktu_mulai'       => 'nullable|date_format:H:i',
            'batas_waktu_menit' => 'nullable|integer|min:1',
            'nomor_dada_mulai'  => 'nullable|integer|min:1',
            'deskripsi'         => 'nullable',
            'status'            => 'required|in:aktif,nonaktif',
        ], [
            'kuota.min' => 'Kuota tidak boleh kurang dari jumlah peserta yang sudah terdaftar (' . $terisi . ').',
        ]); 

        // kategori yang sudah punya pendaftar tidak boleh dipindah ke event lain
        if ($terisi > 0 && (int) $request->event_id !== (int) $kategori->event_id) {
            return back()->withInput()->withErrors([
                'event_id' => 'Event tidak dapat diubah karena kategori sudah memiliki pendaftar.',
            ]);
        }

        $kategori->update([
            'event_id'          => $request->event_id,
            'nama'              => $request->nama,
            'jarak_km'          => $request->jarak_km,
            'biaya'             => $request->biaya,
            'kuota'             => $request->kuota,
            'usia_minimum'      => $request->usia_minimum,
            'jenis_kelamin'     => $request->jenis_kelamin,
            'waktu_mulai'       => $request->waktu_mulai,
            'batas_waktu_menit' => $request->batas_waktu_menit,
            'nomor_dada_mulai'  => $request->nomor_dada_mulai,
            'deskripsi'         => $request->deskripsi,
            'status'            => $request->status,
        ]);

        return redirect()->route('admin-kategori.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $kategori = KategoriLomba::findOrFail($id);

        // kategori yang sudah punya pendaftar tidak boleh dihapus
        if (Pendaftaran::where('kategori_id', $kategori->id)->exists()) {
            return redirect()->route('admin-kategori.index')
                ->with(['error' => 'Kategori tidak dapat dihapus karena sudah memiliki pendaftar.']);
        }

        $kategori->delete();

        return redirect()->route('admin-kategori.index')->with(['success' => 'Data Berhasil Dihapus']);
    }

}