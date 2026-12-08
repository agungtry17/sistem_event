<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilLomba extends Model
{
    use HasFactory;

    protected $table = 'hasil_lomba';

    protected $fillable = ['pendaftaran_id', 'waktu_tempuh_detik', 'status', 'catatan'];

    public const STATUS = [
        'finish' => 'Finish',
        'dnf'    => 'DNF (Tidak Menyelesaikan)',
        'dns'    => 'DNS (Tidak Start)',
        'dsq'    => 'DSQ (Diskualifikasi)',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class)->withTrashed();
    }

    // Tampilan JJ:MM:DD dari detik
    public function getWaktuFormatAttribute(): string
    {
        if ($this->waktu_tempuh_detik === null) {
            return '-';
        }
        $d = $this->waktu_tempuh_detik;
        return sprintf('%02d:%02d:%02d', intdiv($d, 3600), intdiv($d % 3600, 60), $d % 60);
    }
}
