<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_pkats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_kerja_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->string('rating', 50);
            $table->timestamps();
            $table->unique(['unit_kerja_id', 'tahun']);
        });

        // Rating yang sudah ada dianggap rating tahun PKAT berjalan.
        $tahun = (int) config('audit.tahun_pkat');
        DB::table('unit_kerjas')->whereNotNull('rating_pkat')->get(['id', 'rating_pkat'])->each(
            fn ($u) => DB::table('rating_pkats')->insert([
                'unit_kerja_id' => $u->id, 'tahun' => $tahun, 'rating' => $u->rating_pkat,
                'created_at' => now(), 'updated_at' => now(),
            ])
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_pkats');
    }
};
