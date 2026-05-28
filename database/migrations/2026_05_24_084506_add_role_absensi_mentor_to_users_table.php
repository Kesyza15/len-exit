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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['peserta', 'mentor', 'hcs', 'satpam'])
                  ->default('peserta')
                  ->after('password');
            $table->string('nomor_absensi', 20)->nullable()->unique()->after('role');
            $table->foreignId('mentor_id')->nullable()
                  ->constrained('users')->nullOnDelete()->after('nomor_absensi');
            $table->string('instansi', 100)->nullable()->after('mentor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mentor_id']);
            $table->dropColumn(['role', 'nomor_absensi', 'mentor_id', 'instansi']);
        });
    }
};
