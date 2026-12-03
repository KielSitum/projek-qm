<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExitMeeting extends Model
{
    public const DONE = 'Done';

    public const UNDONE = 'Undone';

    protected $fillable = ['unit_kantor', 'status', 'tanggal_pelaksanaan', 'nomor_memo'];

    protected function casts(): array
    {
        return ['tanggal_pelaksanaan' => 'date'];
    }
}
