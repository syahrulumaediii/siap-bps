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
        Schema::create('tanda_tangan_digital', function (Blueprint $table) {
            $table->id();
            $table->string('reference_type', 60);
            $table->unsignedBigInteger('reference_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_penandatangan');
            $table->string('jabatan_penandatangan');
            $table->string('peran_penandatangan');
            $table->dateTime('signed_at');
            $table->string('metode', 30)->default('internal'); // 'internal' atau 'provider'
            $table->string('signature_hash', 128)->nullable();
            $table->string('signature_image_path')->nullable();
            $table->string('verification_code', 64)->unique();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id'], 'idx_ttd_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanda_tangan_digital');
    }
};
