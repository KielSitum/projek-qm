<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            // Dari auditor2.txt: grade, unit kerja, penempatan, dan keterangan kecukupan (Terpenuhi/Kurang/Kosong).
            $table->string('grade', 10)->nullable()->after('jabatan');
            $table->string('unit_kerja', 100)->nullable()->after('grade');
            $table->string('penempatan', 100)->nullable()->after('unit_kerja');
            $table->string('status_jumlah', 30)->nullable()->after('penempatan');
            $table->string('npp', 40)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->dropColumn(['grade', 'unit_kerja', 'penempatan', 'status_jumlah']);
        });
    }
};
