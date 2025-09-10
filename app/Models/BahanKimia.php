<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanKimia extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_bahan',
        'satuan',
        'stok',
        'nomor',
        'rumus_kimia',
        'kemasan',
        'keterangan',
    ];
}
