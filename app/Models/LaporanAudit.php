<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanAudit extends Model
{
    public const TERBIT = 'Terbit';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tanggal_audit' => 'date',
            'tanggal_pra_exit' => 'date',
            'tanggal_approval' => 'date',
            'tanggal_dirut' => 'date',
            'tanggal_dewan_komisaris' => 'date',
            'tanggal_direktur' => 'date',
            'tanggal_terbit' => 'date',
        ];
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(Auditor::class);
    }

    public function temuans(): HasMany
    {
        return $this->hasMany(Temuan::class);
    }

    public function rekomendasis(): HasMany
    {
        return $this->hasMany(Rekomendasi::class);
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }
}
