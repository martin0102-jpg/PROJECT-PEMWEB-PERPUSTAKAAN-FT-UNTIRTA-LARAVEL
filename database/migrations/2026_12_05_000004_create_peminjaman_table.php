<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('buku_id')->constrained('buku')->restrictOnDelete();   // buku beriwayat tidak bisa dihapus
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo')->nullable();                          // diisi saat disetujui
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('status', 'idx_peminjaman_status');
            $table->index(['status', 'tanggal_jatuh_tempo'], 'idx_peminjaman_jatuh_tempo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
