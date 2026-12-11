<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita';

    protected $fillable = [
        'event_id',
        'user_id',
        'judul',
        'slug',
        'jenis',
        'ringkasan',
        'isi',
        'gambar',
        'status',
        'terbit_at',
    ];

    protected $casts = [
        'terbit_at' => 'datetime',
    ];

    public const JENIS = [
        'pengumuman' => 'Pengumuman',
        'berita'     => 'Berita',
        'tips'       => 'Tips Lari',
    ];

    public static function buatSlug(string $judul): string
    {
        $dasar = Str::slug($judul) ?: 'berita';
        $slug = $dasar;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function event()   { return $this->belongsTo(Event::class, 'event_id'); }
    public function penulis() { return $this->belongsTo(User::class, 'user_id'); }
}