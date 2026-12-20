<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiServis extends Model
{
    protected $table = 'transaksi_servis';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_kendaraan',
        'id_mekanik',
        'id_jenis_servis',
        'tanggal_servis',
        'keluhan',
        'total_biaya',
        'status',
        'status_pembayaran',
        'tanggal_pembayaran',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan');
    }

    public function mekanik()
    {
        return $this->belongsTo(Mekanik::class, 'id_mekanik');
    }

    public function jenisServis()
    {
        return $this->belongsTo(JenisServis::class, 'id_jenis_servis');
    }
}