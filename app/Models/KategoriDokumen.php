<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriDokumen extends Model
{
    protected $guarded = [];

    public function jenisDokumens(): HasMany
    {
        return $this->hasMany(JenisDokumen::class);
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function getJudulAttribute(): string
    {
        return $this->kode.'. '.$this->nama;
    }
}
