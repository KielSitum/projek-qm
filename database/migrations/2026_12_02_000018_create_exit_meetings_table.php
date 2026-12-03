<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exit_meetings', function (Blueprint $table) {
            $table->id();
            $table->string('unit_kantor', 100);
            $table->string('status', 10); // Done atau Undone
            $table->date('tanggal_pelaksanaan')->nullable();
            $table->string('nomor_memo', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exit_meetings');
    }
};
