<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('realisasi_perjalanan_dinas', function (Blueprint $table) {
            $table->renameColumn('nomor_memo', 'judul_audit');
            $table->unsignedSmallInteger('tahun')->nullable()->index()->after('jenis_audit');
        });

        foreach (DB::table('realisasi_perjalanan_dinas')->get(['id', 'created_at']) as $r) {
            DB::table('realisasi_perjalanan_dinas')->where('id', $r->id)
                ->update(['tahun' => $r->created_at ? (int) substr($r->created_at, 0, 4) : (int) date('Y')]);
        }
    }

    public function down(): void
    {
        Schema::table('realisasi_perjalanan_dinas', function (Blueprint $table) {
            $table->dropIndex(['tahun']);
            $table->dropColumn('tahun');
            $table->renameColumn('judul_audit', 'nomor_memo');
        });
    }
};
