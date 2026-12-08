<?php

namespace App\Http\Controllers;

use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PesertaController extends Controller
{
     public function index()
    {
        $daftarPendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])->latest()->get();
        return view('admin.peserta', compact('daftarPendaftaran'));
    }

    public function create()
    {
        $daftarKategori = KategoriLomba::with('event')->where('status', 'aktif')->orderBy('event_id')->get();
        return view('admin.pesertacreate', compact('daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate($this->aturan(), [], $this->namaField());

        $kategori = KategoriLomba::findOrFail($request->kategori_id);

        if ($kategori->pendaftaran()->count() >= $kategori->kuota) {
            return back()->withInput()->with(['error' => 'Kuota kategori ini sudah penuh.']);
        }

        if (Carbon::parse($request->tanggal_lahir)->age < $kategori->usia_minimum) {
            return back()->withInput()->with(['error' => 'Usia peserta belum memenuhi usia minimum kategori.']);
        }

        if ($kategori->jenis_kelamin !== 'umum' && $kategori->jenis_kelamin !== $request->jenis_kelamin) {
            return back()->withInput()->with(['error' => 'Jenis kelamin tidak sesuai dengan kategori.']);
        }

        $sudahAda = Pendaftaran::where('kategori_id', $kategori->id)
            ->whereHas('peserta', fn ($q) => $q->where('nik', $request->nik))
            ->exists();
        if ($sudahAda) {
            return back()->withInput()->with(['error' => 'Peserta dengan NIK ini sudah terdaftar di kategori tersebut.']);
        }

        DB::transaction(function () use ($request, $kategori) {
            $peserta = Peserta::updateOrCreate(
                ['nik' => $request->nik],
                $request->only([
                    'nama', 'email', 'telepon', 'tanggal_lahir', 'jenis_kelamin',
                    'golongan_darah', 'kontak_darurat_nama', 'kontak_darurat_telp', 'ukuran_jersey',
                ])
            );

            Pendaftaran::create([
                'peserta_id'  => $peserta->id,
                'kategori_id' => $kategori->id,
            ]);
        });

        return redirect()->route('admin-peserta.index')->with(['success' => 'Peserta berhasil didaftarkan.']);
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])->findOrFail($id);
        return view('admin.pesertashow', compact('pendaftaran'));
    }

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])->findOrFail($id);
        return view('admin.pesertaedit', compact('pendaftaran'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        $aturan = $this->aturan();
        unset($aturan['kategori_id']);
        $aturan['nik'] = 'required|digits:16|unique:peserta,nik,' . $pendaftaran->peserta_id;
        $aturan['nomor_dada'] = 'nullable|string|max:10|unique:pendaftaran,nomor_dada,' . $id . ',id,kategori_id,' . $pendaftaran->kategori_id;
        $aturan['status_bayar'] = 'required|in:menunggu,lunas,batal';
        $aturan['status_racepack'] = 'required|in:belum,sudah';

        $request->validate($aturan, [], $this->namaField());

        DB::transaction(function () use ($request, $pendaftaran) {
            $pendaftaran->peserta->update($request->only([
                'nama', 'nik', 'email', 'telepon', 'tanggal_lahir', 'jenis_kelamin',
                'golongan_darah', 'kontak_darurat_nama', 'kontak_darurat_telp', 'ukuran_jersey',
            ]));

            $pendaftaran->update($request->only(['nomor_dada', 'status_bayar', 'status_racepack']));
        });

        return redirect()->route('admin-peserta.index')->with(['success' => 'Data peserta berhasil diperbarui.']);
    }

    public function destroy($id): RedirectResponse
    {
        Pendaftaran::findOrFail($id)->delete(); // soft delete, data diri peserta tetap

        return redirect()->route('admin-peserta.index')->with(['success' => 'Pendaftaran berhasil dihapus.']);
    }

    private function aturan(): array
    {
        return [
            'kategori_id'         => 'required|exists:kategori_lomba,id',
            'nama'                => 'required|string|max:255',
            'nik'                 => 'required|digits:16',
            'email'               => 'nullable|email|max:255',
            'telepon'             => 'required|string|max:20',
            'tanggal_lahir'       => 'required|date|before:today',
            'jenis_kelamin'       => 'required|in:putra,putri',
            'golongan_darah'      => 'required|in:A,B,AB,O,-',
            'kontak_darurat_nama' => 'required|string|max:255',
            'kontak_darurat_telp' => 'required|string|max:20',
            'ukuran_jersey'       => 'required|in:XS,S,M,L,XL,XXL',
        ];
    }

    private function namaField(): array
    {
        return [
            'kategori_id'         => 'kategori lomba',
            'nik'                 => 'NIK',
            'tanggal_lahir'       => 'tanggal lahir',
            'jenis_kelamin'       => 'jenis kelamin',
            'golongan_darah'      => 'golongan darah',
            'kontak_darurat_nama' => 'nama kontak darurat',
            'kontak_darurat_telp' => 'telepon kontak darurat',
            'ukuran_jersey'       => 'ukuran jersey',
            'nomor_dada'          => 'nomor dada',
            'status_bayar'        => 'status pembayaran',
            'status_racepack'     => 'status race pack',
        ];
    }
}
