<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rundown extends Model
{
    use HasFactory;

    protected $table = 'rundown';

    protected $fillable = [
        'event_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'kegiatan',
        'lokasi',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Contoh: "05:30 - 06:00 WIB" atau "05:30 WIB"
    public function getWaktuAttribute(): string
    {
        $mulai = substr($this->jam_mulai, 0, 5);

        return $this->jam_selesai
            ? $mulai . ' - ' . substr($this->jam_selesai, 0, 5) . ' WIB'
            : $mulai . ' WIB';
    }

    public function event() { return $this->belongsTo(Event::class, 'event_id'); }
}