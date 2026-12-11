<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokasi;
use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class WaterStationController extends Controller
{
    private const JENIS = 'water_station';

    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $lokasi = Lokasi::with(['event', 'kategori'])
            ->where('jenis', self::JENIS)
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->orderBy('event_id')
            ->orderBy('kilometer')
            ->orderBy('nama')
            ->get();

        return view('Admin.waterstation', compact('lokasi', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.waterstationcreate', compact('daftarEvent', 'daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'nama'        => 'required|min:3|max:150',
            'kilometer'   => 'required|numeric|min:0|max:999.99',
            'fasilitas'   => 'nullable|array',
            'fasilitas.*' => 'in:' . implode(',', Lokasi::FASILITAS),
            'alamat'      => 'nullable|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'link_maps'   => 'nullable|url|max:255',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        if ($this->kilometerMelebihiJarak($request)) {
            return back()->withInput()->withErrors(['kilometer' => 'Kilometer melebihi jarak kategori yang dipilih.']);
        }

        Lokasi::create([
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'jenis'       => self::JENIS,
            'nama'        => $request->nama,
            'kilometer'   => $request->kilometer,
            'fasilitas'   => $request->fasilitas ? implode(', ', $request->fasilitas) : null,
            'alamat'      => $request->alamat,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'link_maps'   => $request->link_maps,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-waterstation.index')->with(['success' => 'Water Station Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $lokasi = Lokasi::where('jenis', self::JENIS)->findOrFail($id);
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.waterstationedit', compact('lokasi', 'daftarEvent', 'daftarKategori'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $lokasi = Lokasi::where('jenis', self::JENIS)->findOrFail($id);

        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'kategori_id' => ['nullable', $this->aturanKategori($request)],
            'nama'        => 'required|min:3|max:150',
            'kilometer'   => 'required|numeric|min:0|max:999.99',
            'fasilitas'   => 'nullable|array',
            'fasilitas.*' => 'in:' . implode(',', Lokasi::FASILITAS),
            'alamat'      => 'nullable|max:255',
            'latitude'    => 'nullable|numeric|between:-90,90',
            'longitude'   => 'nullable|numeric|between:-180,180',
            'link_maps'   => 'nullable|url|max:255',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        if ($this->kilometerMelebihiJarak($request)) {
            return back()->withInput()->withErrors(['kilometer' => 'Kilometer melebihi jarak kategori yang dipilih.']);
        }

        $lokasi->update([
            'event_id'    => $request->event_id,
            'kategori_id' => $request->kategori_id,
            'nama'        => $request->nama,
            'kilometer'   => $request->kilometer,
            'fasilitas'   => $request->fasilitas ? implode(', ', $request->fasilitas) : null,
            'alamat'      => $request->alamat,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'link_maps'   => $request->link_maps,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-waterstation.index')->with(['success' => 'Water Station Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        Lokasi::where('jenis', self::JENIS)->findOrFail($id)->delete();

        return redirect()->route('admin-waterstation.index')->with(['success' => 'Water Station Berhasil Dihapus']);
    }

    // Kategori harus milik event yang dipilih
    private function aturanKategori(Request $request)
    {
        return Rule::exists('kategori_lomba', 'id')->where(
            fn ($q) => $q->where('event_id', $request->event_id)
        );
    }

    // Kilometer water station tidak boleh melebihi jarak kategori yang dipilih
    private function kilometerMelebihiJarak(Request $request): bool
    {
        if (!$request->kategori_id) {
            return false;
        }

        $kategori = KategoriLomba::find($request->kategori_id);

        return $kategori && $request->kilometer > $kategori->jarak_km;
    }

    private function namaField(): array
    {
        return [
            'event_id'    => 'event',
            'kategori_id' => 'kategori',
            'nama'        => 'nama water station',
            'link_maps'   => 'link maps',
        ];
    }
}