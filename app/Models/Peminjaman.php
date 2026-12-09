<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $fillable = ['anggota_id', 'buku_id', 'tangga_pinjam'];
    public function anggota() { return $this->belongsTo(Anggota::class); }
    public function buku() { return $this->belongsTo(Buku::class); }
}
