<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Pendaftaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pendaftaran';
    protected $fillable = [
        'peserta_id', 
        'kategori_id', 
        'nomor_dada', 
        'status_bayar', 
        'status_racepack'
    ];

    public function berikanNomorDada(): void
    {
        if ($this->nomor_dada) {
            return; // sudah punya nomor, jangan diganti
        }

        DB::transaction(function () {
            // kunci baris kategori agar dua verifikasi tidak mendapat nomor sama
            $kategori = KategoriLomba::lockForUpdate()->findOrFail($this->kategori_id);

            $terbesar = static::withTrashed()
                ->where('kategori_id', $kategori->id)
                ->whereNotNull('nomor_dada')
                ->pluck('nomor_dada')
                ->map(fn ($n) => (int) $n)
                ->max();

            $mulai = (int) ($kategori->nomor_dada_mulai ?: 1);

            $this->nomor_dada = $terbesar ? max($terbesar + 1, $mulai) : $mulai;
            $this->save();
        });
    }

    public function peserta()  { return $this->belongsTo(Peserta::class, 'peserta_id'); }
    public function kategori() { return $this->belongsTo(KategoriLomba::class, 'kategori_id'); }
    public function pembayaran() { return $this->hasMany(Pembayaran::class, 'pendaftaran_id'); }
    public function hasil() { return $this->hasOne(HasilLomba::class);}
}   


