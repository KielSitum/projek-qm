<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->after('nama');
            // Kode kantor asal dari data pegawai; kolom cabang berisi nama kantornya bila kodenya dikenal.
            $table->string('id_kantor', 10)->nullable()->index()->after('cabang');
        });
    }

    public function down(): void
    {
        Schema::table('auditors', function (Blueprint $table) {
            $table->dropIndex(['id_kantor']);
            $table->dropColumn(['email', 'id_kantor']);
        });
    }
};
