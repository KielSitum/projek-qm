<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pkats', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');
            $table->string('jenis', 50);
            $table->date('tanggal_rencana')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamps();
            $table->unique(['tahun', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pkats');
    }
};
