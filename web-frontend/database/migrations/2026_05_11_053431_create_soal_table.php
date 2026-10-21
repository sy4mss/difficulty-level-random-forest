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
            $table->string('id_soal')->primary();
            $table->string('mapel');
            $table->string('kelas');
            $table->string('semester');   // Menyimpan semester (misal: "Ganjil" / "Genap")
            $table->string('tahun_ajaran');
            $table->string('kunci_jawaban');
            $table->integer('total_benar')->default(0);
            $table->integer('jumlah_siswa')->default(0);
            $table->integer('total_a')->default(0);
            $table->integer("total_b")->default(0);
            $table->integer('total_c')->default(0);
            $table->integer('total_d')->default(0);
            $table->integer('total_e')->default(0);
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
