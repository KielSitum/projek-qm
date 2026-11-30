<?php

namespace App\Services;

use App\Models\HariLibur;
use App\Models\LaporanAudit;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Perhitungan SLA pelaporan: maksimal 21 hari kerja sejak pra-exit meeting (hari ke-0)
 * sampai LHA disampaikan kepada Dewan Komisaris. Sabtu, Minggu, dan hari libur dikecualikan.
 */
class SlaService
{
    /** @var array<string,true>|null */
    private ?array $libur = null;

    public function periodeMulai(): Carbon
    {
        return Carbon::parse(config('audit.periode_mulai'))->startOfDay();
    }

    public function periodeSelesai(): Carbon
    {
        return Carbon::parse(config('audit.periode_selesai'))->startOfDay();
    }

    public function hariKerja(CarbonInterface $tanggal): bool
    {
        $this->libur ??= HariLibur::all()
            ->mapWithKeys(fn ($h) => [$h->tanggal->toDateString() => true])
            ->all();

        return ! $tanggal->isWeekend() && ! isset($this->libur[$tanggal->toDateString()]);
    }

    /** Jumlah hari kerja yang telah berlalu setelah $mulai sampai $akhir (inklusif). */
    public function hariKerjaBerlalu(CarbonInterface $mulai, CarbonInterface $akhir): int
    {
        $n = 0;
        for ($t = $mulai->copy()->startOfDay()->addDay(); $t->lte($akhir); $t->addDay()) {
            if ($this->hariKerja($t)) {
                $n++;
            }
        }

        return $n;
    }

    /** Tanggal batas SLA: hari kerja ke-21 setelah pra-exit meeting. */
    public function batas(CarbonInterface $praExit): Carbon
    {
        $t = Carbon::instance($praExit)->startOfDay();
        $n = 0;
        while ($n < config('audit.sla_hari_kerja')) {
            $t->addDay();
            if ($this->hariKerja($t)) {
                $n++;
            }
        }

        return $t;
    }

    public function tepatWaktu(LaporanAudit $laporan): bool
    {
        $akhir = $laporan->tanggal_dewan_komisaris;

        return $akhir
            && $akhir->lte($this->periodeSelesai())
            && $akhir->lte($this->batas($laporan->tanggal_pra_exit));
    }

    /** LHA yang batas SLA-nya jatuh pada periode berjalan. */
    public function jatuhTempo(?int $auditorId = null): Collection
    {
        return LaporanAudit::query()
            ->whereNotNull('tanggal_pra_exit')
            ->when($auditorId, fn ($q) => $q->where('auditor_id', $auditorId))
            ->get()
            ->filter(function (LaporanAudit $l) {
                $b = $this->batas($l->tanggal_pra_exit);

                return $b->gte($this->periodeMulai()) && $b->lte($this->periodeSelesai());
            });
    }

    /** @return array{on:int,total:int,pct:float,dasar:string} */
    public function kpi(?int $auditorId = null): array
    {
        $due = $this->jatuhTempo($auditorId);
        $on = $due->filter(fn ($l) => $this->tepatWaktu($l))->count();
        $total = $due->count();

        return [
            'on' => $on,
            'total' => $total,
            'pct' => $total ? 100 * $on / $total : 0.0,
            'dasar' => "{$on}/{$total} LHA ke Dewan Komisaris dalam ".config('audit.sla_hari_kerja').' HK',
        ];
    }
}
