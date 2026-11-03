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
        Schema::create('sppd', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agenda_id')->unique()->constrained('agenda')->cascadeOnDelete();
            $table->string('nomor_sppd', 100)->nullable()->unique();
            $table->string('nomor_surat_tugas', 100)->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pejabat_pemberi_tugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kota_asal', 150);
            $table->string('kota_tujuan', 150);
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');
            $table->string('alat_angkut', 100)->nullable();
            $table->text('maksud_perjalanan');
            $table->string('tingkat_biaya', 50)->nullable();
            $table->string('status', 30)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('user_id');
            $table->index('status');
            $table->index(['tanggal_berangkat', 'tanggal_kembali']);
        });

        Schema::create('sppd_biaya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sppd_id')->constrained('sppd')->cascadeOnDelete();
            $table->string('jenis_biaya', 50);
            $table->decimal('volume', 10, 2);
            $table->string('satuan', 50)->nullable();
            $table->decimal('tarif', 15, 2);
            $table->decimal('jumlah', 15, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('sppd_id');
            $table->index('jenis_biaya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_biaya');
        Schema::dropIfExists('sppd');
    }
};
