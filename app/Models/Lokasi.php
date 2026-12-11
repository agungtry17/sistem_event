<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasi';

    protected $fillable = [
        'event_id',
        'kategori_id',
        'jenis',
        'nama',
        'alamat',
        'latitude',
        'longitude',
        'link_maps',
        'kilometer',
        'fasilitas',
        'keterangan',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
        'kilometer' => 'float',
    ];

    public const JENIS = [
        'start'         => 'Start',
        'finish'        => 'Finish',
        'water_station' => 'Water Station',
    ];

    public const FASILITAS = [
        'Air Mineral',
        'Isotonik',
        'Buah',
        'Gel Energi',
        'Medis',
        'Toilet',
    ];

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function event()    { return $this->belongsTo(Event::class, 'event_id'); }
    public function kategori() { return $this->belongsTo(KategoriLomba::class, 'kategori_id'); }
}