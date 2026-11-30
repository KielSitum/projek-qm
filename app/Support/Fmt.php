<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Fmt
{
    private const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    /** 10 Jul */
    public static function tgl(?CarbonInterface $d): string
    {
        return $d ? $d->format('d').' '.self::BULAN[$d->month - 1] : '—';
    }

    public static function bulan(CarbonInterface $d): string
    {
        return self::BULAN[$d->month - 1];
    }

    public static function rupiah(int|float $n): string
    {
        return 'Rp '.number_format($n, 0, ',', '.');
    }

    public static function angka(int|float $n, int $desimal = 2): string
    {
        return number_format($n, $desimal, ',', '.');
    }
}
