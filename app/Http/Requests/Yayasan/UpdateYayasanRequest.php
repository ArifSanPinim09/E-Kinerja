<?php

namespace App\Http\Requests\Yayasan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateYayasanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'super_admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama yayasan wajib diisi.',
            'nama.string' => 'Nama yayasan harus berupa teks.',
            'nama.max' => 'Nama yayasan maksimal 255 karakter.',
        ];
    }
}
