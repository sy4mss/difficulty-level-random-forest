<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('soal', function (Blueprint $table) {
            // PASTIKAN ADA TEKS 'id_soal' DI DALAM KURUNG
            $table->id('id_soal');
            $table->string('mapel');
            $table->string('semester', 1);   // Menyimpan semester (misal: "Ganjil" / "Genap")
            $table->string('tahun_ajaran', 9);
            $table->string('kunci_jawaban', 1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
};
