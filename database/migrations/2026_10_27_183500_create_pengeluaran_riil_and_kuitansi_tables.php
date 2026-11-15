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
        Schema::create('pengeluaran_riil', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('agenda_id')
                ->nullable()
                ->constrained('agenda')
                ->cascadeOnDelete();
            $table->foreignId('sppd_id')
                ->nullable()
                ->constrained('sppd')
                ->nullOnDelete();
            $table->date('tanggal_pengeluaran');
            $table->string('jenis_pengeluaran');
            $table->text('uraian');
            $table->decimal('nominal', 15, 2);
            $table->string('lokasi')->nullable();
            $table->string('status_verifikasi')->default('draft');
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['agenda_id', 'status_verifikasi']);
            $table->index(['sppd_id', 'status_verifikasi']);
            $table->index('tanggal_pengeluaran');
        });

        Schema::create('bukti_pengeluaran', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengeluaran_riil_id')
                ->constrained('pengeluaran_riil')
                ->cascadeOnDelete();
            $table->string('nama_file');
            $table->string('path');
            $table->string('tipe_file', 100);
            $table->unsignedBigInteger('ukuran');
            $table->timestamps();

            $table->index('pengeluaran_riil_id');
        });

        Schema::create('kuitansi', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('agenda_id')
                ->nullable()
                ->constrained('agenda')
                ->cascadeOnDelete();
            $table->foreignId('sppd_id')
                ->nullable()
                ->constrained('sppd')
                ->nullOnDelete();
            $table->string('nomor_kuitansi')->nullable();
            $table->date('tanggal');
            $table->string('penerima');
            $table->decimal('nominal', 15, 2);
            $table->text('terbilang');
            $table->text('keterangan');
            $table->string('status')->default('draft');
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index(['agenda_id', 'status']);
            $table->index(['sppd_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuitansi');
        Schema::dropIfExists('bukti_pengeluaran');
        Schema::dropIfExists('pengeluaran_riil');
    }
};
