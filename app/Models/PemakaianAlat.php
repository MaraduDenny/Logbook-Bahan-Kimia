<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PemakaianAlat extends Model
{
    protected $fillable = [
        'user_id',
        'nama_alat',
        'jumlah',
        'tanggal_pemakaian',
        'keterangan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
