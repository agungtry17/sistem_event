<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rundown;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;

class RundownController extends Controller
{
    public function index(Request $request)
    {
        $daftarEvent = Event::latest()->get();

        $rundown = Rundown::with('event')
            ->when($request->event_id, fn ($q, $id) => $q->where('event_id', $id))
            ->orderBy('event_id')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('Admin.rundown', compact('rundown', 'daftarEvent'));
    }

    public function create()
    {
        $daftarEvent = Event::latest()->get();

        return view('Admin.rundowncreate', compact('daftarEvent'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i|after:jam_mulai',
            'kegiatan'    => 'required|min:3|max:150',
            'lokasi'      => 'nullable|max:100',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        Rundown::create([
            'event_id'    => $request->event_id,
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kegiatan'    => $request->kegiatan,
            'lokasi'      => $request->lokasi,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-rundown.index')->with(['success' => 'Rundown Berhasil Ditambahkan']);
    }

    public function edit($id)
    {
        $rundown = Rundown::findOrFail($id);
        $daftarEvent = Event::latest()->get();

        return view('Admin.rundownedit', compact('rundown', 'daftarEvent'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $rundown = Rundown::findOrFail($id);

        $request->validate([
            'event_id'    => 'required|exists:events,id',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'nullable|date_format:H:i|after:jam_mulai',
            'kegiatan'    => 'required|min:3|max:150',
            'lokasi'      => 'nullable|max:100',
            'keterangan'  => 'nullable|max:500',
        ], [], $this->namaField());

        $rundown->update([
            'event_id'    => $request->event_id,
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kegiatan'    => $request->kegiatan,
            'lokasi'      => $request->lokasi,
            'keterangan'  => $request->keterangan,
        ]);

        return redirect()->route('admin-rundown.index')->with(['success' => 'Rundown Berhasil Diperbarui']);
    }

    public function destroy($id): RedirectResponse
    {
        Rundown::findOrFail($id)->delete();

        return redirect()->route('admin-rundown.index')->with(['success' => 'Rundown Berhasil Dihapus']);
    }

    private function namaField(): array
    {
        return [
            'event_id'    => 'event',
            'jam_mulai'   => 'jam mulai',
            'jam_selesai' => 'jam selesai',
        ];
    }
}