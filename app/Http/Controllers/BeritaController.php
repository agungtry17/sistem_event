<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function show(string $id)
    {
        $berita = Berita::with('event')->findOrFail($id);
        return view('Admin.berita.show', compact('berita'));
    }

    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $berita = Berita::with(['event', 'penulis'])
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->latest()
            ->get();

        return view('Admin.berita', compact('berita', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();

        return view('Admin.beritacreate', compact('daftarEvent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'  => 'nullable|exists:events,id',
            'judul'     => 'required|min:5|max:150',
            'jenis'     => 'required|in:' . implode(',', array_keys(Berita::JENIS)),
            'ringkasan' => 'nullable|max:300',
            'isi'       => 'required',
            'gambar'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'    => 'required|in:draft,terbit',
            'terbit_at' => 'nullable|date',
        ], [], $this->namaField());

        $gambar = $request->file('gambar');
        $namaFile = $gambar->hashName();
        $gambar->storeAs('berita', $namaFile, 'public');

        Berita::create([
            'event_id'  => $request->event_id,
            'user_id'   => auth()->id(),
            'judul'     => $request->judul,
            'slug'      => Berita::buatSlug($request->judul),
            'jenis'     => $request->jenis,
            'ringkasan' => $request->ringkasan,
            'isi'       => $request->isi,
            'gambar'    => $namaFile,
            'status'    => $request->status,
            'terbit_at' => $this->tanggalTerbit($request),
        ]);

        return redirect()->route('admin-berita.index')->with(['success' => 'Berita Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        $daftarEvent = Event::latest()->get();

        return view('Admin.beritaedit', compact('berita', 'daftarEvent'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'event_id'  => 'nullable|exists:events,id',
            'judul'     => 'required|min:5|max:150',
            'jenis'     => 'required|in:' . implode(',', array_keys(Berita::JENIS)),
            'ringkasan' => 'nullable|max:300',
            'isi'       => 'required',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'    => 'required|in:draft,terbit',
            'terbit_at' => 'nullable|date',
        ], [], $this->namaField());

        $data = [
            'event_id'  => $request->event_id,
            'judul'     => $request->judul,
            'jenis'     => $request->jenis,
            'ringkasan' => $request->ringkasan,
            'isi'       => $request->isi,
            'status'    => $request->status,
            'terbit_at' => $this->tanggalTerbit($request),
        ];

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaFile = $gambar->hashName();
            $gambar->storeAs('berita', $namaFile, 'public');

            Storage::disk('public')->delete('berita/' . $berita->gambar);
            $data['gambar'] = $namaFile;
        }

        $berita->update($data);

        return redirect()->route('admin-berita.index')->with(['success' => 'Berita Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);

        Storage::disk('public')->delete('berita/' . $berita->gambar);
        $berita->delete();

        return redirect()->route('admin-berita.index')->with(['success' => 'Berita Berhasil Dihapus']);
    }

    // Status "terbit" tanpa tanggal = terbit sekarang
    private function tanggalTerbit(Request $request)
    {
        if ($request->terbit_at) {
            return $request->terbit_at;
        }

        return $request->status === 'terbit' ? now() : null;
    }

    private function namaField(): array
    {
        return [
            'event_id'  => 'event',
            'judul'     => 'judul',
            'jenis'     => 'jenis berita',
            'ringkasan' => 'ringkasan',
            'isi'       => 'isi berita',
            'gambar'    => 'gambar sampul',
            'terbit_at' => 'tanggal terbit',
        ];
    }
}