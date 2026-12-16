<?php

namespace App\Models;
use App\Models\KategoriLomba;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'quota',          
        'start_date',
        'end_date',
        'banner',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_featured' => 'boolean',
    ];

    public function kategori()
    {
        return $this->hasMany(KategoriLomba::class, 'event_id');
    }

    public function rundowns()
    {
        return $this->hasMany(Rundown::class, 'event_id');
    }
}
