<?php

namespace App\Http\Controllers;

use App\Models\LaporanAudit;
use App\Models\Rekomendasi;
use App\Models\Temuan;
use App\Services\PenilaianAuditorService;
use App\Services\SlaService;
use App\Support\Fmt;

class DashboardController extends Controller
{
    public function index(SlaService $sla, PenilaianAuditorService $penilaian)
    {
        $tampilan = $this->tampilan();
        $posisi = $sla->periodeSelesai();

        $pkat = LaporanAudit::where('tahun_pkat', config('audit.tahun_pkat'))->get();
        $pkatTotal = $pkat->count();
        $pkatTerbit = $pkat->where('status', LaporanAudit::TERBIT)->count();

        $kpi = $sla->kpi();

        $rekomJatuhTempo = Rekomendasi::whereDate('tenggat', '<=', $posisi)->get();
        $tlTotal = $rekomJatuhTempo->count();
        $tlSelesai = $rekomJatuhTempo->where('status', Rekomendasi::SELESAI)->count();

        $tertunda = Rekomendasi::with(['unitKerja', 'temuan'])->tinggiTertunda($posisi)->orderBy('kode')->get();

        // Jumlah LHA terbit per bulan dalam periode.
        $perBulan = [];
        for ($m = $sla->periodeMulai()->copy()->startOfMonth(); $m->lte($posisi); $m->addMonth()) {
            $perBulan[] = [
                'bulan' => Fmt::bulan($m),
                'jumlah' => $pkat->filter(fn ($l) => $l->tanggal_terbit
                    && $l->tanggal_terbit->isSameMonth($m)
                    && $l->tanggal_terbit->year === $m->year)->count(),
            ];
        }

        $aksi = config("audit.tampilan.{$tampilan}.aksi");
        $first = $tertunda->first();
        $aksi = $first
            ? str_replace([':kode', ':unit'], [$first->kode, $first->unitKerja->nama], $aksi)
            : 'Tidak ada rekomendasi risiko tinggi yang melewati tenggat.';

        $agenda = $tertunda->map(fn ($r) => [
            'isu' => $r->temuan?->tema ?? $r->kode,
            'posisi' => "Rekomendasi {$r->kode} risiko tinggi lewat tenggat",
            'tautan' => route('tindak-lanjut.index', ['status' => 'tertunda']),
            'label' => 'Lihat GAP',
        ])->all();

        $berulang = Temuan::whereNotNull('temuan_awal_id')->get();
        foreach ($berulang as $t) {
            $agenda[] = [
                'isu' => $t->tema ?? $t->kode,
                'posisi' => "Pengulangan terverifikasi ({$t->kode})",
                'tautan' => route('analisis-temuan.index', ['mode' => 'berulang']),
                'label' => 'Lihat bukti',
            ];
        }

        $agenda[] = [
            'isu' => 'Kualitas auditor',
            'posisi' => $tampilan === 'pemimpin'
                ? \App\Models\Auditor::count().' auditor telah direviu'
                : 'Rata-rata skor '.Fmt::angka($penilaian->rerata()),
            'tautan' => route('kompetensi-auditor.index'),
            'label' => 'Lihat QA',
        ];

        return view('pages.dashboard', [
            'pkatTotal' => $pkatTotal,
            'pkatTerbit' => $pkatTerbit,
            'pkatPct' => $pkatTotal ? round(100 * $pkatTerbit / $pkatTotal) : 0,
            'kpi' => $kpi,
            'tlTotal' => $tlTotal,
            'tlSelesai' => $tlSelesai,
            'tlPct' => $tlTotal ? round(100 * $tlSelesai / $tlTotal) : 0,
            'tertunda' => $tertunda,
            'perBulan' => $perBulan,
            'maksBulan' => max(1, collect($perBulan)->max('jumlah')),
            'judulPosisi' => config("audit.tampilan.{$tampilan}.posisi"),
            'aksi' => $aksi,
            'agenda' => $agenda,
        ]);
    }
}
