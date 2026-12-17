<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sponsor extends Model
{
    use HasFactory;

    protected $table = 'sponsor';

    protected $fillable = [
        'event_id',
        'nama',
        'tingkat',
        'logo',
        'website',
        'urutan',
        'status',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public const TINGKAT = [
        'utama'     => 'Sponsor Utama',
        'platinum'  => 'Sponsor Platinum',
        'emas'      => 'Sponsor Emas',
        'perak'     => 'Sponsor Perak',
        'pendukung' => 'Mitra Pendukung',
    ];

    public function getTingkatLabelAttribute(): string
    {
        return self::TINGKAT[$this->tingkat] ?? $this->tingkat;
    }

    public function event() 
    { 
        return $this->belongsTo(Event::class, 'event_id'); 
    }
}