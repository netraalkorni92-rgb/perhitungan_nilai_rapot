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
        Schema::create('log_aktivitas', function (Blueprint $table) {
           $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aksi');                       // contoh: semester.tutup
            $table->string('subjek_tipe')->nullable();    // contoh: semester
            $table->unsignedBigInteger('subjek_id')->nullable();
            $table->text('keterangan')->nullable();       // alasan, kalau ada
            $table->json('nilai_lama')->nullable();
            $table->json('nilai_baru')->nullable();
            $table->timestamps();

            $table->index(['subjek_tipe', 'subjek_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
