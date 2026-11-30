<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelatihanAuditor extends Model
{
    public const JENIS = ['Pelatihan', 'Sertifikasi'];

    protected $fillable = ['auditor_id', 'jenis', 'nama', 'penyelenggara', 'tanggal', 'berlaku_sampai'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'berlaku_sampai' => 'date',
        ];
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(Auditor::class);
    }
}
