<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perabot extends Model
{
    protected $fillable = [
        'id_perabot',
        'gambar',
        'nama_perabot',
        'bahan',
        'ukuran',
        'harga',
    ];
}