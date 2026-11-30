<?php

namespace App\Http\Controllers;

use App\Models\Temuan;
use App\Services\SlaService;
use App\Support\Fmt;
use Illuminate\Http\Request;

class AnalisisTemuanController extends Controller
{
    public function index(Request $request, SlaService $sla)
    {
        $mode = $request->query('mode') === 'berulang' ? 'berulang' : 'tren';

        $data = ['mode' => $mode];

        if ($mode === 'berulang') {
            $data['berulang'] = Temuan::with(['temuanAwal.buktis', 'buktis', 'laporanAudit.unitKerja'])
                ->whereNotNull('temuan_awal_id')
                ->orderBy('tanggal_temuan')
                ->get()
                ->map(function (Temuan $t) {
                    $baris = collect();
                    foreach ([$t->temuanAwal, $t] as $x) {
                        $baris->push(['tanggal' => $x->tanggal_temuan, 'isi' => $x->kode.' · '.$x->uraian]);
                        foreach ($x->buktis as $b) {
                            $baris->push(['tanggal' => $b->tanggal, 'isi' => $b->keterangan]);
                        }
                    }

                    return ['unit' => $t->laporanAudit->unitKerja->nama, 'baris' => $baris->sortBy('tanggal')->values()];
                });
        } else {
            $bulan = [];
            for ($m = $sla->periodeMulai()->copy()->startOfMonth(); $m->lte($sla->periodeSelesai()); $m->addMonth()) {
                $bulan[] = $m->copy();
            }

            $temuans = Temuan::whereBetween('tanggal_temuan', [$sla->periodeMulai(), $sla->periodeSelesai()])->get();
            $baris = $temuans
                ->groupBy(fn ($t) => $t->aktivitas.' · '.$t->jenis_penyimpangan)
                ->map(fn ($group, $label) => [
                    'label' => $label,
                    'bulan' => collect($bulan)->map(fn ($m) => $group->filter(
                        fn ($t) => $t->tanggal_temuan->isSameMonth($m) && $t->tanggal_temuan->year === $m->year
                    )->count())->all(),
                ])->values();

            $data['kolom'] = collect($bulan)->map(fn ($m) => Fmt::bulan($m))->all();
            $data['baris'] = $baris;
            $data['total'] = collect($bulan)->keys()->map(fn ($i) => $baris->sum(fn ($b) => $b['bulan'][$i]))->all();
        }

        return view('pages.analisis-temuan', $data);
    }
}
