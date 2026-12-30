<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // Boleh nomor luar negeri. Contoh: 081234567890 atau +31 6 12345678
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9 \-]{7,}$/'],
            'address' => ['required', 'string', 'max:255'],
            'ktp_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048'],
            'sim_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'No. HP hanya boleh berisi angka, minimal 8 digit. Contoh: 081234567890.',
        ];
    }
}
