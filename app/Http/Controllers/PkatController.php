<?php

namespace App\Http\Controllers;

use App\Models\LaporanAudit;
use App\Models\UnitKerja;
use App\Services\SlaService;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PkatController extends Controller
{
    public function index(SlaService $sla)
    {
        // RHP kantor cabang menentukan: tepat 1 tidak dihitung, lebih dari 1 menambah target PKAT
        // (untuk kantor cabang itu dan kantor cabang pembantunya). Kosong = belum diinput, tetap dihitung.
        $laporans = LaporanAudit::with('unitKerja.induk')
            ->where('tahun_pkat', config('audit.tahun_pkat'))
            ->get()
            ->filter(fn ($l) => $l->unitKerja->rhp_penentu !== 1)
            ->values();

        $units = UnitKerja::with('induk')->orderBy('nama')->get();
        $anak = ['Kantor Cabang Pembantu', 'Exit Meeting'];

        $realisasi = collect(config('audit.jenis_unit'))->map(function ($jenis) use ($laporans, $units, $anak) {
            $set = $laporans->filter(fn ($l) => $l->unitKerja->jenis === $jenis);
            $terbit = $set->where('status', LaporanAudit::TERBIT)->count();
            $daftar = $units->where('jenis', $jenis);

            // KCP dan exit meeting: target = jumlah kantor yang terdaftar.
            // Kantor cabang: yang RHP-nya lebih dari 1 menambah target, ditambah laporan unit yang RHP-nya belum diisi.
            $target = in_array($jenis, $anak, true)
                ? $daftar->count()
                : $set->filter(fn ($l) => $l->unitKerja->rhp_penentu === null)->count()
                    + $daftar->filter(fn ($u) => $u->rhp_penentu > 1)->count();

            return [
                'jenis' => $jenis,
                'target' => $target,
                'terbit' => $terbit,
                'proses' => max($target - $terbit, 0),
                'kantor' => $daftar->whereIn('jenis', array_merge(['Kantor Cabang'], $anak))->values(),
            ];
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
            'daftarCabang' => UnitKerja::where('jenis', 'Kantor Cabang')->orderBy('nama')->pluck('nama'),
            'ratings' => UnitKerja::whereNotNull('rating_pkat')->orderBy('jenis')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cabang' => ['required', 'string', 'max:100'],
            'rhp_cabang' => ['required', 'integer', 'min:0', 'max:65535'],
            'pembantu' => ['nullable', 'array', 'max:50'],
            'pembantu.*.jenis' => ['nullable', Rule::in(['Kantor Cabang Pembantu', 'Exit Meeting'])],
            'pembantu.*.nama' => ['nullable', 'string', 'max:100', 'distinct', 'different:cabang', 'unique:unit_kerjas,nama'],
            'pembantu.*.rhp' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ], [], [
            'cabang' => 'Kantor cabang', 'rhp_cabang' => 'RHP kantor cabang',
            'pembantu.*.jenis' => 'Jenis', 'pembantu.*.nama' => 'Nama', 'pembantu.*.rhp' => 'RHP',
        ]);

        // Kantor cabang yang sudah ada dipakai ulang; RHP-nya diperbarui.
        $induk = UnitKerja::updateOrCreate(
            ['nama' => $data['cabang']],
            ['jenis' => 'Kantor Cabang', 'jumlah_rhp' => $data['rhp_cabang']],
        );

        // Di bawah kantor cabang: kantor cabang pembantu atau exit meeting, masing-masing dengan RHP.
        foreach ($data['pembantu'] ?? [] as $anak) {
            $jenis = $anak['jenis'] ?? 'Kantor Cabang Pembantu';
            $nama = trim((string) ($anak['nama'] ?? ''));
            if ($nama === '' && $jenis === 'Exit Meeting') {
                $nama = 'Exit Meeting '.$data['cabang'];
                for ($n = 2; UnitKerja::where('nama', $nama)->exists(); $n++) {
                    $nama = 'Exit Meeting '.$data['cabang'].' '.$n;
                }
            }
            if ($nama === '') {
                continue;
            }
            UnitKerja::create(['nama' => $nama, 'jenis' => $jenis, 'induk_id' => $induk->id, 'jumlah_rhp' => $anak['rhp'] ?? null]);
        }

        return redirect()->route('pkat.index')->with('status', 'Data '.$data['cabang'].' berhasil disimpan.');
    }
}
