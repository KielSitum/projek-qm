<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const NAMA_KANTOR = 'Catatan Penilaian Pihak Eksternal Penilaian Kantor';

    private const NAMA_ISO = 'Catatan Penilaian Pihak Eksternal ISO SMM:9001 Manajemen Mutu';

    public function up(): void
    {
        Schema::table('catatan_eksternals', function (Blueprint $table) {
            $table->foreignId('kategori_dokumen_id')->nullable()->after('id')->constrained('kategori_dokumens')->cascadeOnDelete();
            $table->string('status', 20)->default('Dalam proses')->after('komitmen_tindak_lanjut');
        });

        $kantor = DB::table('kategori_dokumens')->where('kode', 'D')->first();
        if (! $kantor) {
            return;
        }
        DB::table('kategori_dokumens')->where('id', $kantor->id)->update(['nama' => self::NAMA_KANTOR]);

        if (! DB::table('kategori_dokumens')->where('kode', 'D2')->exists()) {
            DB::table('kategori_dokumens')->insert([
                'kode' => 'D2', 'nama' => self::NAMA_ISO, 'urutan' => 0, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // Susun ulang urutan: D2 tepat setelah D.
        $urut = DB::table('kategori_dokumens')->where('kode', '!=', 'D2')->orderBy('urutan')->orderBy('id')->pluck('id', 'kode')->all();
        $iso = DB::table('kategori_dokumens')->where('kode', 'D2')->value('id');
        $susunan = [];
        foreach ($urut as $kode => $id) {
            $susunan[] = $id;
            if ($kode === 'D') {
                $susunan[] = $iso;
            }
        }
        foreach ($susunan as $n => $id) {
            DB::table('kategori_dokumens')->where('id', $id)->update(['urutan' => $n + 1]);
        }

        DB::table('catatan_eksternals')->whereNull('kategori_dokumen_id')->update(['kategori_dokumen_id' => $kantor->id]);
    }

    public function down(): void
    {
        Schema::table('catatan_eksternals', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_dokumen_id');
            $table->dropColumn('status');
        });
    }
};
