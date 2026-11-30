<?php

namespace App\Services;

use App\Models\Auditor;
use App\Models\PenilaianAuditor;
use App\Services\EAudit\SumberDataEAudit;

/**
 * Skor kompetensi auditor = Σ bobot × skor parameter.
 * Tiga parameter otomatis datang dari SumberDataEAudit; "Pengaduan auditee" dan
 * "Pengembangan auditor" diinput manual oleh Pemimpin Divisi (tabel penilaian_auditors).
 */
class PenilaianAuditorService
{
    public function __construct(private SumberDataEAudit $sumber, private SlaService $sla) {}

    /** Baris penilaian manual satu auditor pada periode berjalan (null bila belum ada). */
    public function baris(Auditor $auditor): ?PenilaianAuditor
    {
        return PenilaianAuditor::where('auditor_id', $auditor->id)
            ->whereDate('periode_mulai', $this->sla->periodeMulai())
            ->whereDate('periode_selesai', $this->sla->periodeSelesai())
            ->first();
    }

    /**
     * @param  Auditor|null  $auditor  null = portofolio seluruh auditor
     */
    public function hitung(?Auditor $auditor): array
    {
        $bobot = config('audit.bobot');
        $otomatis = $this->sumber->parameter($auditor);

        if ($auditor) {
            $baris = $this->baris($auditor);
            $pengaduan = $baris?->skor_pengaduan;
            $pengembangan = collect([['nama' => $auditor->nama, 'teks' => $baris?->pengembangan]]);
        } else {
            $semua = Auditor::orderBy('id')->get()->map(fn ($a) => [$a, $this->baris($a)]);
            $diisi = $semua->map(fn ($p) => $p[1]?->skor_pengaduan)->filter(fn ($v) => $v !== null);
            $pengaduan = $diisi->isEmpty() ? null : $diisi->avg();
            $pengembangan = $semua->map(fn ($p) => ['nama' => $p[0]->nama, 'teks' => $p[1]?->pengembangan]);
        }

        $skor = [
            'pelaksanaan' => $otomatis['pelaksanaan']['skor'],
            'pelaporan' => $otomatis['pelaporan']['skor'],
            'tindak_lanjut' => $otomatis['tindak_lanjut']['skor'],
            'pengaduan' => (float) ($pengaduan ?? 0),
        ];
        $dasar = [
            'pelaksanaan' => $otomatis['pelaksanaan']['dasar'],
            'pelaporan' => $otomatis['pelaporan']['dasar'],
            'tindak_lanjut' => $otomatis['tindak_lanjut']['dasar'],
            'pengaduan' => $pengaduan === null ? 'Belum diinput' : 'Input manual Pemimpin Divisi',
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
            'skor_pengaduan' => $pengaduan,
            'pengembangan' => $pengembangan,
        ];
    }

    public function rerata(): float
    {
        $auditors = Auditor::all();

        return $auditors->isEmpty() ? 0 : $auditors->avg(fn ($a) => $this->hitung($a)['skor']);
    }
}
