<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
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
        'status_racepack',
        'racepack_diambil_at',
        'racepack_pengambil',
        'kode_checkin',
        'checkin_at',
    ];

    protected $casts = [
        'racepack_diambil_at' => 'datetime',
        'checkin_at' => 'datetime',
    ];

    public function berikanNomorDada(): void
    {
        DB::transaction(function () {
            $kategori = KategoriLomba::lockForUpdate()->findOrFail($this->kategori_id);

            // cek ulang setelah lock, data di memori bisa sudah usang
            $terkini = static::withTrashed()->lockForUpdate()->find($this->id);
            if ($terkini->nomor_dada) {
                $this->nomor_dada = $terkini->nomor_dada;
                return;
            }

            $terbesar = static::withTrashed()
                ->where('kategori_id', $kategori->id)
                ->whereNotNull('nomor_dada')
                ->lockForUpdate()               
                ->pluck('nomor_dada')
                ->map(fn ($n) => (int) $n)
                ->max();

            $mulai = (int) ($kategori->nomor_dada_mulai ?: 1);

            $this->nomor_dada = $terbesar ? max($terbesar + 1, $mulai) : $mulai;
            $this->save();
        });
    }

    protected static function booted(): void
    {
        static::creating(function ($pendaftaran) {
            if (empty($pendaftaran->kode_checkin)) {
                do {
                    $kode = strtoupper(Str::random(10));
                } while (static::withTrashed()->where('kode_checkin', $kode)->exists());

                $pendaftaran->kode_checkin = $kode;
            }
        });
    }

    public function peserta()  { return $this->belongsTo(Peserta::class, 'peserta_id'); }
    public function kategori() { return $this->belongsTo(KategoriLomba::class, 'kategori_id'); }
    public function pembayaran() { return $this->hasMany(Pembayaran::class, 'pendaftaran_id'); }
    public function hasil() { return $this->hasOne(HasilLomba::class);}
}   


