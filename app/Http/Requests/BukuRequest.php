<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // pembatasan role sudah ditangani middleware 'role:admin'
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['nullable', 'string', 'max:150'],
            'tahun' => ['required', 'integer', 'between:1000,'.((int) date('Y') + 1)],
            'isbn' => ['nullable', 'string', 'max:20'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('perpus.maks_cover_kb')],
            'hapus_gambar' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'gambar.max' => 'Ukuran cover maksimal 2 MB.',
            'gambar.mimes' => 'Cover harus berformat JPG, PNG, atau WebP.',
            'gambar.image' => 'Cover harus berupa gambar.',
            'tahun.between' => 'Tahun terbit tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return ['judul' => 'Judul', 'penulis' => 'Penulis', 'penerbit' => 'Penerbit', 'tahun' => 'Tahun terbit', 'isbn' => 'ISBN', 'stok' => 'Stok', 'gambar' => 'Cover'];
    }
}
