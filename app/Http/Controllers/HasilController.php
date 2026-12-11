<?php

namespace App\Http\Controllers;

use App\Models\HasilLomba;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HasilController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriLomba::with('event')->orderBy('event_id')->orderBy('nama')->get();

        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event', 'hasil'])
            ->where('status_bayar', 'lunas')
            ->whereNotNull('nomor_dada')
            ->when($request->kategori, fn ($q, $k) => $q->where('kategori_id', $k))
            ->orderBy('kategori_id')
            ->orderBy('nomor_dada')
            ->get();

        return view('Admin.hasil', compact('kategoriList', 'pendaftaran'));
    }

    // simpan = tambah atau ubah hasil (satu hasil per pendaftaran)
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'status'         => 'required|in:finish,dnf,dns,dsq',
            'waktu'          => ['nullable', 'required_if:status,finish', 'regex:/^\d{1,3}:[0-5]\d:[0-5]\d$/'],
            'catatan'        => 'nullable|string|max:255',
        ], [
            'waktu.required_if' => 'Waktu tempuh wajib diisi untuk status Finish.',
            'waktu.regex'       => 'Format waktu harus JJ:MM:DT (jam:menit:detik), contoh 01:05:30.',
        ]);

        $pendaftaran = Pendaftaran::with('kategori')->findOrFail($request->pendaftaran_id);

        // hanya peserta lunas dan bernomor dada
        if ($pendaftaran->status_bayar !== 'lunas' || empty($pendaftaran->nomor_dada)) {
            return back()->withInput()->withErrors([
                'waktu' => 'Hasil hanya bisa diinput untuk peserta yang sudah lunas dan bernomor dada.',
            ]);
        }

        // waktu hanya dipakai untuk status finish
        $detik = null;

        if ($request->status === 'finish') {
            [$j, $m, $d] = array_map('intval', explode(':', $request->waktu));
            $detik = $j * 3600 + $m * 60 + $d;

            if ($detik <= 0) {
                return back()->withInput()->withErrors([
                    'waktu' => 'Waktu tempuh harus lebih dari 00:00:00.',
                ]);
            }
        }

        HasilLomba::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'waktu_tempuh_detik' => $detik,
                'status'             => $request->status,
                'catatan'            => $request->catatan,
            ]
        );

        $pesan = 'Hasil nomor dada ' . $pendaftaran->nomor_dada . ' berhasil disimpan.';

        // catatan tambahan, tidak menggagalkan penyimpanan
        if ($request->status === 'finish') {
            $batas = $pendaftaran->kategori?->batas_waktu_menit;

            if ($batas && $detik > $batas * 60) {
                $pesan .= ' Perhatian: waktu melebihi batas waktu tempuh kategori (' . $pendaftaran->kategori->batas_waktu . ').';
            }

            if (! $pendaftaran->checkin_at) {
                $pesan .= ' Perhatian: peserta ini belum tercatat check-in.';
            }
        }

        return back()->with(['success' => $pesan]);
    }

    public function destroy(string $id): RedirectResponse
    {
        $hasil = HasilLomba::findOrFail($id);

        $hasil->delete();

        return back()->with(['success' => 'Hasil berhasil dikosongkan.']);
    }
}