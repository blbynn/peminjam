<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'id_kategori',
        'stok',
        'kondisi',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function peminjaman()
    {
        return $this->hasMany(peminjaman::class, 'id_alat', 'id_alat');
    }

    public function stokTersedia()
    {
        return $this->stok;
    }

    // Magic accessor so $alat->stok_tersedia calls stokTersedia() method
    public function __get($key)
    {
        if ($key === 'stok_tersedia') {
            return $this->stokTersedia();
        }
        return parent::__get($key);
    }
}
