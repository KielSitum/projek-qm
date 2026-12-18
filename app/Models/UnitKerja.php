<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitKerja extends Model
{
    protected $fillable = [
        'kode_kantor', 'nama', 'jenis', 'id_jenis_kantor', 'id_kelas_kantor', 'induk_cabang', 'induk_cabkor', 'alamat_kantor',
        'induk_id', 'jumlah_rhp', 'rating_pkat', 'rating_audit',
    ];

    public function getSingkatanAttribute(): string
    {
        return match ($this->jenis) {
            'Kantor Cabang' => 'KC',
            'Kantor Cabang Pembantu' => 'KCP',
            'Kantor Kas' => 'KK',
            'Unit Kerja Khusus' => 'UKK',
            default => $this->jenis,
        };
    }

    public function induk(): BelongsTo
    {
        return $this->belongsTo(self::class, 'induk_id');
    }

    /** RHP yang menentukan hitungan kantor cabang; jenis lain (KCP, UPT, payment point) selalu dihitung (null). */
    public function getRhpPenentuAttribute(): ?int
    {
        return $this->jenis === 'Kantor Cabang' ? $this->jumlah_rhp : null;
    }

    public function ratingPkats(): HasMany
    {
        return $this->hasMany(RatingPkat::class);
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
