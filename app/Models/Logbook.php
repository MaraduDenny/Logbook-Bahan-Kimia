<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    protected $fillable = [
        'bahan_id',
        'user_id',
        'tipe',
        'jumlah',
        'keterangan',
    ];

    public function bahan()
    {
        return $this->belongsTo(BahanKimia::class, 'bahan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}