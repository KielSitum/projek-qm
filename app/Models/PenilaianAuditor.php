<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenilaianAuditor extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
        ];
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(Auditor::class);
    }
}
