<?php

namespace App\Models;

use App\Support\Aturan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'status', 'approved_by', 'approved_at'];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }

    /**
     * Peminjaman yang terlambat: sudah disetujui, punya jatuh tempo, dan belum dikembalikan
     * (atau pengembaliannya ditolak) serta lewat jatuh tempo; atau pengembalian yang menunggu
     * tetapi DIAJUKAN setelah jatuh tempo.
     */
    public function scopeTerlambat(Builder $query): Builder
    {
        $hariIni = today()->toDateString();

        return $query->where('status', 'approved')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->where(function (Builder $q) use ($hariIni) {
                $q->where(function (Builder $a) use ($hariIni) {
                    $a->where('tanggal_jatuh_tempo', '<', $hariIni)
                      ->where(function (Builder $b) {
                          $b->whereDoesntHave('pengembalian')
                            ->orWhereHas('pengembalian', fn (Builder $p) => $p->where('status', 'rejected'));
                      });
                })->orWhereHas('pengembalian', function (Builder $p) {
                    $p->where('status', 'pending')->whereColumn('pengembalian.tanggal_kembali', '>', 'peminjaman.tanggal_jatuh_tempo');
                });
            });
    }

    /**
     * Info keterlambatan untuk tampilan.
     * final = pengembalian sudah disetujui (denda dibekukan); aktif = buku belum selesai dikembalikan.
     */
    public function infoTerlambat(): array
    {
        $nol = ['hari' => 0, 'denda' => 0, 'final' => false, 'aktif' => false];
        if ($this->status !== 'approved' || ! $this->tanggal_jatuh_tempo) {
            return $nol;
        }

        $pg = $this->pengembalian;
        if ($pg && $pg->status === 'approved') {
            return ['hari' => (int) $pg->hari_terlambat, 'denda' => (int) $pg->denda, 'final' => true, 'aktif' => false];
        }

        // Pengembalian menunggu: denda dihitung sampai tanggal pengajuan (menunggu petugas tidak menambah denda)
        $sampai = ($pg && $pg->status === 'pending') ? $pg->tanggal_kembali : null;
        $hari = Aturan::hariTerlambat($this->tanggal_jatuh_tempo, $sampai);

        return ['hari' => $hari, 'denda' => Aturan::denda($hari), 'final' => false, 'aktif' => true];
    }

    /** Persentase waktu pinjam yang sudah berjalan (0-100) untuk progress bar. */
    public function persenWaktu(): int
    {
        if (! $this->tanggal_jatuh_tempo) {
            return 0;
        }
        $lama = max(1, Aturan::lamaPinjam());
        $sisa = Aturan::sisaHari($this->tanggal_jatuh_tempo);

        return (int) max(0, min(100, round((($lama - $sisa) / $lama) * 100)));
    }
}
