<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setoran extends Model
{
    protected $fillable = [
        'nasabah_id',
        'kode_setoran',
        'tanggal_setoran',
        'total_berat',
        'total_nilai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_setoran' => 'date',
            'total_berat' => 'decimal:2',
            'total_nilai' => 'decimal:2',
        ];
    }

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function detailSetorans(): HasMany
    {
        return $this->hasMany(DetailSetoran::class);
    }
}