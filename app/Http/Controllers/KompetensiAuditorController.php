<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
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
            $auditors = Auditor::cari($q, $jabatan)
                ->when(! $request->user()->isPindiv(), fn ($query) => $query->where('id', $request->user()->auditor_id))
                ->orderBy('id')->get();
            $entries = $auditors->map(fn ($a) => ['auditor' => $a] + $penilaian->hitung($a));
        } else {
            $entries = collect([['auditor' => null] + $penilaian->hitung(null)]);
        }

        return view('pages.kompetensi-auditor', [
            'individual' => $individual,
            'entries' => $entries,
            'rerata' => $penilaian->rerata(),
            'totalAuditor' => $request->user()->isPindiv() ? Auditor::count() : 1,
            'bisaFilter' => $request->user()->isPindiv(),
            'jabatans' => Auditor::distinct()->orderBy('jabatan')->pluck('jabatan'),
            'daftarJabatan' => collect(config('audit.jabatan'))
                ->merge(Auditor::distinct()->pluck('jabatan'))->unique()->sort()->values(),
            'daftarCabang' => Auditor::whereNotNull('cabang')->distinct()->orderBy('cabang')->pluck('cabang'),
            'q' => $q,
            'jabatan' => $jabatan,
        ]);
    }
}
