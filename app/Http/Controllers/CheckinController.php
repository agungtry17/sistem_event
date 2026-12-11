<?php

namespace App\Http\Controllers;

use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class CheckinController extends Controller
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
            'hadir' => $semua->whereNotNull('checkin_at')->count(),
            'belum' => $semua->whereNull('checkin_at')->count(),
        ];

        $pendaftaran = match ($request->status) {
            'hadir' => $semua->whereNotNull('checkin_at'),
            'belum' => $semua->whereNull('checkin_at'),
            default => $semua,
        };

        return view('Admin.checkin', compact('kategoriList', 'pendaftaran', 'rekap'));
    }

    // Dipanggil dari pemindai kamera / input kode (JSON)
    public function scan(Request $request)
    {
        $request->validate(['kode' => 'required|string|max:50']);

        $kode = strtoupper(trim($request->kode));

        $p = Pendaftaran::with(['peserta', 'kategori'])->where('kode_checkin', $kode)->first();

        if (! $p) {
            return response()->json(['status' => 'tidak_ditemukan', 'pesan' => 'Kode tidak dikenali.'], 404);
        }

        return response()->json($this->catat($p));
    }

    // Check-in manual dari tabel
    public function masuk(Pendaftaran $pendaftaran)
    {
        $hasil = $this->catat($pendaftaran->load(['peserta', 'kategori']));

        if ($hasil['status'] === 'ok') {
            return back()->with('success', 'Check-in nomor dada ' . $hasil['nomor_dada'] . ' tercatat.');
        }

        return back()->withErrors(['checkin' => $hasil['pesan']]);
    }

    public function batalkan(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update(['checkin_at' => null]);

        return back()->with('success', 'Check-in nomor dada ' . $pendaftaran->nomor_dada . ' dibatalkan.');
    }

    private function catat(Pendaftaran $p): array
    {
        $data = [
            'id'       => $p->id,
            'nama'     => $p->peserta->nama ?? '-',
            'nomor_dada' => $p->nomor_dada,
            'kategori' => $p->kategori->nama ?? '-',
            'jersey'   => $p->peserta->ukuran_jersey ?? '-',
            'racepack' => $p->status_racepack === 'sudah',
        ];

        if ($p->status_bayar !== 'lunas' || empty($p->nomor_dada)) {
            return ['status' => 'belum_lunas', 'pesan' => 'Pendaftaran belum lunas atau belum bernomor dada.'] + $data;
        }

        if ($p->checkin_at) {
            return ['status' => 'sudah', 'pesan' => 'Sudah check-in pada ' . $p->checkin_at->format('d/m/Y H:i') . '.'] + $data;
        }

        $p->update(['checkin_at' => now()]);

        return ['status' => 'ok', 'pesan' => 'Check-in berhasil.', 'waktu' => $p->checkin_at->format('d/m/Y H:i')] + $data;
    }
}