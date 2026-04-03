<?php

namespace App\Http\Requests\User;

use App\Rules\NipFormatRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['super_admin', 'admin_sekolah']);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->route('user');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'string', Rule::in(['super_admin', 'admin_sekolah', 'atasan', 'guru'])],
            'sekolah_id' => ['required', 'integer', 'exists:sekolah,id'],
            'mata_pelajaran' => ['nullable', 'string', 'max:100'],
        ];

        // NIP is required if role is guru
        if ($this->input('role') === 'guru') {
            $rules['nip'] = ['required', 'string', Rule::unique('users', 'nip')->ignore($userId), new NipFormatRule()];
        } else {
            $rules['nip'] = ['nullable', 'string', Rule::unique('users', 'nip')->ignore($userId), new NipFormatRule()];
        }

        return $rules;
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.string' => 'Role harus berupa teks.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'sekolah_id.required' => 'Sekolah wajib dipilih.',
            'sekolah_id.integer' => 'Sekolah tidak valid.',
            'sekolah_id.exists' => 'Sekolah yang dipilih tidak ditemukan.',
            'nip.required' => 'NIP wajib diisi untuk guru.',
            'nip.string' => 'NIP harus berupa teks.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'mata_pelajaran.string' => 'Mata pelajaran harus berupa teks.',
            'mata_pelajaran.max' => 'Mata pelajaran maksimal 100 karakter.',
        ];
    }
}
