<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();
            $table->foreignId('laporan_audit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('unit_kerja_id')->constrained()->restrictOnDelete();
            $table->foreignId('temuan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('risiko', 20); // Rendah | Sedang | Tinggi
            $table->date('tenggat');
            $table->string('status', 50)->index(); // Dalam proses | Terpenuhi sebagian | Selesai terverifikasi
            $table->text('tindak_lanjut')->nullable();
            $table->text('langkah_verifikasi')->nullable();
            $table->date('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekomendasis');
    }
};
