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
        Schema::create('kontens', function (Blueprint $table) {
            $table->id();
            // Relasi: Konten ini ambil mentahan dari Kegiatan mana?
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();

            // Area Planner
            $table->string('judul');
            $table->string('platform'); // Facebook, Instagram, TikTok, dll
            $table->dateTime('rencana_tayang');
            $table->text('instruksi'); // Pesan untuk Editor

            // Area Editor (Nanti diisi editor)
            $table->json('hasil_editor')->nullable(); // File Video/Gambar Jadi

            // Status Alur Kerja
            // draft: Masih di Planner
            // proses_edit: Sedang dikerjakan Editor
            // review: Menunggu cek Admin Platform
            // selesai: Siap posting / Sudah posting
            $table->enum('status', ['draft', 'proses_edit', 'review', 'selesai'])->default('draft');

            // Siapa yang buat plan ini?
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kontens');
    }
};
