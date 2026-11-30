<?php

namespace App\Http\Controllers;

use App\Models\Rekomendasi;
use App\Services\SlaService;
use Illuminate\Http\Request;

class TindakLanjutController extends Controller
{
    public const FILTER = [
        'semua' => 'Semua rekomendasi',
        'tertunda' => 'Risiko tinggi lewat tenggat',
        'selesai' => 'Selesai terverifikasi',
    ];

    public function index(Request $request, SlaService $sla)
    {
        $status = $request->query('status', 'semua');
        $status = array_key_exists($status, self::FILTER) ? $status : 'semua';

        $rekomendasis = Rekomendasi::with('unitKerja')
            ->when($status === 'tertunda', fn ($q) => $q->tinggiTertunda($sla->periodeSelesai()))
            ->when($status === 'selesai', fn ($q) => $q->where('status', Rekomendasi::SELESAI))
            ->orderBy('kode')
            ->get();

        return view('pages.tindak-lanjut', [
            'rekomendasis' => $rekomendasis,
            'status' => $status,
            'filters' => self::FILTER,
        ]);
    }
}
