<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingAudit extends Model
{
    protected $fillable = ['unit_kerja_id', 'tahun', 'rating'];
}
