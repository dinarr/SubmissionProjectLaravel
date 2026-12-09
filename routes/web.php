<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('welcome', [
    ]);
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::get('hello', function () {
    return 'Hello, Laravel';
});

Route::get('/sapa', function () {
return 'Selamat datang di Aplikasi Perpustakaan Kampus!';
});

Route::get('/tanggal', fn () => now()->translatedFormat('l, d F Y'));

Route::get('/info', fn () => [
'aplikasi' => 'Perpustakaan Kampus',
'versi' => '1.0',
'framework' => 'Laravel 13',
]);

Route::get('/anggota/{nama}', function (string $nama) {
return "Anggota perpustakaan: {$nama}";
});

Route::get('/rak/{genre?}', function (?string $genre = 'umum') {
return "Menampilkan rak buku genre: {$genre}";
});

Route::get('/buku/{kategori}/tahun/{tahun}', function (string $kategori, int
$tahun) {
return "Buku kategori {$kategori} terbitan tahun {$tahun}";
});

Route::get('/peminjaman/{id}', function (int $id) {
return "Detail peminjaman nomor {$id}";
})->whereNumber('id');

Route::get('/penulis/{nama}', function (string $nama) {
return "Penulis: {$nama}";
})->whereAlpha('nama');

Route::get('/isbn/{isbn}', function (string $isbn) {
return "ISBN: {$isbn}";
})->where('isbn', '[0-9]{13}');

Route::get('/status/{status}', function (string $status) {
return "Status peminjaman: {$status}";
})->whereIn('status', ['dipinjam', 'dikembalikan', 'terlambat']);

Route::view('/layanan', 'layanan')->name('layanan');

Route::get('/bantuan', function () {
return view('bantuan', ['telepon' => '(024) 1234567']);
})->name('bantuan');

Route::prefix('petugas')->name('petugas.')->group(function () {
Route::get('/beranda', fn () => 'Beranda Petugas')
->name('beranda'); // URL: /petugas/beranda, nama: petugas.beranda
Route::get('/laporan', fn () => 'Laporan Peminjaman')
->name('laporan'); // URL: /petugas/laporan, nama: petugas.laporan
});

Route::redirect('/home', '/');

Route::permanentRedirect('/katalog-lama', '/info');

//dinar baik 

use App\Http\Controllers\ProdukController;

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');

/*Route::get('/produk/{id}', function($id){
    return 'produk #' . id;
});
*/

Route::get('/', function () {
    return redirect('/mahasiswa');
});

Route::get('/profil', [
    MahasiswaController::class,
    'profil'
])->name('mahasiswa.profil');

Route::get('/mahasiswa', [
    MahasiswaController::class,
    'index'
])->name('mahasiswa.index');

Route::get('/mahasiswa/{nim}', [
    MahasiswaController::class,
    'show'
])->name('mahasiswa.show');   

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');
    
// Menampilkan daftar mata kuliah
Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

// Form tambah mata kuliah
Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

// Menyimpan data mata kuliah
Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

// Menampilkan detail mata kuliah
Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

Route::get('/berita', [BeritaController::class, 'index']);

Route::get('/berita/create', [BeritaController::class, 'create']);

Route::post('/berita', [BeritaController::class, 'store']);

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{jurusan}', [JurusanController::class, 'show'])
    ->name('jurusan.show');

Route::get('/jurusan/{jurusan}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{jurusan}', [JurusanController::class, 'update'])
    ->name('jurusan.update');


// ROUTE PRAKTIKUM JOIN ELOQUENT

Route::controller(PeminjamanController::class)->group(function () {

    Route::get('/inner', 'inner');

    Route::get('/left', 'left');

    Route::get('/relasi', 'relasi');

    Route::get('/aktif', 'aktif');

    Route::get('/jumlah', 'jumlah');

});
