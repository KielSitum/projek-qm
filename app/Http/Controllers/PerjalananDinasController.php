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
        $entries = RealisasiPerjalananDinas::orderBy('id')->get();
        $edit = $request->filled('edit') ? $entries->firstWhere('id', (int) $request->query('edit')) : null;

        $rekap = collect(config('audit.jenis_audit'))
            ->map(fn ($jenis) => [
                'jenis' => $jenis,
                'jumlah' => $entries->where('jenis_audit', $jenis)->count(),
                'total' => $entries->where('jenis_audit', $jenis)->sum('nominal'),
            ])
            ->filter(fn ($r) => $r['jumlah'] > 0);

        return view('pages.perjalanan-dinas', [
            'entries' => $entries,
            'edit' => $edit,
            'rekap' => $rekap,
            'total' => $entries->sum('nominal'),
            'jenisAudit' => config('audit.jenis_audit'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        RealisasiPerjalananDinas::create($this->validated($request));

        return redirect()->route('perjalanan-dinas.index')->with('status', 'Realisasi tercatat.');
    }

    public function update(Request $request, RealisasiPerjalananDinas $perjalananDina): RedirectResponse
    {
        $perjalananDina->update($this->validated($request));

        return redirect()->route('perjalanan-dinas.index')->with('status', 'Perubahan tersimpan.');
    }

    public function destroy(RealisasiPerjalananDinas $perjalananDina): RedirectResponse
    {
        $perjalananDina->delete();

        return redirect()->route('perjalanan-dinas.index')->with('status', 'Entri dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'jenis_audit' => ['required', Rule::in(config('audit.jenis_audit'))],
            'nomor_memo' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'integer', 'min:1', 'max:9999999999999'],
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka rupiah yang valid.',
            'min' => ':attribute minimal Rp 1.',
            'max' => ':attribute terlalu besar.',
            'in' => ':attribute tidak valid.',
        ], [
            'jenis_audit' => 'Jenis audit',
            'nomor_memo' => 'Nomor memorandum',
            'nominal' => 'Nominal',
        ]);
    }
}
