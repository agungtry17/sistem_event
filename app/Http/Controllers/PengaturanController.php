<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::ambil();

        return view('Admin.pengaturan', compact('pengaturan'));
    }

    public function update(Request $request): RedirectResponse
    {
        $pengaturan = Pengaturan::ambil();

        $request->validate([
            'nama_situs' => 'required|min:3|max:100',
            'tagline'    => 'nullable|max:150',
            'deskripsi'  => 'nullable|max:500',
            'logo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'email'      => 'nullable|email|max:100',
            'telepon'    => ['nullable', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'whatsapp'   => ['nullable', 'regex:/^[0-9+\-\s()]{6,20}$/'],
            'alamat'     => 'nullable|max:255',
            'instagram'  => ['nullable', 'regex:/^@?[A-Za-z0-9._]{1,30}$/'],
            'facebook'   => 'nullable|url|max:255',
            'youtube'    => 'nullable|url|max:255',
            'tiktok'     => ['nullable', 'regex:/^@?[A-Za-z0-9._]{1,24}$/'],
        ], [], $this->namaField());

        $data = [
            'nama_situs' => $request->nama_situs,
            'tagline'    => $request->tagline,
            'deskripsi'  => $request->deskripsi,
            'email'      => $request->email,
            'telepon'    => $request->telepon,
            'whatsapp'   => $request->whatsapp,
            'alamat'     => $request->alamat,
            'instagram'  => $this->akun($request->instagram),
            'facebook'   => $request->facebook,
            'youtube'    => $request->youtube,
            'tiktok'     => $this->akun($request->tiktok),
        ];

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $namaFile = $logo->hashName();
            $logo->storeAs('pengaturan', $namaFile, 'public');

            $this->hapusLogo($pengaturan);
            $data['logo'] = $namaFile;
        } elseif ($request->boolean('hapus_logo')) {
            $this->hapusLogo($pengaturan);
            $data['logo'] = null;
        }

        $pengaturan->update($data);

        return redirect()->route('admin-pengaturan.index')->with(['success' => 'Pengaturan Berhasil Disimpan']);
    }

    // Akun media sosial disimpan tanpa tanda @
    private function akun(?string $nilai): ?string
    {
        return $nilai ? ltrim(trim($nilai), '@') : null;
    }

    private function hapusLogo(Pengaturan $pengaturan): void
    {
        if ($pengaturan->logo) {
            Storage::disk('public')->delete('pengaturan/' . $pengaturan->logo);
        }
    }

    private function namaField(): array
    {
        return [
            'nama_situs' => 'nama situs',
            'whatsapp'   => 'nomor WhatsApp',
            'instagram'  => 'akun Instagram',
            'facebook'   => 'link Facebook',
            'youtube'    => 'link YouTube',
            'tiktok'     => 'akun TikTok',
        ];
    }
}