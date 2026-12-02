<?php

namespace App\Http\Controllers;

use App\Models\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuditorController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'jabatan_lain' => ['nullable', 'required_if:jabatan,__lain', 'string', 'max:100'],
            'cabang' => ['required', 'string', 'max:100'],
        ], [], ['nama' => 'Nama auditor', 'jabatan' => 'Jabatan', 'jabatan_lain' => 'Nama jabatan lain', 'cabang' => 'Cabang']);

        $data['jabatan'] = $data['jabatan'] === '__lain' ? ($data['jabatan_lain'] ?? '') : $data['jabatan'];
        unset($data['jabatan_lain']);

        // Kode internal otomatis, mis. "Auditor 3".
        $n = Auditor::max('id') + 1;
        while (Auditor::where('kode', "Auditor {$n}")->exists()) {
            $n++;
        }

        Auditor::create($data + ['kode' => "Auditor {$n}"]);

        return redirect()->route('kompetensi-auditor.index')->with('status', 'Auditor '.$data['nama'].' berhasil ditambahkan.');
    }
}
