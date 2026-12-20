<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';

    protected $fillable = [
        'id_pelanggan',
        'nomor_polisi',
        'merk_motor',
        'tipe_motor',
        'tahun_motor',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function transaksiServis()
    {
        return $this->hasMany(TransaksiServis::class, 'id_kendaraan');
    }
}