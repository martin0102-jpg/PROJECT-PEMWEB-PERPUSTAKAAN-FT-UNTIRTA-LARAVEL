<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->date('tanggal');
            $table->time('jam_submit');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tanggal'], 'uq_kunjungan_hari');          // satu kunjungan per hari
            $table->index(['status', 'tanggal'], 'idx_kunjungan_status_tgl');     // mempercepat peringkat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
