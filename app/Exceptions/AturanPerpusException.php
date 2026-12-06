<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Dilempar saat sebuah aturan perpustakaan dilanggar (mis. stok habis, ada pengajuan menunggu).
 * Pesannya aman ditampilkan langsung ke pengguna.
 */
class AturanPerpusException extends RuntimeException
{
}
