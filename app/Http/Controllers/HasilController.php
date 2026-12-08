<?php

namespace App\Http\Controllers;

use App\Models\HasilLomba;
use App\Models\KategoriLomba;
use App\Models\Pendaftaran;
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

    public function store(Request $request)
    {
        $data = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'status'         => 'required|in:finish,dnf,dns,dsq',
            'waktu'          => ['nullable', 'required_if:status,finish', 'regex:/^\d{1,3}:[0-5]\d:[0-5]\d$/'],
            'catatan'        => 'nullable|string|max:255',
        ], [
            'waktu.required_if' => 'Waktu tempuh wajib diisi untuk status Finish.',
            'waktu.regex'       => 'Format waktu harus JJ:MM:DD, contoh 01:05:30.',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($data['pendaftaran_id']);

        if ($pendaftaran->status_bayar !== 'lunas' || empty($pendaftaran->nomor_dada)) {
            return back()->withErrors(['waktu' => 'Hasil hanya bisa diinput untuk peserta yang sudah lunas dan bernomor dada.']);
        }

        $detik = null;
        if ($data['status'] === 'finish') {
            [$j, $m, $d] = array_map('intval', explode(':', $data['waktu']));
            $detik = $j * 3600 + $m * 60 + $d;

            if ($detik <= 0) {
                return back()->withErrors(['waktu' => 'Waktu tempuh harus lebih dari 00:00:00.'])->withInput();
            }
        }

        HasilLomba::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'waktu_tempuh_detik' => $detik,
                'status'             => $data['status'],
                'catatan'            => $data['catatan'] ?? null,
            ]
        );

        return back()->with('success', 'Hasil nomor dada ' . $pendaftaran->nomor_dada . ' disimpan.');
    }

    public function destroy(HasilLomba $hasil)
    {
        $hasil->delete();

        return back()->with('success', 'Hasil dikosongkan.');
    }
}