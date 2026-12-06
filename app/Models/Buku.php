<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = ['judul', 'penulis', 'penerbit', 'tahun', 'isbn', 'stok', 'gambar'];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function scopeTersedia(Builder $query): Builder
    {
        return $query->where('stok', '>', 0);
    }

    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if (! $kata) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kata) {
            $q->where('judul', 'like', "%{$kata}%")
              ->orWhere('penulis', 'like', "%{$kata}%")
              ->orWhere('isbn', 'like', "%{$kata}%");
        });
    }

    /** URL cover untuk tag <img>, atau null jika belum ada cover. */
    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset('uploads/buku/'.$this->gambar) : null;
    }

    public function inisial(): string
    {
        return mb_strtoupper(mb_substr($this->judul, 0, 1));
    }
}
