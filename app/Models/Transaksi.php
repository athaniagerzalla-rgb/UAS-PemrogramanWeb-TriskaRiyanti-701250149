<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'nama_transaksi',
        'jenis',
        'kategori',
        'jumlah',
        'tanggal',
        'keterangan'
    ];
}
