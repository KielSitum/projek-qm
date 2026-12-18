<?php

namespace Database\Seeders;

use App\Models\Auditor;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun awal untuk percobaan: ID dan kata sandi sama.
 * Jalankan setelah AuditorSeeder agar akun auditor tertaut ke data auditor.
 * Ganti kata sandi sebelum dipakai di lingkungan nyata.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'pindiv'], [
            'name' => 'Pemimpin Divisi Audit Internal',
            'email' => 'pindiv@banksumut.test',
            'password' => 'pindiv',
            'role' => User::PINDIV,
            'auditor_id' => null,
        ]);

        // username => kode auditor di tabel auditors
        foreach (['auditor1' => 'u1542', 'auditor2' => 'u3564'] as $username => $kode) {
            $auditor = Auditor::where('kode', $kode)->first();

            User::updateOrCreate(['username' => $username], [
                'name' => $auditor?->nama ?? $kode,
                'email' => $username.'@banksumut.test',
                'password' => $username,
                'role' => User::AUDITOR,
                'auditor_id' => $auditor?->id,
            ]);
        }
    }
}
