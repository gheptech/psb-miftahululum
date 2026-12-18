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
        Schema::create('jadwal_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->string('gelombang'); // contoh: Gelombang I, Gelombang II
            $table->date('tanggal_mulai'); // contoh: 2026-01-01
            $table->date('tanggal_selesai'); // contoh: 2026-03-31
            $table->enum('mode', ['online', 'offline', 'online/offline'])->default('online/offline');
            $table->enum('status', ['aktif', 'selesai', 'belum_dibuka'])->default('aktif');
            $table->text('catatan')->nullable(); // contoh: "Hanya dibuka jika kuota masih tersedia"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pendaftarans');
    }
};
