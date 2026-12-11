<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokasi;
use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class StartFinishController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();
        $daftarJenis = $this->jenisStartFinish();

        $lokasi = Lokasi::with(['event', 'kategori'])
            ->whereIn('jenis', array_keys($daftarJenis))
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->orderBy('event_id')
            ->orderByDesc('jenis') // start tampil sebelum finish
            ->orderBy('nama')
            ->get();

        return view('Admin.startfinish', compact('lokasi', 'daftarEvent', 'daftarJenis'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();
        $daftarJenis = $this->jenisStartFinish();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.startfinishcreate', compact('daftarEvent', 'daftarJenis', 'daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'jenis'       => 'required|in:' . implode(',', array_keys($this->jenisStartFinish())),
            'nama'        => 'required|min:3|max:150',
            'alamat'      => 'nullable|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'link_maps'   => 'nullable|url|max:255',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        Lokasi::create([
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'jenis'       => $request->jenis,
            'nama'        => $request->nama,
            'alamat'      => $request->alamat,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'link_maps'   => $request->link_maps,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-startfinish.index')->with(['success' => 'Lokasi Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $lokasi = Lokasi::whereIn('jenis', array_keys($this->jenisStartFinish()))->findOrFail($id);
        $daftarEvent = Event::latest()->get();
        $daftarJenis = $this->jenisStartFinish();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.startfinishedit', compact('lokasi', 'daftarEvent', 'daftarJenis', 'daftarKategori'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $lokasi = Lokasi::whereIn('jenis', array_keys($this->jenisStartFinish()))->findOrFail($id);

        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'jenis'       => 'required|in:' . implode(',', array_keys($this->jenisStartFinish())),
            'nama'        => 'required|min:3|max:150',
            'alamat'      => 'nullable|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'link_maps'   => 'nullable|url|max:255',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        $lokasi->update([
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'jenis'       => $request->jenis,
            'nama'        => $request->nama,
            'alamat'      => $request->alamat,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'link_maps'   => $request->link_maps,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-startfinish.index')->with(['success' => 'Lokasi Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        Lokasi::whereIn('jenis', array_keys($this->jenisStartFinish()))->findOrFail($id)->delete();

        return redirect()->route('admin-startfinish.index')->with(['success' => 'Lokasi Berhasil Dihapus']);
    }

    // Halaman ini hanya mengelola jenis start dan finish (water station punya halaman sendiri)
    private function jenisStartFinish(): array
    {
        return Arr::only(Lokasi::JENIS, ['start', 'finish']);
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
            'nama'        => 'nama lokasi',
            'link_maps'   => 'link maps',
        ];
    }
}