<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mekanik extends Model
{
    protected $table = 'mekanik';
    protected $primaryKey = 'id_mekanik';

    protected $fillable = [
        'nama_mekanik',
        'no_hp',
        'alamat',
    ];

    public function transaksiServis()
    {
        return $this->hasMany(TransaksiServis::class, 'id_mekanik');
    }
}