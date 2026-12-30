<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penarikan extends Model
{
    protected $fillable = [
        'nasabah_id',
        'kode_penarikan',
        'tanggal_penarikan',
        'jumlah',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penarikan' => 'date',
            'jumlah' => 'decimal:2',
        ];
    }

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class);
    }
}