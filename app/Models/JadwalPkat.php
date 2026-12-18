<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Rencana pelaksanaan dan due date PKAT per jenis unit kantor dan tahun. */
class JadwalPkat extends Model
{
    protected $fillable = ['tahun', 'jenis', 'tanggal_rencana', 'due_date'];

    protected function casts(): array
    {
        return ['tanggal_rencana' => 'date', 'due_date' => 'date'];
    }
}
