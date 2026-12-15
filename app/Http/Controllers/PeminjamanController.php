<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    // INNER JOIN
    public function inner()
    {
        $data = Peminjaman::join(
            'anggota',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->join(
            'buku',
            'buku.id',
            '=',
            'peminjaman.buku_id'
        )
        ->select(
            'anggota.nama',
            'buku.judul',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // LEFT JOIN
    public function left()
    {
        $data = Anggota::leftJoin(
            'peminjaman',
            'anggota.id',
            '=',
            'peminjaman.anggota_id'
        )
        ->select(
            'anggota.nama',
            'peminjaman.tanggal_pinjam'
        )
        ->get();

        return response()->json($data);
    }

    // RELASI
    public function relasi()
    {
        $data = Peminjaman::with([
            'anggota',
            'buku'
        ])->get();

        return response()->json($data);
    }

    // DATA AKTIF
    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    // JUMLAH PEMINJAMAN
    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
