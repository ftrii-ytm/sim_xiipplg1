<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi'; // ⬅️ PENTING INI

    protected $fillable = [
        'id_reservasi',
        'id_kamar',
        'nama_tamu',
        'no_hp',
        'check_in',
        'check_out',
        'jumlah_tamu',
        'total_bayar',
        'status_reservasi',
    ];

    public function kamar()
    {
        return $this->belongsTo(DataKamar::class, 'id_kamar', 'id_kamar');
    }
}
