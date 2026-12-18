<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealisasiPerjalananDinas extends Model
{
    protected $table = 'realisasi_perjalanan_dinas';

    protected $fillable = ['judul_audit', 'jenis_audit', 'tahun', 'nominal', 'realisasi'];

    protected function casts(): array
    {
        return ['nominal' => 'integer', 'realisasi' => 'integer', 'tahun' => 'integer'];
    }
}
