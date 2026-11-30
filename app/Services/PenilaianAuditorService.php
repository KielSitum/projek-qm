<?php

namespace App\Services;

use App\Models\Auditor;
use App\Models\PenilaianAuditor;
use App\Models\Rekomendasi;
use App\Support\Fmt;

/**
 * Skor kompetensi auditor = Σ bobot × skor parameter
 * (pelaksanaan audit, pelaporan tepat waktu, tindak lanjut terverifikasi, pengaduan auditee).
 */
class PenilaianAuditorService
{
    public function __construct(private SlaService $sla) {}

    /**
     * @param  Auditor|null  $auditor  null = portofolio seluruh auditor
     * @return array{nama:string,skor:float,parameter:array<int,array{nama:string,bobot:int,skor:float,dasar:string}>}
     */
    public function hitung(?Auditor $auditor): array
    {
        $bobot = config('audit.bobot');
        $id = $auditor?->id;

        $qa = PenilaianAuditor::query()
            ->whereDate('periode_mulai', $this->sla->periodeMulai())
            ->whereDate('periode_selesai', $this->sla->periodeSelesai())
            ->when($id, fn ($q) => $q->where('auditor_id', $id))
            ->get();
        $poin = $qa->sum('poin_qa');
        $maks = $qa->sum('poin_qa_maks');
        $terbukti = $qa->sum('pengaduan_terbukti');
        $pengaduan = $qa->sum('pengaduan_total');

        $kpi = $this->sla->kpi($id);

        $rekom = Rekomendasi::query()
            ->whereDate('tenggat', '<=', $this->sla->periodeSelesai())
            ->when($id, fn ($q) => $q->whereHas('laporanAudit', fn ($l) => $l->where('auditor_id', $id)))
            ->get();
        $selesai = $rekom->where('status', Rekomendasi::SELESAI)->count();

        $skor = [
            'pelaksanaan' => $maks ? 100 * $poin / $maks : 0,
            'pelaporan' => $kpi['pct'],
            'tindak_lanjut' => $rekom->count() ? 100 * $selesai / $rekom->count() : 0,
            'pengaduan' => $pengaduan ? 100 * (1 - $terbukti / $pengaduan) : 100,
        ];
        $dasar = [
            'pelaksanaan' => "{$poin}/{$maks} poin QA",
            'pelaporan' => $kpi['dasar'],
            'tindak_lanjut' => "{$selesai}/{$rekom->count()} rekomendasi",
            'pengaduan' => "{$terbukti}/{$pengaduan} penugasan berpengaduan terbukti",
        ];
        $nama = [
            'pelaksanaan' => 'Pelaksanaan audit',
            'pelaporan' => 'Pelaporan tepat waktu',
            'tindak_lanjut' => 'Tindak lanjut terverifikasi',
            'pengaduan' => 'Pengaduan auditee',
        ];

        $parameter = [];
        $total = 0.0;
        foreach ($nama as $k => $label) {
            $total += $bobot[$k] / 100 * $skor[$k];
            $parameter[] = [
                'nama' => $label,
                'bobot' => $bobot[$k],
                'skor' => round($skor[$k], 2),
                'dasar' => $dasar[$k],
            ];
        }

        return [
            'nama' => $auditor?->nama ?? 'Portofolio wilayah ('.Auditor::count().' auditor)',
            'skor' => $total,
            'parameter' => $parameter,
        ];
    }

    public function rerata(): float
    {
        $auditors = Auditor::all();

        return $auditors->isEmpty() ? 0 : $auditors->avg(fn ($a) => $this->hitung($a)['skor']);
    }

    public function teks(float $skor): string
    {
        return Fmt::angka($skor);
    }
}
