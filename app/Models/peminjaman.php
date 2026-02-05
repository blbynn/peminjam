<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $fillable = [
        'id_pengguna',
        'id_alat',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'kondisi',
        'status',
        'keterangan',
    ];

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class, 'id_alat', 'id_alat');
    }

    public function pengembalian()
    {
        return $this->hasOne(pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }
}
