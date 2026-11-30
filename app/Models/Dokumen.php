<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['tanggal_terbit' => 'date'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriDokumen::class, 'kategori_dokumen_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisDokumen::class, 'jenis_dokumen_id');
    }

    public function laporanAudit(): BelongsTo
    {
        return $this->belongsTo(LaporanAudit::class);
    }

    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class);
    }

    /** Pencarian bebas pada nomor, judul, tema, dan nama unit. */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        foreach (preg_split('/\s+/', trim((string) $kata), -1, PREG_SPLIT_NO_EMPTY) as $w) {
            $query->where(fn ($q) => $q
                ->where('nomor', 'like', "%{$w}%")
                ->orWhere('judul', 'like', "%{$w}%")
                ->orWhere('tema', 'like', "%{$w}%")
                ->orWhereHas('unitKerja', fn ($u) => $u->where('nama', 'like', "%{$w}%")));
        }

        return $query;
    }
}
