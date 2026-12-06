<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = ['peminjaman_id', 'tanggal_kembali', 'hari_terlambat', 'denda', 'status', 'approved_by', 'approved_at'];

    protected function casts(): array
    {
        return ['tanggal_kembali' => 'date', 'approved_at' => 'datetime'];
    }

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
