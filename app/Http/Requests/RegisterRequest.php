<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => ['required', 'regex:/^[0-9]+$/', 'max:20', Rule::unique('users', 'username')],
            'nama' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6', 'max:72', 'confirmed'], // 72 = batas bcrypt
        ];
    }

    public function messages(): array
    {
        return [
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'nim.unique' => 'NIM sudah terdaftar. Silakan masuk.',
        ];
    }

    public function attributes(): array
    {
        return ['nim' => 'NIM', 'nama' => 'Nama lengkap', 'password' => 'Password'];
    }
}
