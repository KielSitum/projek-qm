<?php

namespace App\Http\Controllers;

use App\Models\ExitMeeting;
use App\Models\JadwalPkat;
use App\Models\LaporanAudit;
use App\Models\RatingAudit;
use App\Models\RatingPkat;
use App\Models\TahunRating;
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
        $tahunPkat = $this->tahunPkat($request->query('th'));
        $laporans = LaporanAudit::with('unitKerja.induk')
            ->where('tahun_pkat', $tahunPkat)
            ->get()
            ->filter(fn ($l) => $l->unitKerja->rhp_penentu !== 1)
            ->values();

        $units = UnitKerja::with('induk')->orderBy('nama')->get();
        $anak = ['Kantor Cabang Pembantu', 'UPT', 'Payment Point', 'Kantor Kas'];

        $jadwal = JadwalPkat::where('tahun', $tahunPkat)->get()->keyBy('jenis');

        $realisasi = collect(config('audit.jenis_unit'))->map(function ($jenis) use ($laporans, $units, $anak, $jadwal) {
            $set = $laporans->filter(fn ($l) => $l->unitKerja->jenis === $jenis);
            $terbit = $set->where('status', LaporanAudit::TERBIT)->count();
            $daftar = $units->where('jenis', $jenis);

            // KCP dan exit meeting: target = jumlah kantor yang terdaftar.
            // Kantor cabang: yang RHP-nya lebih dari 1 menambah target, ditambah laporan unit yang RHP-nya belum diisi.
            $target = in_array($jenis, $anak, true)
                ? $daftar->count()
                : $set->filter(fn ($l) => $l->unitKerja->rhp_penentu === null)->count()
                    + $daftar->filter(fn ($u) => $u->rhp_penentu > 1)->count();

            // Tanggal pelaksanaan diambil dari tanggal audit laporan jenis ini (rentang bila lebih dari satu).
            $tglAudit = $set->pluck('tanggal_audit')->filter()->sort()->values();

            return [
                'jenis' => $jenis,
                'rencana' => $jadwal[$jenis]->tanggal_rencana ?? null,
                'due' => $jadwal[$jenis]->due_date ?? null,
                'mulai' => $tglAudit->first(),
                'selesai' => $tglAudit->last(),
                'target' => $target,
                'terbit' => $terbit,
                'proses' => max($target - $terbit, 0),
                'kantor' => $daftar->whereIn('jenis', array_merge(['Kantor Cabang'], $anak))->sortBy('kode_kantor')->values(),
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
            'tahunPkat' => $tahunPkat,
            'opsiTahunPkat' => LaporanAudit::distinct()->pluck('tahun_pkat')->map(fn ($t) => (int) $t)
                ->push((int) config('audit.tahun_pkat'), $tahunPkat)->unique()->sortDesc()->values()->all(),
            'realisasi' => $realisasi,
            'total' => $total,
            'sladata' => $sladata,
            'daftarCabang' => $units->where('jenis', 'Kantor Cabang')->pluck('nama')->sort()->values(),
            'daftarKcp' => $units->where('jenis', 'Kantor Cabang Pembantu')->pluck('nama')->sort()->values(),
            'daftarKas' => $units->where('jenis', 'Kantor Kas')->pluck('nama')->sort()->values(),
            'exitMeetings' => ExitMeeting::orderByRaw('tanggal_pelaksanaan is null')->orderByDesc('tanggal_pelaksanaan')->orderBy('id')->get(),
            'daftarUnit' => $units->pluck('nama')->sort()->values(),
            'daftarUpt' => $units->where('jenis', 'UPT')->pluck('nama')->sort()->values(),
            'daftarPp' => $units->where('jenis', 'Payment Point')->pluck('nama')->sort()->values(),
            'cari' => $cari = trim((string) $request->query('cari')),
            'tahunRating' => $tahunRating = $this->tahunRating($request->query('tahun'), $request->boolean('tambah')),
            'opsiTahun' => $this->opsiTahun($tahunRating),
            // Tahun hasil "Tambah tahun" yang masih kosong boleh dihapus (untuk membetulkan salah input).
            'tahunBisaDihapus' => TahunRating::pluck('tahun')->map(fn ($t) => (int) $t)
                ->diff(RatingPkat::distinct()->pluck('tahun')->map(fn ($t) => (int) $t))
                ->reject(fn ($t) => $t === (int) config('audit.tahun_pkat'))->values()->all(),
            'ratings' => $this->daftarRating($tahunRating)
                ->when($cari !== '', fn ($c) => $c->filter(fn ($u) => mb_stripos($u->nama, $cari) !== false)->values())
                ->pipe(fn ($semua) => (new LengthAwarePaginator(
                    $semua->forPage($hal = LengthAwarePaginator::resolveCurrentPage('rating_page'), 10)->values(),
                    $semua->count(), 10, $hal, ['path' => url()->current(), 'pageName' => 'rating_page'],
                ))->appends(array_filter(['cari' => $cari, 'tahun' => $tahunRating]))->fragment('rating-unit')),
            'opsiRating' => config('audit.rating_unit'),
        ]);
    }

    /** Tahun realisasi dari filter; di luar rentang 2000–2100 dipakai tahun PKAT berjalan. */
    private function tahunPkat(mixed $tahun): int
    {
        $tahun = (int) $tahun;

        return $tahun >= 2000 && $tahun <= 2100 ? $tahun : (int) config('audit.tahun_pkat');
    }

    public function updateJadwal(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'jenis' => ['required', Rule::in(config('audit.jenis_unit'))],
            'tanggal_rencana' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:tanggal_rencana'],
        ], ['date' => 'Tanggal tidak valid.', 'after_or_equal' => 'Due date tidak boleh sebelum tanggal rencana.']);
        JadwalPkat::updateOrCreate(
            ['tahun' => $data['tahun'], 'jenis' => $data['jenis']],
            ['tanggal_rencana' => $data['tanggal_rencana'] ?? null, 'due_date' => $data['due_date'] ?? null],
        );

        return redirect()->route('pkat.index', ['th' => $data['tahun']])
            ->with('status', 'Jadwal '.$data['jenis'].' tahun '.$data['tahun'].' berhasil disimpan.');
    }

    /** Semua kantor cabang, KCP, UPT, dan kantor kas (sudah dinilai atau belum). */
    private function daftarRating(int $tahun)
    {
        $ratingTahun = RatingPkat::where('tahun', $tahun)->pluck('rating', 'unit_kerja_id');
        $ratingAudit = RatingAudit::where('tahun', $tahun)->pluck('rating', 'unit_kerja_id');
        $urutan = ['Kantor Cabang' => 1, 'Kantor Cabang Pembantu' => 2, 'UPT' => 3, 'Kantor Kas' => 4];

        return UnitKerja::whereIn('jenis', array_keys($urutan))->get()
            ->map(fn ($u) => (object) [
                'id' => $u->id,
                'jenis' => $u->jenis,
                'singkatan' => $u->singkatan,
                'nama' => $u->nama,
                'kode' => $u->kode_kantor,
                'rating_pkat' => $ratingTahun[$u->id] ?? null,
                'rating_audit' => $ratingAudit[$u->id] ?? null,
            ])->sortBy([[fn ($u) => $urutan[$u->jenis], 'asc'], ['nama', 'asc']])->values();
    }

    /** Tahun dari filter; di luar rentang 2000–2100 dipakai tahun PKAT berjalan. */
    private function tahunRating(mixed $tahun, bool $tambah = false): int
    {
        $tahun = (int) $tahun;
        if ($tahun < 2000 || $tahun > 2100) {
            return (int) config('audit.tahun_pkat');
        }
        // Tahun yang ditambah Pemimpin Divisi disimpan agar tetap ada di pilihan.
        if ($tambah && auth()->user()?->isPindiv()) {
            TahunRating::firstOrCreate(['tahun' => $tahun]);
        }

        return $tahun;
    }

    /** Tahun yang sudah punya rating, ditambah tahun yang pernah ditambahkan, tahun PKAT berjalan, dan tahun yang sedang dipilih; terbaru di atas. */
    private function opsiTahun(int $dipilih): array
    {
        return RatingPkat::distinct()->pluck('tahun')->merge(TahunRating::pluck('tahun'))->map(fn ($t) => (int) $t)
            ->push((int) config('audit.tahun_pkat'), $dipilih)->unique()->sortDesc()->values()->all();
    }

    public function updateRating(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'unit_kantor' => ['required', 'string', 'max:100'],
            'rating_pkat' => ['required', Rule::in(config('audit.rating_unit'))],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
        ], ['required' => 'Wajib diisi.', 'in' => 'Rating tidak valid.', 'between' => 'Tahun tidak valid.', 'integer' => 'Tahun tidak valid.']);

        $nama = trim($data['unit_kantor']);
        $unit = UnitKerja::firstOrCreate(['nama' => $nama], ['jenis' => $this->jenisUnit($nama)]);
        RatingPkat::updateOrCreate(
            ['unit_kerja_id' => $unit->id, 'tahun' => $data['tahun']],
            ['rating' => $data['rating_pkat']],
        );

        return redirect()->route('pkat.index', ['tahun' => $data['tahun']])->withFragment('rating-unit')
            ->with('status', 'Rating '.$nama.' tahun '.$data['tahun'].' berhasil disimpan.');
    }

    public function destroyTahun(Request $request, int $tahun): RedirectResponse
    {
        // Setelah hapus, kembali ke tahun yang sedang dibuka (kecuali tahun itu yang dihapus).
        $dari = (int) $request->input('dari');
        $kembali = $dari !== $tahun && $dari >= 2000 && $dari <= 2100 ? ['tahun' => $dari] : [];
        if (RatingPkat::where('tahun', $tahun)->exists()) {
            return redirect()->route('pkat.index', $kembali)->withFragment('rating-unit')
                ->withErrors(['tahun' => 'Tahun '.$tahun.' sudah berisi rating, hapus dulu rating-nya.']);
        }
        TahunRating::whereKey($tahun)->delete();

        return redirect()->route('pkat.index', $kembali)->withFragment('rating-unit')->with('status', 'Tahun '.$tahun.' berhasil dihapus.');
    }

    public function destroyRating(Request $request, UnitKerja $unitKerja): RedirectResponse
    {
        $tahun = $this->tahunRating($request->input('tahun'));
        $unitKerja->ratingPkats()->where('tahun', $tahun)->delete();

        return redirect()->route('pkat.index', ['tahun' => $tahun])->withFragment('rating-unit')
            ->with('status', 'Rating '.$unitKerja->nama.' tahun '.$tahun.' berhasil dihapus.');
    }

    /** Jenis unit dari data kantor; nama yang belum terdaftar dianggap Unit Kerja Khusus. */
    private function jenisUnit(string $nama): string
    {
        return UnitKerja::where('nama', $nama)->value('jenis') ?? 'Unit Kerja Khusus';
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'unit' => ['required', 'array', 'min:1', 'max:50'],
            'unit.*.jenis' => ['required', Rule::in(['Kantor Cabang', 'Kantor Cabang Pembantu', 'UPT', 'Payment Point', 'Kantor Kas'])],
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
            'unit_kerja' => ['required', 'string', 'max:100', Rule::exists('unit_kerjas', 'nama')->where('jenis', 'Kantor Cabang')],
            'nomor_lha' => ['nullable', 'string', 'max:30', 'unique:laporan_audits,nomor_lha'],
            'tanggal_pra_exit' => ['required', 'date'],
            'tanggal_approval' => ['nullable', 'date'],
            'tanggal_dirut' => ['nullable', 'date'],
            'tanggal_dewan_komisaris' => ['nullable', 'date'],
            'tanggal_direktur' => ['nullable', 'date'],
        ], ['required' => 'Wajib diisi.', 'date' => 'Tanggal tidak valid.', 'unique' => 'Nomor LHA sudah ada.', 'exists' => 'Pilih nama KC dari daftar.']);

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
