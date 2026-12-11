<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rute extends Model
{
    use HasFactory;

    protected $table = 'rute';

    protected $fillable = [
        'event_id',
        'kategori_id',
        'nama',
        'deskripsi',
        'peta',
        'link_peta',
        'urutan',
        'status',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function event()    { return $this->belongsTo(Event::class, 'event_id'); }
    public function kategori() { return $this->belongsTo(KategoriLomba::class, 'kategori_id'); }
}