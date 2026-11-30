<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_audits', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_lha', 30)->nullable()->unique();
            $table->unsignedSmallInteger('tahun_pkat')->index();
            $table->foreignId('unit_kerja_id')->constrained()->restrictOnDelete();
            $table->foreignId('auditor_id')->constrained()->restrictOnDelete();
            $table->string('aktivitas', 150);
            $table->string('status', 30)->default('Dalam proses')->index(); // Terbit | Dalam proses
            $table->date('tanggal_audit')->nullable();
            $table->date('tanggal_pra_exit')->nullable();
            $table->date('tanggal_approval')->nullable();        // approval Pemimpin Divisi
            $table->date('tanggal_dirut')->nullable();           // penyampaian ke Direktur Utama
            $table->date('tanggal_dewan_komisaris')->nullable(); // penyampaian ke Dewan Komisaris
            $table->date('tanggal_direktur')->nullable();        // Direktur yang membidangi
            $table->date('tanggal_terbit')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_audits');
    }
};
