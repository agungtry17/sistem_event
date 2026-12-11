<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rute;
use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RuteController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $rute = Rute::with(['event', 'kategori'])
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->orderBy('event_id')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('Admin.rute', compact('rute', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.rutecreate', compact('daftarEvent', 'daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'nama'        => 'required|min:3|max:150',
            'deskripsi'   => 'nullable|max:1000',
            'link_peta'   => 'nullable|url|max:255',
            'urutan'      => 'nullable|integer|min:0',
            'status'      => 'required|in:aktif,nonaktif',
            'peta'        => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [], $this->namaField());

        $peta = $request->file('peta');
        $namaFile = $peta->hashName();
        $peta->storeAs('rute', $namaFile, 'public');

        Rute::create([
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'peta'        => $namaFile,
            'link_peta'   => $request->link_peta,
            'urutan'      => $request->urutan ?? 0,
            'status'      => $request->status,
        ]);

        return redirect()->route('admin-rute.index')->with(['success' => 'Rute Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $rute = Rute::findOrFail($id);
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.ruteedit', compact('rute', 'daftarEvent', 'daftarKategori'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $rute = Rute::findOrFail($id);

        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'nama'        => 'required|min:3|max:150',
            'deskripsi'   => 'nullable|max:1000',
            'link_peta'   => 'nullable|url|max:255',
            'urutan'      => 'nullable|integer|min:0',
            'status'      => 'required|in:aktif,nonaktif',
            'peta'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [], $this->namaField());

        $data = [
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'link_peta'   => $request->link_peta,
            'urutan'      => $request->urutan ?? 0,
            'status'      => $request->status,
        ];

        if ($request->hasFile('peta')) {
            $peta = $request->file('peta');
            $namaFile = $peta->hashName();
            $peta->storeAs('rute', $namaFile, 'public');

            Storage::disk('public')->delete('rute/' . $rute->peta);
            $data['peta'] = $namaFile;
        }

        $rute->update($data);

        return redirect()->route('admin-rute.index')->with(['success' => 'Rute Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        $rute = Rute::findOrFail($id);

        Storage::disk('public')->delete('rute/' . $rute->peta);
        $rute->delete();

        return redirect()->route('admin-rute.index')->with(['success' => 'Rute Berhasil Dihapus']);
    }

    // Kategori harus milik event yang dipilih
    private function aturanKategori(Request $request)
    {
        return Rule::exists('kategori_lomba', 'id')->where(
            fn ($q) => $q->where('event_id', $request->event_id)
        );
    }

    private function namaField(): array
    {
        return [
            'event_id'    => 'event',
            'kategori_id' => 'kategori',
            'link_peta'   => 'link peta',
            'peta'        => 'gambar peta',
        ];
    }
}