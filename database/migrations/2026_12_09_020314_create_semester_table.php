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
        Schema::create('semester', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $table->enum('jenis', ['ganjil', 'genap']);
            $table->enum('status', ['terbuka', 'ditutup'])->default('terbuka');
            $table->date('tanggal_rapor')->nullable();
            $table->date('batas_input_nilai')->nullable();
            $table->timestamp('ditutup_pada')->nullable();
            $table->timestamps();

            $table->unique(['tahun_ajaran_id', 'jenis']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('semester');
    }
};
