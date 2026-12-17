<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ambassador;
use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AmbassadorController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $ambassador = Ambassador::with(['event', 'kategori'])
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis', $jenis))
            ->orderBy('event_id')
            ->orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('Admin.ambassador', compact('ambassador', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.ambassadorcreate', compact('daftarEvent', 'daftarKategori'));
    }

    public function show(string $id)
    {
        $ambassador = \App\Models\Ambassador::with(['event', 'kategori'])->findOrFail($id);

        return view('Admin.ambassadorshow', compact('ambassador'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->kosongkanKhususPacer($request);

        $request->validate([
            'event_id'     => 'required|exists:events,id',
            'jenis'        => 'required|in:' . implode(',', array_keys(Ambassador::JENIS)),
            'nama'         => 'required|max:100',
            'kategori_id'  => ['required_if:jenis,pacer', 'nullable', $this->aturanKategori($request)],
            'target_waktu' => 'required_if:jenis,pacer|nullable|date_format:H:i',
            'bio'          => 'nullable|max:1000',
            'instagram'    => ['nullable', 'regex:/^@?[A-Za-z0-9._]{1,30}$/'],
            'urutan'       => 'nullable|integer|min:0',
            'status'       => 'required|in:aktif,nonaktif',
            'foto'         => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [], $this->namaField());

        $foto = $request->file('foto');
        $namaFile = $foto->hashName();
        $foto->storeAs('ambassador', $namaFile, 'public');

        Ambassador::create([
            'event_id'     => $request->event_id,
            'kategori_id'  => $request->kategori_id,
            'nama'         => $request->nama,
            'jenis'        => $request->jenis,
            'foto'         => $namaFile,
            'target_waktu' => $request->target_waktu,
            'bio'          => $request->bio,
            'instagram'    => $this->akunInstagram($request),
            'urutan'       => $request->urutan ?? 0,
            'status'       => $request->status,
        ]);

        return redirect()->route('admin-ambassador.index')->with(['success' => 'Data Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $ambassador = Ambassador::findOrFail($id);
        $daftarEvent = Event::latest()->get();
        $daftarKategori = KategoriLomba::orderBy('event_id')->orderBy('jarak_km')->get();

        return view('Admin.ambassadorupdate', compact('ambassador', 'daftarEvent', 'daftarKategori'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $ambassador = Ambassador::findOrFail($id);

        $this->kosongkanKhususPacer($request);

        $request->validate([
            'event_id'     => 'required|exists:events,id',
            'jenis'        => 'required|in:' . implode(',', array_keys(Ambassador::JENIS)),
            'nama'         => 'required|max:100',
            'kategori_id'  => ['required_if:jenis,pacer', 'nullable', $this->aturanKategori($request)],
            'target_waktu' => 'required_if:jenis,pacer|nullable|date_format:H:i',
            'bio'          => 'nullable|max:1000',
            'instagram'    => ['nullable', 'regex:/^@?[A-Za-z0-9._]{1,30}$/'],
            'urutan'       => 'nullable|integer|min:0',
            'status'       => 'required|in:aktif,nonaktif',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [], $this->namaField());

        $data = [
            'event_id'     => $request->event_id,
            'kategori_id'  => $request->kategori_id,
            'nama'         => $request->nama,
            'jenis'        => $request->jenis,
            'target_waktu' => $request->target_waktu,
            'bio'          => $request->bio,
            'instagram'    => $this->akunInstagram($request),
            'urutan'       => $request->urutan ?? 0,
            'status'       => $request->status,
        ];

        $fotoLama = $ambassador->foto;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFile = $foto->hashName();
            $foto->storeAs('ambassador', $namaFile, 'public');
            $data['foto'] = $namaFile;
        }

        $ambassador->update($data);

        if (isset($data['foto']) && $fotoLama) {
            Storage::disk('public')->delete('ambassador/' . $fotoLama);
        }

        return redirect()->route('admin-ambassador.index')->with(['success' => 'Data Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        $ambassador = Ambassador::findOrFail($id);

        Storage::disk('public')->delete('ambassador/' . $ambassador->foto);
        $ambassador->delete();

        return redirect()->route('admin-ambassador.index')->with(['success' => 'Data Berhasil Dihapus']);
    }

    // Bila bukan pacer, kategori dan target waktu dikosongkan sebelum validasi
    private function kosongkanKhususPacer(Request $request): void
    {
        if ($request->jenis !== 'pacer') {
            $request->merge(['kategori_id' => null, 'target_waktu' => null]);
        }
    }

    // Kategori harus milik event yang dipilih dan belum dihapus
    private function aturanKategori(Request $request)
    {
        return Rule::exists('kategori_lomba', 'id')->where(
            fn ($q) => $q->where('event_id', $request->event_id)->whereNull('deleted_at')
        );
    }

    // Akun Instagram disimpan tanpa tanda @
    private function akunInstagram(Request $request)
    {
        return $request->instagram ? ltrim(trim($request->instagram), '@') : null;
    }

    private function namaField(): array
    {
        return [
            'event_id'     => 'event',
            'kategori_id'  => 'kategori',
            'target_waktu' => 'target waktu',
            'instagram'    => 'akun Instagram',
        ];
    }
}