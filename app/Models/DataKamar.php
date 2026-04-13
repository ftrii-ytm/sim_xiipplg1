<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKamar extends Model
{
    protected $table = 'datakamar';
    protected $fillable = [
        'id_kamar','no_kamar','tipe_kamar','harga_kamar','status_kamar'
    ];


    // relasi ke tabel reservasi
    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'id_kamar', 'id_kamar');
    }
}
