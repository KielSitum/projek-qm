<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penilaian_auditors', function (Blueprint $table) {
            // Input manual Pemimpin Divisi.
            $table->decimal('skor_pengaduan', 5, 2)->nullable()->after('poin_qa_maks'); // 0-100
            $table->text('pengembangan')->nullable()->after('skor_pengaduan');
            $table->dropColumn(['pengaduan_terbukti', 'pengaduan_total', 'catatan']);
        });

        // Poin QA nantinya datang dari E-Audit, jadi boleh kosong.
        Schema::table('penilaian_auditors', function (Blueprint $table) {
            $table->unsignedSmallInteger('poin_qa')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('penilaian_auditors', function (Blueprint $table) {
            $table->dropColumn(['skor_pengaduan', 'pengembangan']);
            $table->unsignedSmallInteger('pengaduan_terbukti')->default(0);
            $table->unsignedSmallInteger('pengaduan_total')->default(0);
            $table->text('catatan')->nullable();
        });
    }
};
