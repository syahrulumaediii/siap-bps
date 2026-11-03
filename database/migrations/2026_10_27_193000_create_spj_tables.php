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
        Schema::create('spj', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sppd_id')
                ->nullable()
                ->constrained('sppd')
                ->nullOnDelete();
            $table->foreignId('agenda_id')
                ->constrained('agenda')
                ->cascadeOnDelete();
            $table->string('nomor_spj')->nullable()->unique();
            $table->string('jenis_spj');
            $table->decimal('total_diajukan', 15, 2);
            $table->decimal('total_disetujui', 15, 2)->nullable();
            $table->string('status')->default('draft');
            $table->date('tanggal_pengajuan')->nullable();
            $table->date('tanggal_pencairan')->nullable();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('current_handler_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'created_by']);
            $table->index(['agenda_id', 'status']);
            $table->index('tanggal_pengajuan');
            $table->index('tanggal_pencairan');
        });

        Schema::create('spj_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('spj_id')
                ->constrained('spj')
                ->cascadeOnDelete();
            $table->string('status');
            $table->text('catatan')->nullable();
            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('processed_at');
            $table->timestamps();

            $table->index(['spj_id', 'created_at']);
        });

        Schema::create('spj_dokumen', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('spj_id')
                ->constrained('spj')
                ->cascadeOnDelete();
            $table->string('jenis_dokumen');
            $table->string('nama_file')->nullable();
            $table->string('path')->nullable();
            $table->string('tipe_file', 100)->nullable();
            $table->unsignedBigInteger('ukuran')->nullable();
            $table->boolean('is_required')->default(true);
            $table->timestamps();

            $table->index(['spj_id', 'is_required']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spj_dokumen');
        Schema::dropIfExists('spj_status_histories');
        Schema::dropIfExists('spj');
    }
};
