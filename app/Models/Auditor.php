<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Auditor extends Model
{
    protected $fillable = ['kode', 'nama', 'email', 'jabatan', 'cabang', 'id_kantor'];

    public function laporanAudits(): HasMany
    {
        return $this->hasMany(LaporanAudit::class);
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(PenilaianAuditor::class);
    }

    public function pelatihans(): HasMany
    {
        return $this->hasMany(PelatihanAuditor::class);
    }

    /** Cari semua kata pada nama atau kode auditor, dan/atau jabatan persis. */
    public function scopeCari(Builder $query, ?string $kata, ?string $jabatan): Builder
    {
        foreach (preg_split('/\s+/', trim((string) $kata), -1, PREG_SPLIT_NO_EMPTY) as $w) {
            $query->where(fn ($q) => $q->where('nama', 'like', "%{$w}%")->orWhere('kode', 'like', "%{$w}%"));
        }

        return $query->when($jabatan, fn ($q) => $q->where('jabatan', $jabatan));
    }
}
