<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HasilLomba;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExportController extends Controller
{
    private const JENIS = ['pendaftar', 'pembayaran', 'hasil', 'kehadiran'];

    public function index(Request $request)
    {
        $eventList = Event::orderByDesc('id')->get();

        $eventDefault = Pendaftaran::with('kategori')->latest('id')->first()?->kategori?->event_id;

        $event = $request->event
            ? ($eventList->firstWhere('id', (int) $request->event) ?? $eventList->first())
            : ($eventList->firstWhere('id', $eventDefault) ?? $eventList->first());

        return view('Admin.export', compact('eventList', 'event'));
    }

    public function unduh(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, self::JENIS, true), 404);

        $request->validate(['event' => 'required|exists:events,id']);

        $event = Event::findOrFail($request->event);

        [$header, $baris] = match ($jenis) {
            'pendaftar'  => $this->dataPendaftar($event),
            'pembayaran' => $this->dataPembayaran($event),
            'hasil'      => $this->dataHasil($event),
            'kehadiran'  => $this->dataKehadiran($event),
        };

        $namaFile = 'export-' . $jenis . '-' . Str::slug($event->title) . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($header, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // penanda UTF-8 untuk Excel

            fputcsv($out, $header, ';');

            foreach ($baris as $b) {
                $sel = array_map(function ($v) {
                    // NIK / angka panjang: ditulis sebagai teks agar digit tidak hilang
                    if (is_array($v)) {
                        return '="' . preg_replace('/\D/', '', $v['teks'] ?? '') . '"';
                    }

                    return $this->bersih($v);
                }, $b);

                fputcsv($out, $sel, ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ---------- Jenis data ----------

    private function dataPendaftar(Event $event): array
    {
        $data = Pendaftaran::with(['peserta', 'kategori'])
            ->whereHas('kategori', fn ($q) => $q->where('event_id', $event->id))
            ->orderBy('kategori_id')
            ->orderBy('nomor_dada')
            ->get();

        $header = ['No', 'Nomor Dada', 'Nama', 'NIK', 'Tanggal Lahir', 'Ukuran Jersey', 'Kategori',
            'Status Bayar', 'Status Race Pack', 'Check-in', 'Tanggal Daftar'];

        $baris = [];
        foreach ($data as $i => $p) {
            $baris[] = [
                $i + 1,
                $p->nomor_dada,
                $p->peserta->nama ?? '',
                ['teks' => $p->peserta->nik ?? ''],
                $this->tgl($p->peserta->tanggal_lahir ?? null, 'd/m/Y'),
                $p->peserta->ukuran_jersey ?? '',
                $p->kategori->nama ?? '',
                $p->status_bayar,
                $p->status_racepack,
                $this->tgl($p->checkin_at),
                $this->tgl($p->created_at),
            ];
        }

        return [$header, $baris];
    }

    private function dataPembayaran(Event $event): array
    {
        $data = Pembayaran::with(['pendaftaran.peserta', 'pendaftaran.kategori'])
            ->whereHas('pendaftaran.kategori', fn ($q) => $q->where('event_id', $event->id))
            ->orderBy('id')
            ->get();

        $header = ['No', 'Nomor Dada', 'Nama Peserta', 'Kategori', 'Jumlah (Rp)', 'Metode',
            'Nama Pengirim', 'Tanggal Bayar', 'Status', 'Catatan Admin', 'Diverifikasi Pada'];

        $baris = [];
        foreach ($data as $i => $b) {
            $baris[] = [
                $i + 1,
                $b->pendaftaran->nomor_dada ?? '',
                $b->pendaftaran->peserta->nama ?? '',
                $b->pendaftaran->kategori->nama ?? '',
                $b->jumlah,
                $b->metode,
                $b->nama_pengirim ?? '',
                $this->tgl($b->tanggal_bayar, 'd/m/Y'),
                $b->status,
                $b->catatan_admin ?? '',
                $this->tgl($b->diverifikasi_pada),
            ];
        }

        return [$header, $baris];
    }

    private function dataHasil(Event $event): array
    {
        $semua = HasilLomba::with(['pendaftaran.peserta', 'pendaftaran.kategori'])
            ->whereHas('pendaftaran.kategori', fn ($q) => $q->where('event_id', $event->id))
            ->get();

        $header = ['Kategori', 'Peringkat', 'Nomor Dada', 'Nama', 'Waktu Tempuh', 'Status', 'Catatan'];

        $baris = [];

        foreach ($semua->groupBy(fn ($h) => $h->pendaftaran?->kategori?->nama ?? '-')->sortKeys() as $namaKategori => $grup) {
            $finish = $grup->where('status', 'finish')
                ->whereNotNull('waktu_tempuh_detik')
                ->sortBy('waktu_tempuh_detik')
                ->values();

            // Peringkat sama untuk waktu yang sama (1, 2, 2, 4)
            $rank = 0;
            $prev = null;
            foreach ($finish as $i => $h) {
                if ($h->waktu_tempuh_detik !== $prev) {
                    $rank = $i + 1;
                    $prev = $h->waktu_tempuh_detik;
                }
                $baris[] = $this->barisHasil($namaKategori, $rank, $h);
            }

            $lainnya = $grup->reject(fn ($h) => $finish->contains('id', $h->id))
                ->sortBy(fn ($h) => $h->pendaftaran?->nomor_dada);

            foreach ($lainnya as $h) {
                $baris[] = $this->barisHasil($namaKategori, '', $h);
            }
        }

        return [$header, $baris];
    }

    private function barisHasil(string $kategori, $peringkat, HasilLomba $h): array
    {
        return [
            $kategori,
            $peringkat,
            $h->pendaftaran->nomor_dada ?? '',
            $h->pendaftaran->peserta->nama ?? '',
            $h->waktu_tempuh_detik === null ? '' : $h->waktu_format,
            strtoupper($h->status),
            $h->catatan ?? '',
        ];
    }

    private function dataKehadiran(Event $event): array
    {
        $data = Pendaftaran::with(['peserta', 'kategori'])
            ->whereHas('kategori', fn ($q) => $q->where('event_id', $event->id))
            ->where('status_bayar', 'lunas')
            ->whereNotNull('nomor_dada')
            ->orderBy('kategori_id')
            ->orderBy('nomor_dada')
            ->get();

        $header = ['No', 'Nomor Dada', 'Nama', 'Kategori', 'Ukuran Jersey', 'Status Race Pack',
            'Diambil Oleh', 'Waktu Pengambilan', 'Check-in', 'Waktu Check-in'];

        $baris = [];
        foreach ($data as $i => $p) {
            $baris[] = [
                $i + 1,
                $p->nomor_dada,
                $p->peserta->nama ?? '',
                $p->kategori->nama ?? '',
                $p->peserta->ukuran_jersey ?? '',
                $p->status_racepack,
                $p->racepack_pengambil ?? '',
                $this->tgl($p->racepack_diambil_at),
                $p->checkin_at ? 'Hadir' : 'Belum',
                $this->tgl($p->checkin_at),
            ];
        }

        return [$header, $baris];
    }

    // ---------- Bantuan ----------

    private function tgl($nilai, string $format = 'd/m/Y H:i'): string
    {
        return $nilai ? Carbon::parse($nilai)->format($format) : '';
    }

    // Cegah isi sel dijalankan sebagai rumus di Excel
    private function bersih($v)
    {
        if (! is_string($v)) {
            return $v;
        }

        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
    }
}