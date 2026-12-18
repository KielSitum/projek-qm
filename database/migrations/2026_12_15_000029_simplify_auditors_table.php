<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->dropIndex(['npp']);
            $table->dropColumn(['npp', 'grade', 'unit_kerja', 'penempatan', 'status_jumlah']);
        });
    }

    public function down(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->string('npp', 40)->nullable()->index()->after('kode');
            $table->string('grade', 10)->nullable()->after('jabatan');
            $table->string('unit_kerja', 100)->nullable()->after('grade');
            $table->string('penempatan', 100)->nullable()->after('unit_kerja');
            $table->string('status_jumlah', 30)->nullable()->after('penempatan');
        });
    }
};
