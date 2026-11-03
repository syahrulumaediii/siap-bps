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
        Schema::create('approval_flows', function (Blueprint $table) {
            $table->id();
            $table->string('modul', 50);
            $table->string('nama', 150);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['modul', 'is_active']);
        });

        Schema::create('approval_flow_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_flow_id')->constrained('approval_flows')->cascadeOnDelete();
            $table->unsignedSmallInteger('urutan');
            $table->string('role_penyetuju', 30);
            $table->string('nama_tahap', 100);
            $table->boolean('is_required')->default(true);
            $table->timestamps();

            $table->unique(['approval_flow_id', 'urutan']);
        });

        Schema::create('approval_histories', function (Blueprint $table) {
            $table->id();
            $table->string('modul', 50);
            $table->string('reference_type', 191);
            $table->unsignedBigInteger('reference_id');
            $table->string('status', 20);
            $table->text('catatan')->nullable();
            $table->foreignId('acted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();

            $table->index(['modul', 'reference_type', 'reference_id'], 'approval_histories_reference_index');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_histories');
        Schema::dropIfExists('approval_flow_steps');
        Schema::dropIfExists('approval_flows');
    }
};
