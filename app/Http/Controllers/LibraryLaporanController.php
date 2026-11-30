<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\KategoriDokumen;
use Illuminate\Http\Request;

class LibraryLaporanController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = KategoriDokumen::with('jenisDokumens')->orderBy('urutan')->get();
        $aktif = $kategoris->firstWhere('id', (int) $request->query('kategori')) ?? $kategoris->first();

        $jenisId = (int) $request->query('jenis');
        if (! $aktif?->jenisDokumens->contains('id', $jenisId)) {
            $jenisId = 0;
        }
        $q = (string) $request->query('q', '');

        $dokumens = $aktif
            ? Dokumen::with(['unitKerja', 'jenis', 'laporanAudit.temuans', 'laporanAudit.rekomendasis'])
                ->where('kategori_dokumen_id', $aktif->id)
                ->when($jenisId, fn ($query) => $query->where('jenis_dokumen_id', $jenisId))
                ->cari($q)
                ->orderBy('nomor')
                ->get()
            : collect();

        return view('pages.library-laporan', compact('kategoris', 'aktif', 'jenisId', 'q', 'dokumens'));
    }
}
