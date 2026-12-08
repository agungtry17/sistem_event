<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $daftarPembayaran = Pembayaran::with(['pendaftaran.peserta', 'pendaftaran.kategori.event'])->latest()->get();
        return view('admin.pembayaran', compact('daftarPembayaran'));
    }

    public function create()
    {
        $daftarPendaftaran = Pendaftaran::with(['peserta', 'kategori.event'])
            ->where('status_bayar', '!=', 'lunas')
            ->latest()->get();
        return view('admin.pembayarancreate', compact('daftarPendaftaran'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'jumlah'         => 'required|integer|min:1',
            'metode'         => 'required|in:transfer,qris,tunai',
            'nama_pengirim'  => 'nullable|string|max:255',
            'tanggal_bayar'  => 'required|date|before_or_equal:today',
            'bukti'          => 'required_unless:metode,tunai|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [], [
            'pendaftaran_id' => 'pendaftaran',
            'nama_pengirim'  => 'nama pengirim',
            'tanggal_bayar'  => 'tanggal bayar',
            'bukti'          => 'bukti pembayaran',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($request->pendaftaran_id);
        if ($pendaftaran->status_bayar === 'lunas') {
            return back()->withInput()->with(['error' => 'Pendaftaran ini sudah lunas.']);
            
        }

        $pathBukti = $request->hasFile('bukti')
            ? $request->file('bukti')->store('bukti-bayar', 'public')
            : null;

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jumlah'         => $request->jumlah,
            'metode'         => $request->metode,
            'nama_pengirim'  => $request->nama_pengirim,
            'tanggal_bayar'  => $request->tanggal_bayar,
            'bukti'          => $pathBukti,
        ]);

        return redirect()->route('admin-pembayaran.index')->with(['success' => 'Pembayaran berhasil dicatat, menunggu verifikasi.']);
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['pendaftaran.peserta', 'pendaftaran.kategori.event'])->findOrFail($id);
        return view('admin.pembayaranshow', compact('pembayaran'));
    }

    // update = proses verifikasi (setujui / tolak)
    public function update(Request $request, $id): RedirectResponse
    {
        $pembayaran = Pembayaran::with('pendaftaran.kategori')->findOrFail($id);

        $request->validate([
            'status'        => 'required|in:diverifikasi,ditolak',
            'catatan_admin' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [], ['catatan_admin' => 'catatan']);

        // sesuaikan nama kolom biaya dengan tabel kategori_lomba
        $biaya = $pembayaran->pendaftaran->kategori->biaya;
        if ($request->status === 'diverifikasi' && $pembayaran->jumlah < $biaya) {
            return back()->with(['error' => 'Jumlah dibayar kurang dari biaya kategori. Tolak pembayaran atau minta pelunasan.']);
        }

        DB::transaction(function () use ($request, $pembayaran) {
            $pembayaran->update([
                'status'            => $request->status,
                'catatan_admin'     => $request->catatan_admin,
                'diverifikasi_pada' => now(),
            ]);

            $pembayaran->pendaftaran->update([
                'status_bayar' => $request->status === 'diverifikasi' ? 'lunas' : 'menunggu',
            ]);
        });
        
        if ($pembayaran->status === 'diverifikasi') {
            $pembayaran->pendaftaran->berikanNomorDada();
        }
        return redirect()->route('admin-pembayaran.index')->with(['success' => 'Pembayaran berhasil diproses.']);
    }

    public function destroy($id): RedirectResponse
    {
        $pembayaran = Pembayaran::findOrFail($id);

        DB::transaction(function () use ($pembayaran) {
            $pendaftaran = $pembayaran->pendaftaran;
            $pembayaran->delete();

            // kembalikan status bila tidak ada lagi pembayaran terverifikasi
            if ($pendaftaran && !$pendaftaran->pembayaran()->where('status', 'diverifikasi')->exists()) {
                $pendaftaran->update(['status_bayar' => 'menunggu']);
            }
        });

        if ($pembayaran->bukti) {
            Storage::disk('public')->delete($pembayaran->bukti);
        }

        return redirect()->route('admin-pembayaran.index')->with(['success' => 'Data pembayaran berhasil dihapus.']);
    }
}
