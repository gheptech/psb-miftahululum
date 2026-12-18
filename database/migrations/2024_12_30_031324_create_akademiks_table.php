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
        Schema::create('akademiks', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->nullable(); 
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('sekolah_asal');
            $table->string('nama_sekolah_asal')->nullable();
            $table->text('alamat_sekolah_asal')->nullable();
            $table->string('skhun')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('cabang_lomba')->nullable();
            $table->enum('peringkat_lomba', ['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Tidak Ada'])->nullable();
            $table->year('tahun_lomba')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akademiks');
    }
};
