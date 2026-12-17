<?php

namespace App\Http\Controllers;

use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RacepackController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriLomba::with('event')->orderBy('event_id')->orderBy('nama')->get();

        $semua = Pendaftaran::with(['peserta', 'kategori'])
            ->where('status_bayar', 'lunas')
            ->whereNotNull('nomor_dada')
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori_id', $k))
            ->orderBy('kategori_id')
            ->orderBy('nomor_dada')
            ->get();

        $rekap = [
            'sudah' => $semua->where('status_racepack', 'sudah')->count(),
            'belum' => $semua->where('status_racepack', '!=', 'sudah')->count(),
        ];

        $pendaftaran = match ($request->status) {
            'sudah' => $semua->where('status_racepack', 'sudah'),
            'belum' => $semua->where('status_racepack', '!=', 'sudah'),
            default => $semua,
        };

        return view('Admin.racepack', compact('kategoriList', 'pendaftaran', 'rekap'));
    }

    public function serahkan(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'pengambil' => 'required|string|max:100',
        ], [
            'pengambil.required' => 'Nama pengambil wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($pendaftaran, $data) {
                // muat ulang dengan lock, data dari route binding bisa sudah usang
                $p = Pendaftaran::lockForUpdate()->findOrFail($pendaftaran->id);

                if ($p->status_bayar !== 'lunas' || empty($p->nomor_dada)) {
                    throw new \RuntimeException('Race pack hanya bisa diserahkan untuk peserta yang sudah lunas dan bernomor dada.');
                }

                if ($p->status_racepack === 'sudah') {
                    throw new \RuntimeException('Race pack nomor dada ' . $p->nomor_dada . ' sudah diserahkan.');
                }

                $p->update([
                    'status_racepack'     => 'sudah',
                    'racepack_diambil_at' => now(),
                    'racepack_pengambil'  => $data['pengambil'],
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['pengambil' => $e->getMessage()]);
        }

        return back()->with('success', 'Race pack nomor dada ' . $pendaftaran->nomor_dada . ' diserahkan.');
    }

    public function batalkan(Pendaftaran $pendaftaran)
    {
        DB::transaction(function () use ($pendaftaran) {
            $p = Pendaftaran::lockForUpdate()->findOrFail($pendaftaran->id);

            if ($p->status_racepack !== 'sudah') {
                return;
            }

            $p->update([
                'status_racepack'     => 'belum',
                'racepack_diambil_at' => null,
                'racepack_pengambil'  => null,
            ]);
        });

        return back()->with('success', 'Penyerahan nomor dada ' . $pendaftaran->nomor_dada . ' dibatalkan.');
    }
}