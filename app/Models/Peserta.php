<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $table = 'peserta';
    protected $fillable = [
        'nama', 
        'nik', 
        'email', 
        'telepon', 
        'tanggal_lahir', 
        'jenis_kelamin',
        'golongan_darah',
        'kontak_darurat_nama',
        'kontak_darurat_telp', 
        'ukuran_jersey',
    ];
    protected $casts = ['tanggal_lahir' => 'date'];

    public function pendaftaran() { return $this->hasMany(Pendaftaran::class, 'peserta_id'); }
}

