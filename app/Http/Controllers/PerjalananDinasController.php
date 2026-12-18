<?php

namespace App\Http\Controllers;

use App\Models\RealisasiPerjalananDinas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PerjalananDinasController extends Controller
{
    public function index(Request $request)
    {
        $semua = RealisasiPerjalananDinas::orderBy('id')->get();
        $edit = $request->filled('edit') ? $semua->firstWhere('id', (int) $request->query('edit')) : null;

        // Tanpa "Semua tahun": bawaannya tahun sekarang, tahun lain dipilih dari data yang ada.
        $tahuns = $semua->pluck('tahun')->filter()->push((int) now()->year)->unique()->sortDesc()->values();
        $tahun = (int) $request->query('tahun');
        if (! $tahuns->contains($tahun)) {
            $tahun = (int) now()->year;
        }
        $entries = $semua->where('tahun', $tahun)->values();

        $rekap = collect(config('audit.jenis_audit'))
            ->map(fn ($jenis) => [
                'jenis' => $jenis,
                'jumlah' => $entries->where('jenis_audit', $jenis)->count(),
                'total' => $entries->where('jenis_audit', $jenis)->sum('realisasi'),
                'rencana' => $entries->where('jenis_audit', $jenis)->sum('nominal'),
            ])
            ->filter(fn ($r) => $r['jumlah'] > 0);

        return view('pages.perjalanan-dinas', [
            'entries' => $entries,
            'edit' => $edit,
            'tahun' => $tahun,
            'tahuns' => $tahuns,
            'rekap' => $rekap,
            'total' => $entries->sum('realisasi'),
            'totalRencana' => $entries->sum('nominal'),
            'jenisAudit' => config('audit.jenis_audit'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        RealisasiPerjalananDinas::create($data);

        return redirect()->route('perjalanan-dinas.index', ['tahun' => $data['tahun']])->with('status', 'Rencana anggaran tercatat.');
    }

    public function update(Request $request, RealisasiPerjalananDinas $perjalananDina): RedirectResponse
    {
        $data = $this->validated($request);
        $perjalananDina->update($data);

        return redirect()->route('perjalanan-dinas.index', ['tahun' => $data['tahun']])->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(RealisasiPerjalananDinas $perjalananDina): RedirectResponse
    {
        $perjalananDina->delete();

        return redirect()->route('perjalanan-dinas.index', ['tahun' => $perjalananDina->tahun])->with('status', 'Memorandum dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'jenis_audit' => ['required', Rule::in(config('audit.jenis_audit'))],
            'judul_audit' => ['required', 'string', 'max:100'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'nominal' => ['required', 'integer', 'min:1', 'max:9999999999999'],
            'realisasi' => ['nullable', 'integer', 'min:0', 'max:9999999999999'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka yang valid.',
            'min' => ':attribute minimal Rp 1.',
            'max' => ':attribute terlalu besar.',
            'in' => ':attribute tidak valid.',
        ], [
            'jenis_audit' => 'Jenis audit',
            'judul_audit' => 'Judul pelaksanaan audit',
            'tahun' => 'Tahun',
            'nominal' => 'Rencana anggaran',
            'realisasi' => 'Realisasi anggaran',
        ]);
    }
}
