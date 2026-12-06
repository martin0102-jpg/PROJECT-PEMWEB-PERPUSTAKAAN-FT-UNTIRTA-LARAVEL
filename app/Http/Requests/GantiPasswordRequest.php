<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GantiPasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // current_password: memeriksa kecocokan dengan password pengguna yang sedang login
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'max:72', 'confirmed', 'different:password_lama'],
        ];
    }

    public function messages(): array
    {
        return [
            'password_lama.current_password' => 'Password lama salah.',
            'password.different' => 'Password baru tidak boleh sama dengan password lama.',
        ];
    }

    public function attributes(): array
    {
        return ['password_lama' => 'Password lama', 'password' => 'Password baru'];
    }
}
