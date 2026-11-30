<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealisasiPerjalananDinas extends Model
{
    protected $table = 'realisasi_perjalanan_dinas';

    protected $fillable = ['nomor_memo', 'jenis_audit', 'nominal'];

    protected function casts(): array
    {
        return ['nominal' => 'integer'];
    }
}
