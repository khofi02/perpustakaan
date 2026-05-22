<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $fillable = [
        'judul', 'isbn', 'penulis_id', 'kategori_id',
        'stok', 'cover', 'tahun_terbit', 'penerbit', 'deskripsi'
    ];

    public function penulis()
    {
        return $this->belongsTo(Penulis::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public function peminjamans()
    {
    return $this->hasMany(Peminjaman::class);
    }
}