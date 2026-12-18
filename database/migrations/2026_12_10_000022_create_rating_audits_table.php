<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kerja_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->string('rating', 50);
            $table->timestamps();
            $table->unique(['unit_kerja_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_audits');
    }
};
