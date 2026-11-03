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
        Schema::create('surat', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['masuk', 'keluar'])->default('masuk')->index();
            $table->string('nomor_surat')->nullable()->unique();
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima')->nullable();
            $table->string('pengirim')->nullable();
            $table->string('penerima')->nullable();
            $table->string('perihal');
            $table->text('ringkasan')->nullable();
            $table->string('klasifikasi')->nullable();
            $table->enum('sifat', ['biasa', 'penting', 'segera', 'rahasia'])->default('biasa')->index();
            $table->foreignId('agenda_id')->nullable()->constrained('agenda')->nullOnDelete();
            $table->string('status', 40)->default('draft')->index();
            $table->string('file_surat_path')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('disposisi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_id')->constrained('surat')->cascadeOnDelete();
            $table->foreignId('dari_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kepada_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('instruksi');
            $table->date('batas_waktu')->nullable();
            $table->string('status', 30)->default('baru')->index();
            $table->timestamp('dibaca_at')->nullable();
            $table->timestamp('selesai_at')->nullable();
            $table->text('catatan_penyelesaian')->nullable();
            $table->timestamps();

            $table->index(['surat_id', 'kepada_user_id']);
        });

        Schema::create('surat_lampiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surat_id')->constrained('surat')->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path');
            $table->string('tipe_file', 80);
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_lampiran');
        Schema::dropIfExists('disposisi');
        Schema::dropIfExists('surat');
    }
};
