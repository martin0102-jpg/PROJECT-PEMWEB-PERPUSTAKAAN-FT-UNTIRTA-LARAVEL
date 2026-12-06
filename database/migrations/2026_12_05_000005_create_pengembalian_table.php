<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->unique()->constrained('peminjaman');  // satu peminjaman = satu pengembalian
            $table->date('tanggal_kembali');
            $table->unsignedInteger('hari_terlambat')->default(0);   // dibekukan saat disetujui
            $table->unsignedInteger('denda')->default(0);            // dalam Rupiah, dibekukan saat disetujui
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('status', 'idx_pengembalian_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
