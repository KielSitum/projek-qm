<?php

use App\Models\KategoriDokumen;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KATEGORI = [
        'H' => ['Surat Keluar Divisi Audit Internal', 8],
        'I' => ['Surat Disposisi Direksi', 9],
    ];

    public function up(): void
    {
        foreach (self::KATEGORI as $kode => [$nama, $urutan]) {
            KategoriDokumen::firstOrCreate(['kode' => $kode], ['nama' => $nama, 'urutan' => $urutan]);
        }
    }

    public function down(): void
    {
        KategoriDokumen::whereIn('kode', array_keys(self::KATEGORI))->delete();
    }
};
