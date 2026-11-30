<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
use App\Models\PenilaianAuditor;
use App\Services\SlaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Input manual Pemimpin Divisi: skor pengaduan auditee dan kalimat pengembangan auditor. */
class PenilaianManualController extends Controller
{
    public function update(Request $request, Auditor $auditor, SlaService $sla): RedirectResponse
    {
        $data = $request->validate([
            'skor_pengaduan' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'pengembangan' => ['nullable', 'string', 'max:2000'],
        ], [], ['skor_pengaduan' => 'Skor pengaduan auditee', 'pengembangan' => 'Pengembangan auditor']);

        PenilaianAuditor::updateOrCreate(
            [
                'auditor_id' => $auditor->id,
                'periode_mulai' => $sla->periodeMulai()->toDateString(),
                'periode_selesai' => $sla->periodeSelesai()->toDateString(),
            ],
            // Hanya kolom yang dikirim form yang diubah; form skor dan form pengembangan terpisah.
            collect($data)->only(array_keys($request->all()))->all(),
        );

        return redirect()->route('kompetensi-auditor.index')->with('status', 'Penilaian '.$auditor->nama.' berhasil disimpan.')
            ->with('buka', $auditor->id);
    }
}
