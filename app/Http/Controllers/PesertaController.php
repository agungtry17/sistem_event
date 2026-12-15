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
        return view('Admin.peserta', compact('daftarPendaftaran'));
    }

    public function create()
    {
        $daftarKategori = KategoriLomba::with('event')->where('status', 'aktif')->orderBy('event_id')->get();
        return view('Admin.pesertacreate', compact('daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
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
        ]);

        $kategori = KategoriLomba::findOrFail($request->kategori_id);

        // kuota kategori (pendaftaran batal tidak dihitung)
        $terisi = $kategori->pendaftaran()->where('status_bayar', '!=', 'batal')->count();

        if ($terisi >= $kategori->kuota) {
            return back()->withInput()->with(['error' => 'Kuota kategori ini sudah penuh.']);
        }

        // usia minimum kategori
        if (Carbon::parse($request->tanggal_lahir)->age < $kategori->usia_minimum) {
            return back()->withInput()->with(['error' => 'Usia peserta belum memenuhi usia minimum kategori.']);
        }

        // kategori khusus putra atau putri
        if ($kategori->jenis_kelamin !== 'umum' && $kategori->jenis_kelamin !== $request->jenis_kelamin) {
            return back()->withInput()->with(['error' => 'Jenis kelamin tidak sesuai dengan kategori.']);
        }

        // satu NIK hanya boleh satu kali di kategori yang sama
        $sudahAda = Pendaftaran::where('kategori_id', $kategori->id)
            ->whereHas('peserta', fn ($q) => $q->where('nik', $request->nik))
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->with(['error' => 'Peserta dengan NIK ini sudah terdaftar di kategori tersebut.']);
        }

        DB::transaction(function () use ($request, $kategori) {
            $peserta = Peserta::updateOrCreate(
                ['nik' => $request->nik],
                [
                    'nama'                => $request->nama,
                    'email'               => $request->email,
                    'telepon'             => $request->telepon,
                    'tanggal_lahir'       => $request->tanggal_lahir,
                    'jenis_kelamin'       => $request->jenis_kelamin,
                    'golongan_darah'      => $request->golongan_darah,
                    'kontak_darurat_nama' => $request->kontak_darurat_nama,
                    'kontak_darurat_telp' => $request->kontak_darurat_telp,
                    'ukuran_jersey'       => $request->ukuran_jersey,
                ]
            );

            Pendaftaran::create([
                'peserta_id'  => $peserta->id,
                'kategori_id' => $kategori->id,
            ]);
        });

        return redirect()->route('admin-peserta.index')->with(['success' => 'Data Berhasil Ditambahkan']);
    }

    public function show(string $id)
    {
        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])->findOrFail($id);
        return view('Admin.pesertashow', compact('pendaftaran'));
    }

    public function edit(string $id)
    {
        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])->findOrFail($id);
        return view('Admin.pesertaupdate', compact('pendaftaran'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $pendaftaran = Pendaftaran::with('peserta')->findOrFail($id);

        $request->validate([
            'nama'                => 'required|string|max:255',
            'nik'                 => 'required|digits:16|unique:peserta,nik,' . $pendaftaran->peserta_id,
            'email'               => 'nullable|email|max:255',
            'telepon'             => 'required|string|max:20',
            'tanggal_lahir'       => 'required|date|before:today',
            'jenis_kelamin'       => 'required|in:putra,putri',
            'golongan_darah'      => 'required|in:A,B,AB,O,-',
            'kontak_darurat_nama' => 'required|string|max:255',
            'kontak_darurat_telp' => 'required|string|max:20',
            'ukuran_jersey'       => 'required|in:XS,S,M,L,XL,XXL',
            'nomor_dada'          => 'nullable|string|max:10|unique:pendaftaran,nomor_dada,' . $pendaftaran->id . ',id,kategori_id,' . $pendaftaran->kategori_id,
            'status_bayar'        => 'required|in:menunggu,lunas,batal',
            'status_racepack'     => 'required|in:belum,sudah',
        ]);

        DB::transaction(function () use ($request, $pendaftaran) {
            $pendaftaran->peserta->update([
                'nama'                => $request->nama,
                'nik'                 => $request->nik,
                'email'               => $request->email,
                'telepon'             => $request->telepon,
                'tanggal_lahir'       => $request->tanggal_lahir,
                'jenis_kelamin'       => $request->jenis_kelamin,
                'golongan_darah'      => $request->golongan_darah,
                'kontak_darurat_nama' => $request->kontak_darurat_nama,
                'kontak_darurat_telp' => $request->kontak_darurat_telp,
                'ukuran_jersey'       => $request->ukuran_jersey,
            ]);

            $pendaftaran->update([
                'nomor_dada'      => $request->nomor_dada,
                'status_bayar'    => $request->status_bayar,
                'status_racepack' => $request->status_racepack,
            ]);
        });

        return redirect()->route('admin-peserta.index')->with(['success' => 'Data Berhasil Diubah']);
    }
}