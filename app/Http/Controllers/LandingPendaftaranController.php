<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriLomba;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingPendaftaranController extends Controller
{
    // ASUMSI: samakan dengan nilai yang dipakai di admin
    private const PENDING = 'menunggu';
    private const LUNAS   = 'lunas';
    private const DITOLAK = 'batal';

    private function ambil(string $slug, int $kategoriId): array
    {
        $event = Event::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $kategori = KategoriLomba::where('event_id', $event->id)->findOrFail($kategoriId);
        return [$event, $kategori];
    }

    // pendaftaran yang ditolak tidak memakai kuota
    private function sisaKuota(KategoriLomba $kategori): int
    {
        $terisi = Pendaftaran::where('kategori_id', $kategori->id)
            ->whereIn('status_bayar', [self::PENDING, self::LUNAS])
            ->count();

        return max($kategori->kuota - $terisi, 0);
    }

    public function create(string $slug, int $kategori)
    {
        [$event, $kategori] = $this->ambil($slug, $kategori);
        $sisa = $this->sisaKuota($kategori);

        return view('landing.daftar', compact('event', 'kategori', 'sisa'));
    }

    public function store(Request $request, string $slug, int $kategori)
    {
        [$event, $kategori] = $this->ambil($slug, $kategori);

        $data = $request->validate([
            'nama'                => 'required|string|max:100',
            'nik'                 => 'required|digits:16',
            'email'               => 'required|email|max:100',
            'telepon'             => 'required|string|max:20',
            'tanggal_lahir'       => 'required|date|before:today',
            'jenis_kelamin'       => 'required|in:putra,putri',              
            'golongan_darah'      => 'nullable|in:A,B,AB,O',
            'kontak_darurat_nama' => 'required|string|max:100',
            'kontak_darurat_telp' => 'required|string|max:20',
            'ukuran_jersey'       => 'required|in:S,M,L,XL,XXL',      // ASUMSI
        ]);

        // usia dihitung pada hari lomba
        $usia = (int) Carbon::parse($data['tanggal_lahir'])->diffInYears($event->start_date);
        if ($kategori->usia_minimum && $usia < $kategori->usia_minimum) {
            return back()->withInput()->withErrors([
                'tanggal_lahir' => "Usia minimum kategori ini {$kategori->usia_minimum} tahun.",
            ]);
        }

        // ASUMSI: kolom jenis_kelamin kategori berisi L / P, selain itu dianggap terbuka untuk semua
        $khusus = strtoupper((string) $kategori->jenis_kelamin);
        if (in_array($khusus, ['L', 'P']) && $khusus !== $data['jenis_kelamin']) {
            return back()->withInput()->withErrors([
                'jenis_kelamin' => 'Kategori ini tidak untuk jenis kelamin tersebut.',
            ]);
        }

        // ASUMSI: satu NIK hanya boleh satu kategori per event
        $sudahAda = Pendaftaran::whereHas('peserta', fn ($q) => $q->where('nik', $data['nik']))
            ->whereHas('kategori', fn ($q) => $q->where('event_id', $event->id))
            ->where('status_bayar', '!=', self::DITOLAK)
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors(['nik' => 'NIK ini sudah terdaftar di event ini.']);
        }

        $pendaftaran = DB::transaction(function () use ($kategori, $data) {
            // kunci baris kategori agar dua orang tidak merebut kuota terakhir bersamaan
            $kat = KategoriLomba::lockForUpdate()->findOrFail($kategori->id);

            if ($this->sisaKuota($kat) <= 0) {
                return null;
            }

            // firstOrCreate: data peserta lama tidak ditimpa lewat form publik
            $peserta = Peserta::firstOrCreate(
                ['nik' => $data['nik']],
                collect($data)->except('nik')->all()
            );

            return Pendaftaran::create([
                'peserta_id'   => $peserta->id,
                'kategori_id'  => $kat->id,
                'status_bayar' => $kat->biaya > 0 ? self::PENDING : self::LUNAS,
            ]);
        });

        if (!$pendaftaran) {
            return back()->withInput()->withErrors(['kuota' => 'Maaf, kuota kategori ini sudah penuh.']);
        }

        // kategori gratis: langsung lunas dan dapat nomor dada
        if ($pendaftaran->status_bayar === self::LUNAS) {
            $pendaftaran->berikanNomorDada();
        }

        return redirect()->route('daftar.status', $pendaftaran->kode_checkin);
    }

    public function status(string $kode)
    {
        $pendaftaran = Pendaftaran::with(['peserta', 'kategori.event', 'pembayaran'])
            ->where('kode_checkin', $kode)->firstOrFail();

        return view('landing.pendaftaranstatus', compact('pendaftaran'));
    }

    public function bayar(Request $request, string $kode)
    {
        $pendaftaran = Pendaftaran::with('kategori')->where('kode_checkin', $kode)->firstOrFail();

        if ($pendaftaran->status_bayar === self::LUNAS) {
            return redirect()->route('daftar.status', $kode);
        }

        $request->validate([
            'nama_pengirim' => 'required|string|max:100',
            'tanggal_bayar' => 'required|date|before_or_equal:today',
            'bukti'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bukti = $request->file('bukti');
        $bukti->storeAs('buktibayar', $bukti->hashName(), 'public');

        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jumlah'         => $pendaftaran->kategori->biaya,
            'metode'         => 'transfer',
            'nama_pengirim'  => $request->nama_pengirim,
            'tanggal_bayar'  => $request->tanggal_bayar,
            'bukti'          => $bukti->hashName(),
            'status'         => self::PENDING,
        ]);

        // jika sebelumnya ditolak, kembali menunggu verifikasi
        $pendaftaran->update(['status_bayar' => self::PENDING]);

        return back()->with('success', 'Bukti pembayaran terkirim. Mohon tunggu verifikasi admin.');
    }
}