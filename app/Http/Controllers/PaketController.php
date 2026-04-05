<?php

namespace App\Http\Controllers;
use App\Models\Paket;

use Illuminate\Http\Request;

class PaketController extends Controller
{
    // 1. Menapilkan daftar paket
    public function index()
    {
        $paketInternet = Paket::all();
        return view ('paket.index', ['dataPaket' => $paketInternet]);
    }

    // 2. Menampilkan form tambah paket
    public function create()
    {
        return view('paket.create');
    }

    // 3. Memproses data dari form dan menyimpannya ke database
    public function store(Request $request)
    {
        // VALIDASI: Memastikan data yang diisi pengguna sudah benar
        $dataValid = $request->validate([
            'nama' => 'required|string|max:255',
            'kecepatan' => 'required|string',
            'harga' => 'required|numeric|min:50000', // Harus angka, minimal 50.000
            'status' => 'required|in:aktif,promo',
        ]);

        // Jika validasi lolos, simpan ke database menggunakan Eloquent
        Paket::create($dataValid);

        // Arahkan kembali ke halaman daftar paket dengan pesan sukses
        return redirect('/paket')->with('sukses', 'Paket internet baru berhasil ditambahkan!');
    }

    // 4. Menampilkan detail satu paket
    public function show($id)
    {
        $paket = Paket::findOrFail($id);
        return "Ini adalah halaman detail untuk: " . $paket->nama;
    }
}
