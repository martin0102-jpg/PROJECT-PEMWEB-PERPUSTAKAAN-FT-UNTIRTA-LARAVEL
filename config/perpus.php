<?php

// Aturan perpustakaan. Nilainya bisa diubah lewat file .env tanpa mengubah kode.
return [
    'lama_pinjam_hari' => (int) env('PERPUS_LAMA_PINJAM', 7),
    'denda_per_hari'   => (int) env('PERPUS_DENDA', 1000),
    'maks_cover_kb'    => 2048,
];
