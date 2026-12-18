<?php

namespace App\Services;

use App\Models\Auditor;
use App\Models\LaporanAudit;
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
            // Satu query untuk seluruh auditor (ribuan); hanya yang punya penilaian periode ini yang dirinci.
            $baris = PenilaianAuditor::whereDate('periode_mulai', $this->sla->periodeMulai())
                ->whereDate('periode_selesai', $this->sla->periodeSelesai())->get();
            $diisi = $baris->map(fn ($b) => $b->skor_pengaduan)->filter(fn ($v) => $v !== null);
            $pengaduan = $diisi->isEmpty() ? null : $diisi->avg();
            $nama = Auditor::whereIn('id', $baris->pluck('auditor_id'))->pluck('nama', 'id');
            $pengembangan = $baris->filter(fn ($b) => filled($b->pengembangan))
                ->map(fn ($b) => ['nama' => $nama[$b->auditor_id] ?? '-', 'teks' => $b->pengembangan])->values();
            if ($pengembangan->isEmpty()) {
                $pengembangan = collect([['nama' => 'Semua auditor', 'teks' => null]]);
            }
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
        // Rumus ditampilkan di samping skor; datanya nanti diambil dari API E-Audit.
        $rumus = [
            'pelaksanaan' => 'Jumlah audit terlaksana ÷ jumlah audit di PKAT × 100',
            'pelaporan' => 'LHA terbit tepat waktu (sesuai jatuh tempo) ÷ LHA yang sudah selesai × 100',
            'tindak_lanjut' => 'Temuan jatuh tempo yang sudah ditindaklanjuti ÷ temuan jatuh tempo × 100',
            'pengaduan' => 'Input manual Pemimpin Divisi (0–100)',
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
                'rumus' => $rumus[$k],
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
        $total = Auditor::count();
        if ($total === 0) {
            return 0;
        }

        // Auditor tanpa penilaian maupun laporan punya skor yang sama, jadi dihitung sekali (id -1 = tidak ada data).
        $ber = Auditor::whereIn('id', PenilaianAuditor::select('auditor_id'))
            ->orWhereIn('id', LaporanAudit::whereNotNull('auditor_id')->select('auditor_id'))
            ->get();
        $kosong = $this->hitung((new Auditor)->forceFill(['id' => -1]))['skor'];
        $jumlah = $ber->sum(fn ($a) => $this->hitung($a)['skor']) + ($total - $ber->count()) * $kosong;

        return $jumlah / $total;
    }
}
