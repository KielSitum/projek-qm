<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
use App\Models\UnitKerja;
use App\Services\PenilaianAuditorService;
use Illuminate\Http\Request;

class KompetensiAuditorController extends Controller
{
    public function index(Request $request, PenilaianAuditorService $penilaian)
    {
        $individual = $this->tampilan() === 'pemimpin';
        $q = (string) $request->query('q', '');
        $jabatan = (string) $request->query('jabatan', '');

        if ($individual) {
            // Auditor ribuan: dibagi per halaman agar penilaian hanya dihitung untuk yang tampil.
            $halaman = Auditor::cari($q, $jabatan)
                ->when(! $request->user()->isPindiv(), fn ($query) => $query->where('id', $request->user()->auditor_id))
                ->orderBy('id')->paginate(20)->withQueryString();
            $entries = collect($halaman->items())->map(fn ($a) => ['auditor' => $a] + $penilaian->hitung($a));
        } else {
            $halaman = null;
            $entries = collect([['auditor' => null] + $penilaian->hitung(null)]);
        }

        return view('pages.kompetensi-auditor', [
            'individual' => $individual,
            'entries' => $entries,
            'halaman' => $halaman,
            'rerata' => $penilaian->rerata(),
            'totalAuditor' => $request->user()->isPindiv() ? Auditor::count() : 1,
            'bisaFilter' => $request->user()->isPindiv(),
            'jabatans' => Auditor::distinct()->orderBy('jabatan')->pluck('jabatan'),
            'daftarJabatan' => collect(config('audit.jabatan'))
                ->merge(Auditor::distinct()->pluck('jabatan'))->unique()->sort()->values(),
            'daftarUnit' => UnitKerja::whereNotNull('kode_kantor')->orderBy('nama')->pluck('nama', 'kode_kantor'),
            'q' => $q,
            'jabatan' => $jabatan,
        ]);
    }
}
