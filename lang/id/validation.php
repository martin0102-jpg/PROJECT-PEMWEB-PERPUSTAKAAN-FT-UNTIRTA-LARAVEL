<?php

// Pesan validasi berbahasa Indonesia. Kunci yang tidak ada di sini otomatis memakai bahasa Inggris bawaan Laravel.
return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'boolean' => ':attribute tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak sama.',
    'unique' => ':attribute sudah terdaftar.',
    'exists' => ':attribute tidak ditemukan.',
    'regex' => 'Format :attribute tidak valid.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat: :values.',
    'different' => ':attribute harus berbeda dengan :other.',
    'current_password' => 'Password salah.',
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
        'file' => ':attribute minimal :min KB.',
        'array' => ':attribute minimal :min item.',
    ],
    'max' => [
        'numeric' => ':attribute maksimal :max.',
        'string' => ':attribute maksimal :max karakter.',
        'file' => ':attribute maksimal :max KB.',
        'array' => ':attribute maksimal :max item.',
    ],
    'between' => [
        'numeric' => ':attribute harus antara :min dan :max.',
        'string' => ':attribute harus antara :min dan :max karakter.',
        'file' => ':attribute harus antara :min dan :max KB.',
        'array' => ':attribute harus antara :min dan :max item.',
    ],
    'attributes' => [],
];
