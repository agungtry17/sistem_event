<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->get();
        return view('Admin.event', compact('events'));
    }

    public function create()
    {
        return view('Admin.eventcreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'banner'      => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'required|min:5|unique:events,title',
            'description' => 'required',
            'location'    => 'required|min:3',
            'quota'       => 'required|integer|min:1',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'status'      => 'required|in:draft,published,finished',
        ]);

        $banner = $request->file('banner');
        $banner->storeAs('eventbanner', $banner->hashName(), 'public');

        // hanya satu event unggulan
        if ($request->boolean('is_featured')) {
            Event::where('is_featured', true)->update(['is_featured' => false]);
        }

        Event::create([
            'banner'      => $banner->hashName(),
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'description' => $request->description,
            'location'    => $request->location,
            'quota'       => $request->quota,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'is_featured' => $request->boolean('is_featured'),
            'status'      => $request->status,
        ]);

        return redirect()->route('admin-events.index')->with(['success' => 'Data Berhasil Ditambahkan']);
    }

    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        return view('Admin.eventshow', compact('event'));
    }

    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        return view('Admin.eventupdate', compact('event'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $event = Event::findOrFail($id);

        $request->validate([
            'banner'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'title'       => 'required|min:5|unique:events,title,' . $event->id,
            'description' => 'required',
            'location'    => 'required|min:3',
            'quota'       => 'required|integer|min:1',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
            'status'      => 'required|in:draft,published,finished',
        ]);

        if ($request->boolean('is_featured')) {
            Event::where('is_featured', true)->where('id', '!=', $event->id)->update(['is_featured' => false]);
        }

        $data = [
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'description' => $request->description,
            'location'    => $request->location,
            'quota'       => $request->quota,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'is_featured' => $request->boolean('is_featured'),
            'status'      => $request->status,
        ];

        if ($request->hasFile('banner')) {
            if ($event->banner) {
                Storage::disk('public')->delete('eventbanner/' . $event->banner);
            }

            $banner = $request->file('banner');
            $banner->storeAs('eventbanner', $banner->hashName(), 'public');

            $event->update($data + ['banner' => $banner->hashName()]);
        } else {
            $event->update($data);
        }

        return redirect()->route('admin-events.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $event = Event::findOrFail($id);

        // event yang sudah punya kategori lomba tidak boleh dihapus
        if (KategoriLomba::where('event_id', $event->id)->exists()) {
            return redirect()->route('admin-events.index')
                ->with(['error' => 'Event tidak dapat dihapus karena sudah memiliki kategori lomba.']);
        }

        if ($event->banner) {
            Storage::disk('public')->delete('eventbanner/' . $event->banner);
        }

        $event->delete();

        return redirect()->route('admin-events.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}