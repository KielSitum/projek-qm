<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Kunci tampilan aktif (pemimpin | bod | boc) yang dipilih pengguna. */
    protected function tampilan(): string
    {
        if (! auth()->user()?->isPindiv()) {
            return 'pemimpin';
        }

        $key = session('tampilan', 'pemimpin');

        return array_key_exists($key, config('audit.tampilan')) ? $key : 'pemimpin';
    }
}
