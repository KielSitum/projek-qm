<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realisasi_perjalanan_dinas', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_memo', 100);
            $table->string('jenis_audit', 50)->index();
            $table->unsignedBigInteger('nominal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('realisasi_perjalanan_dinas');
    }
};
