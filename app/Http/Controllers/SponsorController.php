<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class SponsorController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $sponsor = Sponsor::with('event')
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->orderBy('event_id')
            ->orderBy('urutan')
            ->get();

        return view('Admin.sponsor', compact('sponsor', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();

        return view('Admin.sponsorcreate', compact('daftarEvent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama'     => 'required|max:100',
            'tingkat'  => 'required|in:' . implode(',', array_keys(Sponsor::TINGKAT)),
            'logo'     => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'website'  => 'nullable|url|max:255',
            'urutan'   => 'required|integer|min:0|max:9999',
            'status'   => 'required|in:aktif,nonaktif',
        ], [], $this->namaField());

        $logo = $request->file('logo');
        $namaFile = $logo->hashName();
        $logo->storeAs('sponsor', $namaFile, 'public');

        Sponsor::create([
            'event_id' => $request->event_id,
            'nama'     => $request->nama,
            'tingkat'  => $request->tingkat,
            'logo'     => $namaFile,
            'website'  => $request->website,
            'urutan'   => $request->urutan,
            'status'   => $request->status,
        ]);

        return redirect()->route('admin-sponsor.index')->with(['success' => 'Sponsor Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $sponsor = Sponsor::findOrFail($id);
        $daftarEvent = Event::latest()->get();

        return view('Admin.sponsorupdate', compact('sponsor', 'daftarEvent'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $sponsor = Sponsor::findOrFail($id);

        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama'     => 'required|max:100',
            'tingkat'  => 'required|in:' . implode(',', array_keys(Sponsor::TINGKAT)),
            'logo'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'website'  => 'nullable|url|max:255',
            'urutan'   => 'required|integer|min:0|max:9999',
            'status'   => 'required|in:aktif,nonaktif',
        ], [], $this->namaField());

        $data = [
            'event_id' => $request->event_id,
            'nama'     => $request->nama,
            'tingkat'  => $request->tingkat,
            'website'  => $request->website,
            'urutan'   => $request->urutan,
            'status'   => $request->status,
        ];

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $namaFile = $logo->hashName();
            $logo->storeAs('sponsor', $namaFile, 'public');

            Storage::disk('public')->delete('sponsor/' . $sponsor->logo);
            $data['logo'] = $namaFile;
        }

        $sponsor->update($data);

        return redirect()->route('admin-sponsor.index')->with(['success' => 'Sponsor Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        $sponsor = Sponsor::findOrFail($id);

        Storage::disk('public')->delete('sponsor/' . $sponsor->logo);
        $sponsor->delete();

        return redirect()->route('admin-sponsor.index')->with(['success' => 'Sponsor Berhasil Dihapus']);
    }

    private function namaField(): array
    {
        return [
            'event_id' => 'event',
            'nama'     => 'nama sponsor',
            'tingkat'  => 'tingkat sponsor',
            'logo'     => 'logo',
            'website'  => 'website',
            'urutan'   => 'urutan tampil',
        ];
    }
}