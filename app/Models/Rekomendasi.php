<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rekomendasi extends Model
{
    public const SELESAI = 'Selesai terverifikasi';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tenggat' => 'date',
            'tanggal_verifikasi' => 'date',
        ];
    }

    public function laporanAudit(): BelongsTo
    {
        return $this->belongsTo(LaporanAudit::class);
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function temuan(): BelongsTo
    {
        return $this->belongsTo(Temuan::class);
    }

    public function scopeBelumSelesai(Builder $query): Builder
    {
        return $query->where('status', '!=', self::SELESAI);
    }

    /** Risiko tinggi yang belum terverifikasi dan sudah melewati tenggat pada tanggal posisi. */
    public function scopeTinggiTertunda(Builder $query, string $posisi): Builder
    {
        return $query->where('risiko', 'Tinggi')->belumSelesai()->whereDate('tenggat', '<=', $posisi);
    }
}
