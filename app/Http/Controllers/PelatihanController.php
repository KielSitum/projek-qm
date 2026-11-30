<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
use App\Models\PelatihanAuditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelatihanController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.pelatihan', [
            'auditors' => Auditor::with(['pelatihans' => fn ($q) => $q->orderBy('tanggal')])
                ->when(! $request->user()->isPindiv(), fn ($q) => $q->where('id', $request->user()->auditor_id))
                ->orderBy('id')->get(),
            'jenisList' => PelatihanAuditor::JENIS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Auditor hanya boleh mencatat riwayat miliknya sendiri.
        if (! $request->user()->isPindiv()) {
            $request->merge(['auditor_id' => $request->user()->auditor_id]);
        }

        $data = $request->validate([
            'auditor_id' => ['required', 'exists:auditors,id'],
            'jenis' => ['required', Rule::in(PelatihanAuditor::JENIS)],
            'nama' => ['required', 'string', 'max:200'],
            'penyelenggara' => ['nullable', 'string', 'max:150'],
            'tanggal' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:tanggal'],
        ]);

        PelatihanAuditor::create($data);

        return redirect()->route('pelatihan.index')->with('status', 'Riwayat tercatat.');
    }

    public function destroy(Request $request, PelatihanAuditor $pelatihan): RedirectResponse
    {
        abort_unless($request->user()->isPindiv() || $pelatihan->auditor_id === $request->user()->auditor_id, 403);

        $pelatihan->delete();

        return redirect()->route('pelatihan.index')->with('status', 'Riwayat dihapus.');
    }
}
