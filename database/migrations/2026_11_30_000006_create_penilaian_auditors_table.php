<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_auditors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auditor_id')->constrained()->cascadeOnDelete();
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->unsignedSmallInteger('poin_qa');
            $table->unsignedSmallInteger('poin_qa_maks')->default(20);
            $table->unsignedSmallInteger('pengaduan_terbukti')->default(0);
            $table->unsignedSmallInteger('pengaduan_total')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['auditor_id', 'periode_mulai', 'periode_selesai'], 'penilaian_auditor_periode_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_auditors');
    }
};
