<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('temuans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('laporan_audit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('temuan_awal_id')->nullable()->constrained('temuans')->nullOnDelete();
            $table->string('aktivitas', 150);
            $table->string('jenis_penyimpangan', 150);
            $table->string('tema', 150)->nullable();
            $table->text('uraian')->nullable();
            $table->date('tanggal_temuan');
            $table->timestamps();
        });

        Schema::create('temuan_buktis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('temuan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('keterangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('temuan_buktis');
        Schema::dropIfExists('temuans');
    }
};
