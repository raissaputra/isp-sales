<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    // Memberitahu Laravel bahwa kolom-kolom ini boleh diisi data
    protected $fillable = ['nama', 'kecepatan', 'harga', 'status'];
}
