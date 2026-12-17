<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class XenditController extends Controller
{
    private function xendit()
    {
        return Http::withBasicAuth(config('services.xendit.secret_key'), '')
            ->baseUrl('https://api.xendit.co')
            ->acceptJson()
            ->timeout(15);
    }

    public function bayar(string $kode)
    {
        $p = Pendaftaran::with('kategori')->where('kode_checkin', $kode)->firstOrFail();

        if ($p->status_bayar !== 'menunggu') {
            return redirect()->route('daftar.status', $kode);
        }

        if ($p->invoice_id) {
            $lama = $this->xendit()->get('/v2/invoices/' . $p->invoice_id);
            if ($lama->failed()) {
                return back()->withErrors(['xendit' => 'Gagal mengecek pembayaran, coba lagi.']);
            }
            if (in_array($lama->json('status'), ['PAID', 'SETTLED'])) {
                $this->lunas($p);
                return redirect()->route('daftar.status', $kode);
            }
            if ($lama->json('status') === 'PENDING') {
                return redirect()->away($lama->json('invoice_url'));
            }
        }

        $res = $this->xendit()->post('/v2/invoices', [
            'external_id' => 'EVT-' . $p->id . '-' . time(),
            'amount' => (int) $p->kategori->biaya,
            'description' => 'Pendaftaran ' . $p->kategori->nama,
            'success_redirect_url' => route('xendit.cek', $kode),
            'failure_redirect_url' => route('xendit.cek', $kode),
        ]);

        if ($res->failed()) {
            logger()->error('Xendit create invoice', ['body' => $res->body()]);
            return back()->withErrors(['xendit' => 'Gagal membuat pembayaran, coba lagi.']);
        }

        $p->forceFill([
            'invoice_id' => $res->json('id'),
            'invoice_url' => $res->json('invoice_url'),
        ])->save();

        return redirect()->away($res->json('invoice_url'));
    }

    public function cek(string $kode)
    {
        $p = Pendaftaran::where('kode_checkin', $kode)->firstOrFail();

        if ($p->invoice_id) {
            $res = $this->xendit()->get('/v2/invoices/' . $p->invoice_id);
            if ($res->successful() && in_array($res->json('status'), ['PAID', 'SETTLED'])) {
                $this->lunas($p);
            }
        }

        $p->refresh();

        return $p->status_bayar === 'lunas'
            ? redirect()->route('daftar.status', $kode)->with('success', 'Pembayaran berhasil!')
            : redirect()->route('daftar.status', $kode)->withErrors(['xendit' => 'Pembayaran belum terkonfirmasi.']);
    }

    public function webhook(Request $request)
    {
        $token = (string) config('services.xendit.callback_token');
        $header = (string) $request->header('x-callback-token');
        abort_if($token === '' || ! hash_equals($token, $header), 401);

        $id = $request->input('id');
        if (is_string($id) && $id !== '' && in_array($request->input('status'), ['PAID', 'SETTLED'])) {
            $p = Pendaftaran::where('invoice_id', $id)->first();
            if ($p) {
                $this->lunas($p);
            }
        }

        return response()->json(['message' => 'ok']);
    }

    private function lunas(Pendaftaran $p): void
    {
        Pendaftaran::whereKey($p->id)
            ->where('status_bayar', 'menunggu')
            ->update(['status_bayar' => 'lunas']);

        $p->refresh();

        if ($p->status_bayar === 'lunas') {
            $p->berikanNomorDada(); // aman dipanggil dua kali
        } else {
            logger()->warning('Invoice dibayar tapi pendaftaran tidak bisa dilunaskan', ['id' => $p->id]);
        }
    }
}