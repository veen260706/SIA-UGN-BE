<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGuardianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'relationship_type' => 'required|in:Father,Mother,Guardian',
            'full_name' => 'required|string|max:255',
            'address' => 'nullable|string',
            'phone_number' => 'nullable|string|max:20',
            'occupation' => 'nullable|string|max:100',
            'last_education' => 'nullable|string|max:50',
            'income_range' => 'nullable|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'relationship_type.required' => 'Hubungan dengan pendaftar harus dipilih',
            'relationship_type.in' => 'Hubungan hanya boleh Ayah, Ibu, atau Wali',
            'full_name.required' => 'Nama lengkap harus diisi',
        ];
    }
}