<?php

namespace App\Services\EAudit;

use App\Models\Auditor;
use App\Models\PenilaianAuditor;
use App\Models\Rekomendasi;
use App\Services\SlaService;

/** Sumber sementara: menghitung dari tabel lokal sampai integrasi E-Audit tersedia. */
class LokalEAudit implements SumberDataEAudit
{
    public function __construct(private SlaService $sla) {}

    public function label(): string
    {
        return 'Data lokal (menunggu E-Audit)';
    }

    public function parameter(?Auditor $auditor): array
    {
        $id = $auditor?->id;

        $qa = PenilaianAuditor::query()
            ->whereDate('periode_mulai', $this->sla->periodeMulai())
            ->whereDate('periode_selesai', $this->sla->periodeSelesai())
            ->whereNotNull('poin_qa')
            ->when($id, fn ($q) => $q->where('auditor_id', $id))
            ->get();
        $poin = $qa->sum('poin_qa');
        $maks = $qa->sum('poin_qa_maks');

        $kpi = $this->sla->kpi($id);

        $rekom = Rekomendasi::query()
            ->whereDate('tenggat', '<=', $this->sla->periodeSelesai())
            ->when($id, fn ($q) => $q->whereHas('laporanAudit', fn ($l) => $l->where('auditor_id', $id)))
            ->get();
        $selesai = $rekom->where('status', Rekomendasi::SELESAI)->count();

        return [
            'pelaksanaan' => [
                'skor' => $maks ? 100 * $poin / $maks : 0,
                'dasar' => $maks ? "{$poin}/{$maks} poin QA" : 'Belum ada data',
            ],
            'pelaporan' => ['skor' => $kpi['pct'], 'dasar' => $kpi['dasar']],
            'tindak_lanjut' => [
                'skor' => $rekom->count() ? 100 * $selesai / $rekom->count() : 0,
                'dasar' => "{$selesai}/{$rekom->count()} rekomendasi",
            ],
        ];
    }
}
