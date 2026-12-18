<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            // Data master kantor; kosong untuk kantor yang ditambahkan manual lewat form.
            $table->string('kode_kantor', 10)->nullable()->unique()->after('id');
            $table->unsignedTinyInteger('id_jenis_kantor')->nullable()->after('jenis');
            $table->unsignedTinyInteger('id_kelas_kantor')->nullable()->after('id_jenis_kantor');
            $table->string('induk_cabang', 10)->nullable()->after('id_kelas_kantor');
            $table->string('induk_cabkor', 10)->nullable()->after('induk_cabang');
            $table->string('alamat_kantor', 255)->nullable()->after('induk_cabkor');
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->dropUnique(['kode_kantor']);
            $table->dropColumn(['kode_kantor', 'id_jenis_kantor', 'id_kelas_kantor', 'induk_cabang', 'induk_cabkor', 'alamat_kantor']);
        });
    }
};
