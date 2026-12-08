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
       // create_aspirasis_table
Schema::create('aspirasis', function (Blueprint $table) {
    $table->id();
    $table->string('nama_siswa');
    $table->string('nis')->nullable();
    $table->string('lokasi');
    $table->foreignId('kategori_id')->nullable()->constrained('kategoris')->nullOnDelete();
    $table->string('judul');
    $table->text('deskripsi')->nullable();
    $table->string('status')->default('menunggu'); // menunggu | proses | selesai
    $table->text('umpan_balik')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
