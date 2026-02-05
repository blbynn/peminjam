<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $fillable = [
        'id_peminjaman',
        'tanggal_pengembalian',
        'kondisi_pengembalian',
        'keterangan',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}
