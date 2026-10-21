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
        Schema::create('fitur_item', function (Blueprint $table) {
            $table->string('id_soal')->primary();
            $table->float('difficulty_index'); // Persentase Benar (P)
            $table->float('discrimination_index'); // Indeks Diskriminasi (D)
            $table->float('entropy'); // Entropi (H)
            $table->string('ground_truth');
            $table->timestamps();

            $table->foreign('id_soal')->references('id_soal')->on('soal')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fitur_item');
    }
};
