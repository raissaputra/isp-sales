<?php

use Illuminate\Support\Facades\Route;
use App\Models\Paket; // wajib di panggil agar route kenal dgn model paket
use App\Http\Controllers\PaketController; // Panggil Controller

// Route DASAR SESI 1 DAN 2
// Route::get('/', function () {
//     return view('BERANDA');
// });

// // Route dengan data (daftar paket)
// Route::get('/paket', function(){
//     // simulasi data dari database
//     // $paketInternet = [
//     //     ['id' => 1, 'nama' => 'Paket Bronze', 'kecepatan' => '20 Mbps', 'harga' => 250000, 'status' => 'aktif'],
//     //     ['id' => 2, 'nama' => 'Paket Silver', 'kecepatan' => '50 Mbps', 'harga' => 400000, 'status' => 'aktif'],
//     //     ['id' => 3, 'nama' => 'Paket Gold', 'kecepatan' => '100 Mbps', 'harga' => 700000, 'status' => 'promo'],
//     // ];
//     // ===== SESI 2 ======
//     // AJAIB: Paket::all() akan mengambil SEMUA data dari tabel pakets!
//     $paketInternet = Paket::all();

//     // kirim data ke view paket.index
//     return view('paket.index', [
//         'dataPaket' => $paketInternet
//     ]);
// });

// // route dengan parameter (detail paket)
// Route::get('/paket/{id}', function($id){
//     // return "ini adl halaman detail untuk paket dengan ID :" . $id;
//     // ===== SESI-2 =====
//     // findOrFail akan mencari data berdasarkan ID. Jika tidak ada, otomatis muncul halaman 404 Not Found
//     $paket = Paket::findOrFail($id);

//     return "Ini adalah halaman detail untuk: " . $paket->nama . " dengan kecepatan " . $paket->kecepatan;
// });


// ROUTE SESI 3 DENGAN CONTROLLER
Route::get('/', function () {
    return view('beranda');
});

// Arahkan URL ke fungsi-fungsi di dalam PaketController
Route::get('/paket', [PaketController::class, 'index']);
Route::get('/paket/tambah', [PaketController::class, 'create']); // Halaman Form
Route::post('/paket', [PaketController::class, 'store']); // Proses submit Form (Perhatikan ini pakai POST)
Route::get('/paket/{id}', [PaketController::class, 'show']);
