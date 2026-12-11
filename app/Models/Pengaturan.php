<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_situs',
        'tagline',
        'deskripsi',
        'logo',
        'email',
        'telepon',
        'whatsapp',
        'alamat',
        'instagram',
        'facebook',
        'youtube',
        'tiktok',
    ];

    // Pengaturan hanya satu baris; dibuat otomatis bila belum ada
    public static function ambil(): self
    {
        return static::first() ?? static::create([
            'nama_situs' => config('app.name', 'Event Lari'),
        ]);
    }
}