<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAchievementRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Karena ini adalah rute yang dilindungi oleh middleware 'auth:sanctum',
        // kita bisa mengembalikan true di sini.
        return true; 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Field wajib (sesuai form React Native)
            'achievement_name' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')], // Harus integer
            'achievement_type' => ['nullable', 'string', 'max:50'],
            
            // Field Tingkat Prestasi (Pastikan enum di DB sesuai)
            'achievement_level' => ['nullable', 'string', 
                Rule::in(['Sekolah', 'Kecamatan', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'])
            ],
            
            // Field opsional
            'organizer' => ['nullable', 'string', 'max:100'],
            'ranking' => ['nullable', 'string', 'max:50'],
            
            // Sertifikat Path (dapat berupa string path dari file yang sudah diupload)
            'certificate_path' => ['nullable', 'string', 'max:500'], 
        ];
    }
    
    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'achievement_name.required' => 'Nama Prestasi wajib diisi.',
            'year.integer' => 'Tahun harus berupa angka.',
            'year.max' => 'Tahun tidak boleh melebihi tahun saat ini.',
            'achievement_level.in' => 'Tingkat prestasi tidak valid.'
        ];
    }
}