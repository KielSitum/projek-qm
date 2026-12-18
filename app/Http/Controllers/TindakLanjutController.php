<?php

namespace App\Http\Controllers;

use App\Models\LaporanAudit;
use App\Models\Rekomendasi;
use App\Models\TahunRating;
use App\Services\SlaService;
use Illuminate\Http\Request;

class TindakLanjutController extends Controller
{
    /** Nilai kolom risiko di database => label tampilan. */
    public const RISIKO = ['Tinggi' => 'High', 'Sedang' => 'Medium', 'Rendah' => 'Low'];

    public function index(Request $request, SlaService $sla)
    {
        $risiko = $request->query('risiko');
        $risiko = array_key_exists($risiko, self::RISIKO) ? $risiko : null;

        $tahunPilihan = TahunRating::pluck('tahun')
            ->merge(LaporanAudit::whereNotNull('tahun_pkat')->distinct()->pluck('tahun_pkat'))
            ->unique()->sortDesc()->values();
        $tahun = (int) $request->query('tahun');
        $tahun = $tahunPilihan->contains($tahun) ? $tahun : null;

        $posisi = $sla->periodeSelesai();
        $semua = Rekomendasi::with(['unitKerja', 'temuan'])
            ->when($tahun, fn ($q) => $q->whereHas('laporanAudit', fn ($l) => $l->where('tahun_pkat', $tahun)))
            ->get()
            ->sortBy(fn ($r) => $r->unitKerja->nama.'|'.$r->kode)->values();

        // Tabel utama: satu baris per temuan beserta komitmen tindak lanjutnya (mengikuti filter risiko dan tahun).
        $baris = $semua->when($risiko, fn ($c) => $c->where('risiko', $risiko))->values();

        // Tabel terpisah: temuan risiko tinggi yang belum terverifikasi dan sudah lewat tenggat (mengikuti filter tahun saja).
        $tertunda = $semua
            ->filter(fn ($r) => $r->risiko === 'Tinggi' && $r->status !== Rekomendasi::SELESAI && $r->tenggat->toDateString() <= $posisi)
            ->sortBy('tenggat')->values();

        return view('pages.tindak-lanjut', [
            'baris' => $baris,
            'tertunda' => $tertunda,
            'posisi' => \Illuminate\Support\Carbon::parse($posisi),
            'risikoLabel' => self::RISIKO,
            'risiko' => $risiko,
            'tahun' => $tahun,
            'tahunPilihan' => $tahunPilihan,
        ]);
    }
}
