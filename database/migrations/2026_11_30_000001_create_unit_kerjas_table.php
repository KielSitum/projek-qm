<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            // Kantor Cabang, Kantor Cabang Pembantu, Divisi, Unit Kerja Khusus
            $table->string('jenis', 50)->index();
            $table->string('rating_pkat', 50)->nullable();
            $table->string('rating_audit', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_kerjas');
    }
};
