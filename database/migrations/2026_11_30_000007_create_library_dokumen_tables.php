<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 150);
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('jenis_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_dokumen_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 150);
            $table->timestamps();
        });

        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_dokumen_id')->constrained()->restrictOnDelete();
            $table->foreignId('jenis_dokumen_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('laporan_audit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('unit_kerja_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nomor', 60)->nullable();
            $table->string('judul', 200);
            $table->string('tema', 150)->nullable();
            $table->text('ringkasan')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('berkas_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
        Schema::dropIfExists('jenis_dokumens');
        Schema::dropIfExists('kategori_dokumens');
    }
};
