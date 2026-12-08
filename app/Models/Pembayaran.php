<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $fillable = [
        'pendaftaran_id', 
        'jumlah', 
        'metode', 
        'nama_pengirim', 
        'tanggal_bayar',
        'bukti', 
        'status',
        'catatan_admin', 
        'diverifikasi_pada',
    ];
    protected $casts = [
        'tanggal_bayar'     => 'date',
        'diverifikasi_pada' => 'datetime',
    ];

    // withTrashed: pendaftaran yang di-soft-delete tidak membuat halaman error
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id')->withTrashed();
    }
}

