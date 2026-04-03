<?php

namespace App\Http\Requests\Kpi;

use App\Rules\TotalBobotRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateKpiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin_sekolah';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $kpiId = $this->route('kpi');

        return [
            'nama_kpi' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'bobot' => [
                'required',
                'numeric',
                'min:1',
                'max:100',
                new TotalBobotRule(auth()->user()->sekolah_id, $kpiId),
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama_kpi.required' => 'Nama KPI wajib diisi.',
            'nama_kpi.string' => 'Nama KPI harus berupa teks.',
            'nama_kpi.max' => 'Nama KPI maksimal 255 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
            'bobot.required' => 'Bobot wajib diisi.',
            'bobot.numeric' => 'Bobot harus berupa angka.',
            'bobot.min' => 'Bobot minimal 1.',
            'bobot.max' => 'Bobot maksimal 100.',
        ];
    }
}
