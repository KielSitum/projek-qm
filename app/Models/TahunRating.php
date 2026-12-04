<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tahun yang ditambahkan lewat filter rating, supaya tetap muncul di pilihan walau belum ada rating. */
class TahunRating extends Model
{
    protected $primaryKey = 'tahun';

    public $incrementing = false;

    protected $fillable = ['tahun'];
}
