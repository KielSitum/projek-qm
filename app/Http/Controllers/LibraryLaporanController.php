<?php

namespace App\Http\Controllers;

use App\Models\CatatanEksternal;
use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class LibraryLaporanController extends Controller
{
    /** Kode kategori yang tampil di menu Laporan Wajib, bukan di Library Laporan. */
    public const KODE_LAPORAN_WAJIB = ['C', 'D', 'D2'];

    /** Kategori yang isinya catatan hasil impor Excel (temuan, rekomendasi, komitmen tindak lanjut, status). */
    public const KODE_CATATAN = ['D', 'D2'];

    public function index(Request $request)
    {
        return $this->tampil($request, false);
    }

    public function laporanWajib(Request $request)
    {
        return $this->tampil($request, true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_dokumen_id' => ['required', 'exists:kategori_dokumens,id'],
            'jenis_dokumen_id' => ['nullable', 'exists:jenis_dokumens,id'],
            'nomor' => ['required', 'string', 'max:60'],
            'perihal' => ['required', 'string', 'max:200'],
            'pic' => ['required', 'string', 'max:100'],
            'berkas' => ['required', 'file', 'max:51200', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png'],
        ], [
            'required' => 'Wajib diisi.',
            'berkas.max' => 'Ukuran berkas maksimal 50 MB.',
            'berkas.mimes' => 'Format berkas tidak didukung.',
        ]);

        $kategori = KategoriDokumen::findOrFail($data['kategori_dokumen_id']);
        $jenisId = $data['jenis_dokumen_id'] ?? null;
        if ($jenisId && ! $kategori->jenisDokumens()->whereKey($jenisId)->exists()) {
            $jenisId = null;
        }

        Dokumen::create([
            'kategori_dokumen_id' => $kategori->id,
            'jenis_dokumen_id' => $jenisId,
            'nomor' => $data['nomor'],
            'judul' => $data['perihal'],
            'pic' => $data['pic'],
            'tanggal_terbit' => now()->toDateString(),
            'berkas_path' => $request->file('berkas')->store('dokumen', 'public'),
        ]);

        $wajib = in_array($kategori->kode, self::KODE_LAPORAN_WAJIB, true);

        return redirect()
            ->route($wajib ? 'laporan-wajib.index' : 'library-laporan.index', ['kategori' => $kategori->id])
            ->with('status', 'Dokumen berhasil ditambahkan.');
    }

    private function tampil(Request $request, bool $wajib)
    {
        $kategoris = KategoriDokumen::with('jenisDokumens')
            ->{$wajib ? 'whereIn' : 'whereNotIn'}('kode', self::KODE_LAPORAN_WAJIB)
            ->orderBy('urutan')
            ->get();
        $aktif = $kategoris->firstWhere('id', (int) $request->query('kategori')) ?? $kategoris->first();

        $jenisId = (int) $request->query('jenis');
        if (! $aktif?->jenisDokumens->contains('id', $jenisId)) {
            $jenisId = 0;
        }
        $q = (string) $request->query('q', '');

        $isCatatan = $wajib && in_array($aktif?->kode, self::KODE_CATATAN, true);
        $tahun = $wajib ? (int) $request->query('tahun') : 0;
        $tahuns = collect();
        if ($wajib && $aktif) {
            $tahuns = Dokumen::where('kategori_dokumen_id', $aktif->id)->whereNotNull('tanggal_terbit')
                ->get(['tanggal_terbit'])->toBase()->map(fn ($d) => $d->tanggal_terbit->year);
            if ($isCatatan) {
                $tahuns = $tahuns->merge(CatatanEksternal::where('kategori_dokumen_id', $aktif->id)->distinct()->pluck('tahun'));
            }
            $tahuns = $tahuns->unique()->sortDesc()->values();
            if ($isCatatan) {
                // Tanpa "Semua tahun": bawaannya tahun terbaru yang ada datanya.
                $tahuns = $tahuns->whenEmpty(fn ($t) => $t->push((int) now()->year));
                if (! $tahuns->contains($tahun)) {
                    $tahun = $tahuns->first();
                }
            } else {
                $tahuns = $tahuns->push((int) now()->year)->unique()->sortDesc()->values();
            }
        }

        $dokumens = $aktif
            ? Dokumen::with(['unitKerja', 'jenis', 'laporanAudit.temuans', 'laporanAudit.rekomendasis'])
                ->where('kategori_dokumen_id', $aktif->id)
                ->when($jenisId, fn ($query) => $query->where('jenis_dokumen_id', $jenisId))
                ->when($tahun, fn ($query) => $query->whereYear('tanggal_terbit', $tahun))
                ->cari($q)
                ->orderBy('nomor')
                ->get()
            : collect();

        $catatans = $isCatatan
            ? CatatanEksternal::where('kategori_dokumen_id', $aktif->id)->where('tahun', $tahun)->orderBy('id')->get()
            : collect();

        $rute = $wajib ? 'laporan-wajib.index' : 'library-laporan.index';
        $hero = $wajib
            ? ['label' => 'Laporan Wajib', 'judul' => 'Laporan Wajib', 'deskripsi' => 'Laporan wajib Divisi Audit Internal dan catatan penilaian pihak eksternal.', 'ikon' => '📑']
            : ['label' => 'Library', 'judul' => 'Library Laporan', 'deskripsi' => 'Kumpulan dokumen dan laporan audit berdasarkan kategori dan jenis dokumen.', 'ikon' => '📚'];

        return view('pages.library-laporan', compact('kategoris', 'aktif', 'jenisId', 'q', 'dokumens', 'rute', 'hero', 'wajib', 'tahun', 'tahuns', 'isCatatan', 'catatans'));
    }

    /** Impor Excel catatan penilaian pihak eksternal: kolom Temuan, Rekomendasi, Komitmen Tindak Lanjut, Status ; tahun dipilih di form. */
    public function importCatatan(Request $request)
    {
        $request->validate([
            'kategori_dokumen_id' => ['required', 'exists:kategori_dokumens,id'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'berkas_excel' => ['required', 'file', 'max:10240', 'mimes:xlsx,xls,csv,txt,tsv'],
        ], [
            'required' => 'Wajib diisi.',
            'berkas_excel.mimes' => 'Gunakan berkas .xlsx, .xls, atau .csv.',
            'berkas_excel.max' => 'Ukuran berkas maksimal 10 MB.',
        ]);

        $kategori = KategoriDokumen::findOrFail($request->input('kategori_dokumen_id'));
        abort_unless(in_array($kategori->kode, self::KODE_CATATAN, true), 422);

        try {
            $path = $request->file('berkas_excel')->getRealPath();
            $ext = Str::lower($request->file('berkas_excel')->getClientOriginalExtension());
            if (in_array($ext, ['csv', 'txt', 'tsv'], true)) {
                // Pemisah kolom CSV bisa koma, titik koma, atau tab; deteksi dari baris pertama.
                $baris1 = (string) strtok(preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($path)), "\r\n");
                $pemisah = collect(["\t", ';', ','])->sortByDesc(fn ($d) => substr_count($baris1, $d))->first();
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
                $reader->setDelimiter($pemisah);
                $sheet = $reader->load($path)->getActiveSheet();
            } else {
                $sheet = IOFactory::load($path)->getActiveSheet();
            }
            $rows = $sheet->toArray(null, true, true, false);
        } catch (\Throwable) {
            return back()->withErrors(['berkas_excel' => 'Berkas tidak dapat dibaca.']);
        }

        // Cari baris judul (bisa tidak di baris pertama dan kolom pertama), lalu petakan kolom dari judulnya.
        $peta = ['temuan' => null, 'rekomendasi' => null, 'komitmen' => null, 'status' => null];
        $barisHeader = null;
        foreach (array_slice($rows, 0, 30, true) as $n => $r) {
            $cocok = [];
            foreach ($r as $i => $c) {
                $h = Str::lower(trim((string) $c));
                foreach (array_keys($peta) as $kunci) {
                    if ($h !== '' && str_contains($h, $kunci)) {
                        $cocok[$kunci] = $i;
                    }
                }
            }
            if (isset($cocok['temuan']) || count($cocok) >= 2) {
                $peta = $cocok + $peta;
                $barisHeader = $n;
                break;
            }
        }
        if ($barisHeader === null) {
            // Tanpa judul: pakai tiga kolom pertama yang berisi data, kolom keempat dianggap status.
            $awal = collect($rows)->map(fn ($r) => collect($r)->search(fn ($c) => trim((string) $c) !== ''))->filter(fn ($i) => $i !== false)->min() ?? 0;
            $peta = ['temuan' => $awal, 'rekomendasi' => $awal + 1, 'komitmen' => $awal + 2, 'status' => $awal + 3];
        }
        $data = array_slice($rows, $barisHeader === null ? 0 : $barisHeader + 1);

        $sel = fn (array $r, ?int $i) => $i === null ? '' : trim((string) ($r[$i] ?? ''));
        $tahunDipilih = (int) $request->input('tahun');
        $baris = [];
        foreach ($data as $r) {
            $temuan = $sel($r, $peta['temuan']);
            $rekom = $sel($r, $peta['rekomendasi']);
            $komit = $sel($r, $peta['komitmen']);
            if ($temuan === '' && $rekom === '' && $komit === '') {
                continue;
            }
            $baris[] = [
                'kategori_dokumen_id' => $kategori->id,
                'tahun' => $tahunDipilih,
                'temuan' => $temuan,
                'rekomendasi' => $rekom ?: null,
                'komitmen_tindak_lanjut' => $komit ?: null,
                'status' => str_contains(Str::lower($sel($r, $peta['status'])), 'selesai') ? 'Selesai' : 'Dalam proses',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (! $baris) {
            return back()->withErrors(['berkas_excel' => 'Tidak ada data yang terbaca. Pastikan kolom Temuan, Rekomendasi, dan Komitmen Tindak Lanjut terisi.']);
        }

        CatatanEksternal::insert($baris);

        return redirect()
            ->route('laporan-wajib.index', ['kategori' => $kategori->id, 'tahun' => collect($baris)->max('tahun')])
            ->with('status', count($baris).' baris catatan berhasil diimpor.');
    }

    public function unduh(Dokumen $dokumen)
    {
        $disk = Storage::disk('public');
        abort_unless($dokumen->berkas_path && $disk->exists($dokumen->berkas_path), 404, 'Berkas tidak ditemukan.');

        $ext = pathinfo($dokumen->berkas_path, PATHINFO_EXTENSION);
        $nama = Str::slug($dokumen->nomor ?: $dokumen->judul ?: 'dokumen') . ($ext ? ".$ext" : '');

        return $disk->download($dokumen->berkas_path, $nama);
    }
}
