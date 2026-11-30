<?php

namespace App\Http\Controllers;

use App\Models\LaporanAudit;
use App\Models\UnitKerja;
use App\Services\SlaService;
use Carbon\CarbonInterface;

class PkatController extends Controller
{
    public function index(SlaService $sla)
    {
        $laporans = LaporanAudit::with('unitKerja')
            ->where('tahun_pkat', config('audit.tahun_pkat'))
            ->get();

        $realisasi = collect(config('audit.jenis_unit'))->map(function ($jenis) use ($laporans) {
            $set = $laporans->filter(fn ($l) => $l->unitKerja->jenis === $jenis);
            $terbit = $set->where('status', LaporanAudit::TERBIT)->count();

            return ['jenis' => $jenis, 'target' => $set->count(), 'terbit' => $terbit, 'proses' => $set->count() - $terbit];
        });
        $total = [
            'jenis' => 'Total',
            'target' => $realisasi->sum('target'),
            'terbit' => $realisasi->sum('terbit'),
            'proses' => $realisasi->sum('proses'),
        ];

        $posisi = $sla->periodeSelesai();
        $tahap = function (?CarbonInterface $tgl, CarbonInterface $praExit, CarbonInterface $batas) use ($sla) {
            return $tgl
                ? $sla->hariKerjaBerlalu($praExit, $tgl).' HK · '.($tgl->lte($batas) ? 'tepat waktu' : 'terlambat')
                : 'Menunggu';
        };

        $sladata = $laporans->whereNotNull('tanggal_pra_exit')->sortBy('tanggal_pra_exit')->map(function ($l) use ($sla, $tahap, $posisi) {
            $batas = $sla->batas($l->tanggal_pra_exit);

            return [
                'laporan' => $l,
                'batas' => $batas,
                'tahap_approval' => $tahap($l->tanggal_approval, $l->tanggal_pra_exit, $batas),
                'penilaian' => $tahap($l->tanggal_dewan_komisaris, $l->tanggal_pra_exit, $batas),
                'triwulan_depan' => $batas->gt($posisi),
            ];
        });

        return view('pages.pkat', [
            'realisasi' => $realisasi,
            'total' => $total,
            'sladata' => $sladata,
            'ratings' => UnitKerja::whereNotNull('rating_pkat')->orderBy('jenis')->orderBy('nama')->get(),
        ]);
    }
}
