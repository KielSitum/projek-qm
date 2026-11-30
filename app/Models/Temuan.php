<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Temuan extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['tanggal_temuan' => 'date'];
    }

    public function laporanAudit(): BelongsTo
    {
        return $this->belongsTo(LaporanAudit::class);
    }

    /** Temuan awal yang diulang oleh temuan ini (null bila bukan temuan berulang). */
    public function temuanAwal(): BelongsTo
    {
        return $this->belongsTo(self::class, 'temuan_awal_id');
    }

    public function pengulangans(): HasMany
    {
        return $this->hasMany(self::class, 'temuan_awal_id');
    }

    public function buktis(): HasMany
    {
        return $this->hasMany(TemuanBukti::class);
    }

    public function rekomendasis(): HasMany
    {
        return $this->hasMany(Rekomendasi::class);
    }
}
