<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitKerja extends Model
{
    protected $fillable = ['nama', 'jenis', 'rating_pkat', 'rating_audit'];

    public function getSingkatanAttribute(): string
    {
        return match ($this->jenis) {
            'Kantor Cabang' => 'KC',
            'Kantor Cabang Pembantu' => 'KCP',
            'Unit Kerja Khusus' => 'UKK',
            default => $this->jenis,
        };
    }

    public function laporanAudits(): HasMany
    {
        return $this->hasMany(LaporanAudit::class);
    }

    public function rekomendasis(): HasMany
    {
        return $this->hasMany(Rekomendasi::class);
    }
}
