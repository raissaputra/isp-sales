<?php

use Illuminate\Support\Facades\Route;

// Route dasar
Route::get('/', function () {
    return view('BERANDA');
});

// Route dengan data (daftar paket)
Route::get('/paket', function(){
    // simulasi data dari database
    $paketInternet = [
        ['id' => 1, 'nama' => 'Paket Bronze', 'kecepatan' => '20 Mbps', 'harga' => 250000, 'status' => 'aktif'],
        ['id' => 2, 'nama' => 'Paket Silver', 'kecepatan' => '50 Mbps', 'harga' => 400000, 'status' => 'aktif'],
        ['id' => 3, 'nama' => 'Paket Gold', 'kecepatan' => '100 Mbps', 'harga' => 700000, 'status' => 'promo'],
    ];

    // kirim data ke view paket.index
    return view('paket.index', [
        'dataPaket' => $paketInternet
    ]);
});

// route dengan parameter (detail paket)
Route::get('/paket/{id}', function($id){
    return "ini adl halaman detail untuk paket dengan ID :" . $id;
});
