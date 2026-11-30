<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatihan_auditors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('auditor_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 20)->index(); // Pelatihan | Sertifikasi
            $table->string('nama', 200);
            $table->string('penyelenggara', 150)->nullable();
            $table->date('tanggal')->nullable();
            $table->date('berlaku_sampai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihan_auditors');
    }
};
