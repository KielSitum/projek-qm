<?php

namespace App\Http\Controllers;

use App\Models\CatatanEksternal;
use App\Models\KategoriDokumen;
use App\Models\LaporanAudit;
use App\Models\RatingAudit;
use App\Models\RatingPkat;
use App\Models\TahunRating;
use App\Models\Rekomendasi;
use App\Models\Temuan;
use App\Services\PenilaianAuditorService;
use App\Services\SlaService;
use App\Support\Fmt;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request, SlaService $sla, PenilaianAuditorService $penilaian)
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

        // Audit Rating mengikuti rating audit yang diinput di halaman PKAT & Audit Rating, per tahun.
        $tahunSekarang = (int) config('audit.tahun_pkat');
        // Pilihan tahun sama dengan filter di halaman PKAT & Audit Rating.
        $opsiTahunRating = RatingPkat::distinct()->pluck('tahun')->merge(TahunRating::pluck('tahun'))->map(fn ($t) => (int) $t)
            ->push($tahunSekarang)->unique()->sortDesc()->values();
        $ratingTahun = (int) $request->query('rating_tahun', $tahunSekarang);
        if (! $opsiTahunRating->contains($ratingTahun)) {
            $ratingTahun = $tahunSekarang;
        }
        $hitung = RatingAudit::where('tahun', $ratingTahun)->selectRaw('rating, count(*) as n')->groupBy('rating')->pluck('n', 'rating');
        $ratingHitung = collect(config('audit.rating_unit'))->mapWithKeys(fn ($r) => [$r => (int) ($hitung[$r] ?? 0)]);

        // Temuan penilaian pihak eksternal: dari Laporan Wajib > Catatan Penilaian Pihak Eksternal.
        $kategoriCatatan = KategoriDokumen::whereIn('kode', LibraryLaporanController::KODE_CATATAN)->pluck('id');
        $opsiTahunTemuan = CatatanEksternal::whereIn('kategori_dokumen_id', $kategoriCatatan)->distinct()->pluck('tahun')
            ->map(fn ($t) => (int) $t)->push($tahunSekarang)->unique()->sortDesc()->values();
        $temuanTahun = (int) $request->query('temuan_tahun', $tahunSekarang);
        if (! $opsiTahunTemuan->contains($temuanTahun)) {
            $temuanTahun = $tahunSekarang;
        }
        $temuanHitung = CatatanEksternal::whereIn('kategori_dokumen_id', $kategoriCatatan)
            ->where('tahun', $temuanTahun)
            ->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $temuanSelesai = (int) ($temuanHitung['Selesai'] ?? 0);
        $temuanProses = (int) ($temuanHitung['Dalam proses'] ?? 0);

        return view('pages.dashboard', [
            'temuanTahun' => $temuanTahun,
            'opsiTahunTemuan' => $opsiTahunTemuan,
            'temuanSelesai' => $temuanSelesai,
            'temuanProses' => $temuanProses,
            'ratingTahun' => $ratingTahun,
            'opsiTahunRating' => $opsiTahunRating,
            'ratingHitung' => $ratingHitung,
            'ratingTotal' => $ratingHitung->sum(),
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
