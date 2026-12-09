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
        Schema::create('lingkup_materi', function (Blueprint $table) {
          $table->id();
            $table->foreignId('mapel_id')->constrained('mapel')->cascadeOnDelete();
            $table->enum('tingkat', ['VII', 'VIII', 'IX']);
            $table->enum('jenis_semester', ['ganjil', 'genap']);
            $table->unsignedSmallInteger('urutan');
            $table->string('nama');
            $table->timestamps();

            $table->index(['mapel_id', 'tingkat', 'jenis_semester'], 'lm_mapel_tingkat_semester');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lingkup_materi');
    }
};
