<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('jabatan', 150)->nullable()->change();
            $table->string('golongan', 10)->nullable()->change();
            $table->enum('status_kepegawaian', ['PNS', 'PPPK'])->nullable()->change();
            $table->string('unit_kerja', 150)->nullable()->change();
        });

        if (! Schema::hasColumn('users', 'tim_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('tim_id')
                    ->nullable()
                    ->after('unit_kerja')
                    ->constrained('tim')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->whereNull('jabatan')->update(['jabatan' => '']);
        DB::table('users')->whereNull('status_kepegawaian')->update(['status_kepegawaian' => 'PNS']);
        DB::table('users')->whereNull('unit_kerja')->update(['unit_kerja' => '']);

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'tim_id')) {
                $table->dropConstrainedForeignId('tim_id');
            }

            $table->string('jabatan', 100)->nullable(false)->change();
            $table->string('status_kepegawaian', 10)->nullable(false)->change();
            $table->string('unit_kerja', 150)->nullable(false)->change();
        });
    }
};
