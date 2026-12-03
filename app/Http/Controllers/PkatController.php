<?php

namespace App\Http\Controllers;

use App\Models\ExitMeeting;
use App\Models\LaporanAudit;
use App\Models\UnitKerja;
use App\Services\SlaService;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PkatController extends Controller
{
    public function index(Request $request, SlaService $sla)
    {
        // RHP kantor cabang menentukan: tepat 1 tidak dihitung, lebih dari 1 menambah target PKAT
        // (untuk kantor cabang itu dan kantor cabang pembantunya). Kosong = belum diinput, tetap dihitung.
        $laporans = LaporanAudit::with('unitKerja.induk')
            ->where('tahun_pkat', config('audit.tahun_pkat'))
            ->get()
            ->filter(fn ($l) => $l->unitKerja->rhp_penentu !== 1)
            ->values();

        $units = UnitKerja::with('induk')->orderBy('nama')->get();
        $anak = ['Kantor Cabang Pembantu', 'UPT', 'Payment Point'];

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
                'penilaian' => $l->tanggal_dewan_komisaris
                    ? ($l->tanggal_dewan_komisaris->lte($batas) ? 'Tepat waktu' : 'Tidak tepat waktu')
                    : 'Menunggu',            ];
        });

        return view('pages.pkat', [
            'realisasi' => $realisasi,
            'total' => $total,
            'sladata' => $sladata,
            'daftarCabang' => UnitKerja::where('jenis', 'Kantor Cabang')->pluck('nama')
                ->merge(config('jaringan_kantor.kantor_cabang'))->unique()->sort()->values(),
            'daftarKcp' => collect(config('jaringan_kantor.kantor_cabang_pembantu')),
            'exitMeetings' => ExitMeeting::orderByRaw('tanggal_pelaksanaan is null')->orderByDesc('tanggal_pelaksanaan')->orderBy('id')->get(),
            'daftarUnit' => UnitKerja::pluck('nama')
                ->merge(config('jaringan_kantor.kantor_cabang'))->merge(config('jaringan_kantor.kantor_cabang_pembantu'))
                ->merge(config('jaringan_kantor.upt'))->merge(config('jaringan_kantor.payment_point'))
                ->unique()->sort()->values(),
            'daftarUpt' => collect(config('jaringan_kantor.upt')),
            'daftarPp' => collect(config('jaringan_kantor.payment_point')),
            'cari' => $cari = trim((string) $request->query('cari')),
            'ratings' => $this->daftarRating()
                ->when($cari !== '', fn ($c) => $c->filter(fn ($u) => mb_stripos($u->nama, $cari) !== false)->values())
                ->pipe(fn ($semua) => (new LengthAwarePaginator(
                    $semua->forPage($hal = LengthAwarePaginator::resolveCurrentPage('rating_page'), 10)->values(),
                    $semua->count(), 10, $hal, ['path' => url()->current(), 'pageName' => 'rating_page'],
                ))->appends(array_filter(['cari' => $cari]))->fragment('rating-unit')),
            'opsiRating' => config('audit.rating_unit'),
        ]);
    }

    /** Semua kantor cabang dan KCP (sudah dinilai atau belum), ditambah unit lain yang sudah punya rating. */
    private function daftarRating()
    {
        $db = UnitKerja::all()->keyBy('nama');
        $baris = collect(['Kantor Cabang' => 'kantor_cabang', 'Kantor Cabang Pembantu' => 'kantor_cabang_pembantu'])
            ->flatMap(fn ($kunci, $jenis) => collect(config("jaringan_kantor.$kunci"))->map(fn ($nama) => [$jenis, $nama]));
        foreach ($db as $nama => $u) {
            if (! $baris->contains(fn ($b) => $b[1] === $nama) && ($u->rating_pkat || in_array($u->jenis, ['Kantor Cabang', 'Kantor Cabang Pembantu'], true))) {
                $baris->push([$u->jenis, $nama]);
            }
        }

        return $baris->map(fn ($b) => (object) [
            'id' => $db[$b[1]]->id ?? null,
            'jenis' => $b[0],
            'singkatan' => $b[0] === 'Kantor Cabang' ? 'KC' : ($b[0] === 'Kantor Cabang Pembantu' ? 'KCP' : $b[0]),
            'nama' => $b[1],
            'rating_pkat' => $db[$b[1]]->rating_pkat ?? null,
            'rating_audit' => $db[$b[1]]->rating_audit ?? null,
        ])->sortBy([['jenis', 'asc'], ['nama', 'asc']])->values();
    }

    public function updateRating(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unit_kantor' => ['required', 'string', 'max:100'],
            'rating_pkat' => ['required', Rule::in(config('audit.rating_unit'))],
        ], ['required' => 'Wajib diisi.', 'in' => 'Rating tidak valid.']);

        $nama = trim($data['unit_kantor']);
        $unit = UnitKerja::firstOrCreate(['nama' => $nama], ['jenis' => $this->jenisUnit($nama)]);
        $unit->update(['rating_pkat' => $data['rating_pkat']]);

        return redirect()->route('pkat.index')->with('status', 'Rating '.$nama.' berhasil disimpan.');
    }

    public function destroyRating(UnitKerja $unitKerja): RedirectResponse
    {
        $unitKerja->update(['rating_pkat' => null]);

        return redirect()->route('pkat.index')->with('status', 'Rating '.$unitKerja->nama.' berhasil dihapus.');
    }

    /** Jenis unit dari daftar jaringan kantor; selain itu dianggap Unit Kerja Khusus. */
    private function jenisUnit(string $nama): string
    {
        $jenis = collect([
            'Kantor Cabang' => 'kantor_cabang', 'Kantor Cabang Pembantu' => 'kantor_cabang_pembantu',
            'UPT' => 'upt', 'Payment Point' => 'payment_point',
        ])->search(fn ($kunci) => in_array($nama, config("jaringan_kantor.$kunci"), true));

        return $jenis ?: 'Unit Kerja Khusus';
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'unit' => ['required', 'array', 'min:1', 'max:50'],
            'unit.*.jenis' => ['required', Rule::in(['Kantor Cabang', 'Kantor Cabang Pembantu', 'UPT', 'Payment Point'])],
            'unit.*.rhp' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
        foreach (array_keys((array) $request->input('unit')) as $i) {
            $rules["unit.$i.nama"] = ['required', 'string', 'max:100', 'distinct'];
        }
        $data = $request->validate($rules, [
            'required' => 'Wajib diisi.',
            'integer' => 'RHP harus berupa angka.',
        ], ['unit.*.jenis' => 'Jenis', 'unit.*.nama' => 'Nama', 'unit.*.rhp' => 'RHP']);

        // Pastikan nama tidak bentrok sebelum menyimpan apa pun.
        foreach ($data['unit'] as $i => $u) {
            $nama = trim((string) ($u['nama'] ?? ''));
            // Kantor cabang yang sudah ada dipakai ulang (RHP diperbarui); jenis lain harus unik.
            if ($u['jenis'] !== 'Kantor Cabang' && UnitKerja::where('nama', $nama)->exists()) {
                throw ValidationException::withMessages(["unit.$i.nama" => 'Nama sudah terdaftar.']);
            }
        }

        foreach ($data['unit'] as $u) {
            $nama = trim((string) ($u['nama'] ?? ''));
            if ($u['jenis'] === 'Kantor Cabang') {
                UnitKerja::updateOrCreate(['nama' => $nama], ['jenis' => 'Kantor Cabang', 'jumlah_rhp' => $u['rhp'] ?? null]);

                continue;
            }
            UnitKerja::create(['nama' => $nama, 'jenis' => $u['jenis'], 'jumlah_rhp' => $u['rhp'] ?? null]);
        }

        return redirect()->route('pkat.index')->with('status', count($data['unit']).' kantor berhasil disimpan.');
    }

    public function storeExit(Request $request): RedirectResponse
    {
        $data = $this->validasiExit($request);
        ExitMeeting::create($data);

        return redirect()->route('pkat.index')->with('status', 'Exit meeting '.$data['unit_kantor'].' berhasil disimpan.');
    }

    public function updateExit(Request $request, ExitMeeting $exitMeeting): RedirectResponse
    {
        $data = $this->validasiExit($request);
        $exitMeeting->update($data);

        return redirect()->route('pkat.index')->with('status', 'Exit meeting '.$data['unit_kantor'].' berhasil diperbarui.');
    }

    public function storeSla(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unit_kerja' => ['required', 'string', 'max:100'],
            'nomor_lha' => ['nullable', 'string', 'max:30', 'unique:laporan_audits,nomor_lha'],
            'tanggal_pra_exit' => ['required', 'date'],
            'tanggal_approval' => ['nullable', 'date'],
            'tanggal_dirut' => ['nullable', 'date'],
            'tanggal_dewan_komisaris' => ['nullable', 'date'],
            'tanggal_direktur' => ['nullable', 'date'],
        ], ['required' => 'Wajib diisi.', 'date' => 'Tanggal tidak valid.', 'unique' => 'Nomor LHA sudah ada.']);

        // Unit yang hanya ada di daftar jaringan kantor didaftarkan otomatis dengan jenis dari daftar itu.
        $nama = trim($data['unit_kerja']);
        $unit = UnitKerja::firstOrCreate(['nama' => $nama], ['jenis' => $this->jenisUnit($nama)]);
        LaporanAudit::create([
            'unit_kerja_id' => $unit->id,
            'nomor_lha' => $data['nomor_lha'] ?: null,
            'tahun_pkat' => config('audit.tahun_pkat'),
            'aktivitas' => 'Audit '.$unit->nama,
            'status' => 'Dalam proses',
        ] + array_intersect_key($data, array_flip([
            'tanggal_pra_exit', 'tanggal_approval', 'tanggal_dirut', 'tanggal_dewan_komisaris', 'tanggal_direktur',
        ])));

        return redirect()->route('pkat.index')->with('status', 'Data SLA '.$unit->nama.' berhasil ditambahkan.');
    }

    public function destroySla(LaporanAudit $laporan): RedirectResponse
    {
        $nama = $laporan->unitKerja->nama;
        $laporan->delete();

        return redirect()->route('pkat.index')->with('status', 'Data SLA '.$nama.' berhasil dihapus.');
    }

    /** Tanggal SLA diinput manual; tanggal pelaksanaan audit nanti diambil dari API E-Audit. */
    public function updateSla(Request $request, LaporanAudit $laporan): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_pra_exit' => ['nullable', 'date'],
            'tanggal_approval' => ['nullable', 'date'],
            'tanggal_dirut' => ['nullable', 'date'],
            'tanggal_dewan_komisaris' => ['nullable', 'date'],
            'tanggal_direktur' => ['nullable', 'date'],
        ], ['date' => 'Tanggal tidak valid.']);
        $laporan->update($data);

        return redirect()->route('pkat.index')->with('status', 'Tanggal SLA '.$laporan->unitKerja->nama.' berhasil diperbarui.');
    }

    private function validasiExit(Request $request): array
    {
        return $request->validate([
            'unit_kantor' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in([ExitMeeting::DONE, ExitMeeting::UNDONE])],
            'tanggal_pelaksanaan' => ['required_if:status,'.ExitMeeting::DONE, 'nullable', 'date'],
            'nomor_memo' => ['required_if:status,'.ExitMeeting::DONE, 'nullable', 'string', 'max:100'],
        ], [
            'required' => 'Wajib diisi.',
            'required_if' => 'Wajib diisi.',
            'date' => 'Tanggal tidak valid.',
        ], [
            'unit_kantor' => 'Unit kantor', 'status' => 'Status',
            'tanggal_pelaksanaan' => 'Tanggal pelaksanaan', 'nomor_memo' => 'Nomor memo',
        ]);
    }
}
