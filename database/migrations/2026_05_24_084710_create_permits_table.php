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
        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->time('jam_keluar');
            $table->time('jam_kembali');
            $table->text('keperluan');
            $table->enum('status', [
                'pending', 'approved_mentor', 'approved_hcs', 'rejected'
            ])->default('pending');
            $table->text('alasan_mentor')->nullable();
            $table->text('alasan_hcs')->nullable();
            $table->string('kode_unik', 20)->nullable()->unique();
            $table->timestamp('approved_mentor_at')->nullable();
            $table->timestamp('approved_hcs_at')->nullable();
            $table->foreignId('approved_by_mentor')->nullable()->constrained('users');
            $table->foreignId('approved_by_hcs')->nullable()->constrained('users');
            $table->timestamps();

            // Index untuk performa query
            $table->index(['user_id', 'status']);
            $table->index('tanggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permits');
    }
};
