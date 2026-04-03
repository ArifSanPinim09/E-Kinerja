<?php

namespace App\Http\Requests\Penilaian;

use Illuminate\Foundation\Http\FormRequest;

class SubmitPenilaianRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nilai.required' => 'Nilai wajib diisi.',
            'nilai.array' => 'Format nilai tidak valid.',
            'nilai.min' => 'Minimal satu nilai KPI harus diisi.',
            'nilai.*.required' => 'Semua nilai KPI wajib diisi.',
            'nilai.*.numeric' => 'Nilai harus berupa angka.',
            'nilai.*.min' => 'Nilai minimal 0.',
            'nilai.*.max' => 'Nilai maksimal 100.',
            'catatan.string' => 'Catatan harus berupa teks.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }

    /**
     * Additional validation after the basic rules pass.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            // Ensure all nilai values are filled (no empty values)
            $nilai = $this->input('nilai', []);
            foreach ($nilai as $kpiId => $nilaiValue) {
                if ($nilaiValue === null || $nilaiValue === '') {
                    $validator->errors()->add('nilai.' . $kpiId, 'Semua nilai KPI wajib diisi sebelum submit.');
                }
            }
        });
    }
}
