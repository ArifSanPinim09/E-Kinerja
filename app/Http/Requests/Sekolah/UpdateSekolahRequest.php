<?php

namespace App\Http\Requests\Sekolah;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSekolahRequest extends FormRequest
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
        $sekolahId = $this->route('sekolah');

        return [
            'yayasan_id' => ['required', 'integer', 'exists:yayasan,id'],
            'nama' => ['required', 'string', 'max:255'],
            'npsn' => ['required', 'string', 'max:20', Rule::unique('sekolah', 'npsn')->ignore($sekolahId)],
            'alamat' => ['required', 'string'],
            'telepon' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9]{9,12}$/'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'yayasan_id.required' => 'Yayasan wajib dipilih.',
            'yayasan_id.integer' => 'Yayasan tidak valid.',
            'yayasan_id.exists' => 'Yayasan yang dipilih tidak ditemukan.',
            'nama.required' => 'Nama sekolah wajib diisi.',
            'nama.string' => 'Nama sekolah harus berupa teks.',
            'nama.max' => 'Nama sekolah maksimal 255 karakter.',
            'npsn.required' => 'NPSN wajib diisi.',
            'npsn.string' => 'NPSN harus berupa teks.',
            'npsn.max' => 'NPSN maksimal 20 karakter.',
            'npsn.unique' => 'NPSN sudah terdaftar.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'telepon.string' => 'Nomor telepon harus berupa teks.',
            'telepon.max' => 'Nomor telepon maksimal 20 karakter.',
            'telepon.regex' => 'Format nomor telepon tidak valid. Gunakan format Indonesia (contoh: 08123456789 atau +628123456789).',
        ];
    }
}
