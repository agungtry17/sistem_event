<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriLomba extends Model
{
    use HasFactory;

    protected $table = 'kategori_lomba';
    protected $fillable = [
        'event_id', 
        'nama', 
        'jarak_km', 
        'biaya', 
        'kuota', 
        'usia_minimum',
        'jenis_kelamin', 
        'waktu_mulai', 
        'batas_waktu_menit',
        'nomor_dada_mulai', 
        'deskripsi', 
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function getBiayaRupiahAttribute(): string
    {
        return $this->biaya > 0 ? 'Rp ' . number_format($this->biaya, 0, ',', '.') : 'Gratis';
    }

    public function getBatasWaktuAttribute(): string
    {
        if (!$this->batas_waktu_menit) return '-';
            return intdiv($this->batas_waktu_menit, 60) . ' jam ' . ($this->batas_waktu_menit % 60) . ' menit';
    }

    public function pendaftaran() { return $this->hasMany(Pendaftaran::class, 'kategori_id'); }
}
