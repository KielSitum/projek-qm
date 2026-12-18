<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
use App\Models\UnitKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuditorController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'regex:/^[0-9]{1,20}$/', function ($atribut, $nilai, $gagal) {
                // Kode dari data pegawai berbentuk u3564 / b0816, jadi angka yang sama dianggap kode yang sudah ada.
                if (Auditor::where('kode', $nilai)->orWhereRaw('SUBSTRING(kode, 2) = ?', [$nilai])->exists()) {
                    $gagal('NPP/kode sudah dipakai auditor lain.');
                }
            }],
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'jabatan_lain' => ['nullable', 'required_if:jabatan,__lain', 'string', 'max:100'],
            'unit_kerja' => ['required', 'exists:unit_kerjas,kode_kantor'],
        ], [
            'kode.regex' => 'NPP/kode hanya boleh berisi angka.',
        ], ['kode' => 'NPP/kode', 'nama' => 'Nama auditor', 'email' => 'Email', 'jabatan' => 'Jabatan', 'jabatan_lain' => 'Nama jabatan lain', 'unit_kerja' => 'Unit kerja']);

        $unit = UnitKerja::where('kode_kantor', $data['unit_kerja'])->firstOrFail();

        Auditor::create([
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'jabatan' => $data['jabatan'] === '__lain' ? $data['jabatan_lain'] : $data['jabatan'],
            'cabang' => $unit->nama,
            'id_kantor' => $unit->kode_kantor,
        ]);

        return redirect()->route('kompetensi-auditor.index')->with('status', 'Auditor '.$data['nama'].' berhasil ditambahkan.');
    }
}
