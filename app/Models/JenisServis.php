<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisServis extends Model
{
    protected $table = 'jenis_servis';
    protected $primaryKey = 'id_jenis_servis';

    protected $fillable = [
        'nama_servis',
        'deskripsi',
        'harga_servis',
    ];

    public function transaksiServis()
    {
        return $this->hasMany(TransaksiServis::class, 'id_jenis_servis');
    }
}