<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            // NPP = username di data pegawai; boleh sama pada beberapa baris (kode tetap unik).
            $table->string('npp', 30)->nullable()->index()->after('kode');
        });
    }

    public function down(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->dropIndex(['npp']);
            $table->dropColumn('npp');
        });
    }
};
