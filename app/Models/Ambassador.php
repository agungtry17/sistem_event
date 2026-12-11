<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambassador extends Model
{
    use HasFactory;

    protected $table = 'ambassador';

    protected $fillable = [
        'event_id',
        'kategori_id',
        'nama',
        'jenis',
        'foto',
        'target_waktu',
        'bio',
        'instagram',
        'urutan',
        'status',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public const JENIS = [
        'pacer'      => 'Pacer',
        'ambassador' => 'Ambassador',
    ];

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    // Pace per km dari target waktu dan jarak kategori, mis. "6:00 /km"
    public function getPaceAttribute(): ?string
    {
        if ($this->jenis !== 'pacer' || !$this->target_waktu || !$this->kategori || !$this->kategori->jarak_km) {
            return null;
        }

        [$jam, $menit, $detik] = array_pad(explode(':', $this->target_waktu), 3, 0);
        $perKm = (int) round(((int) $jam * 3600 + (int) $menit * 60 + (int) $detik) / (float) $this->kategori->jarak_km);

        return intdiv($perKm, 60) . ':' . str_pad($perKm % 60, 2, '0', STR_PAD_LEFT) . ' /km';
    }

    public function event()    { return $this->belongsTo(Event::class, 'event_id'); }
    public function kategori() { return $this->belongsTo(KategoriLomba::class, 'kategori_id'); }
}