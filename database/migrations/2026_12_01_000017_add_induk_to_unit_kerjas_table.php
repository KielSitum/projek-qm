<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            // Kantor Cabang Pembantu menunjuk kantor cabang induknya.
            $table->foreignId('induk_id')->nullable()->after('jenis')->constrained('unit_kerjas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('induk_id');
        });
    }
};
