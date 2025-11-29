<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = auth('sanctum')->id();
        
        return [
            'id_program' => 'required|exists:programs,id_program',
            'id_program_2' => ['nullable', 'integer', 'exists:programs,id_program'],
            'id_program_3' => ['nullable', 'integer', 'exists:programs,id_program'],
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $userId . ',id_user',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'religion' => 'nullable|string|max:50',
            'birth_place' => 'required|string|max:100',
            'birth_date' => 'required|date_format:Y-m-d|before:today',
            'nik' => 'required|digits:16',
            'birth_certificate_number' => 'nullable|string|max:50',
            'no_kk' => 'nullable|digits:16',
            'citizenship' => 'nullable|string|max:50',
            'birth_order' => 'nullable|integer|min:1',
            'number_of_siblings' => 'nullable|integer|min:0',
            'phone_number' => 'required|string|min:10|max:20',
            'full_address' => ['nullable', 'string', 'max:255'],
            'dusun' => ['nullable', 'string', 'max:100'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'city_regency' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'previous_school' => ['nullable', 'string', 'max:100'],
            'graduation_status' => ['nullable', 'string', Rule::in(['Sudah Lulus', 'Belum Lulus'])], 
            'last_ijazah' => ['nullable', 'string', Rule::in(['SMA', 'SMK', 'MA', 'Lainnya'])], 
        ];
    }

    public function messages(): array
    {
        return [
            'id_program.required' => 'Program studi harus dipilih',
            'full_name.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'gender.in' => 'Jenis kelamin tidak valid',
            'birth_date.required' => 'Tanggal lahir harus diisi',
            'birth_date.date_format' => 'Format tanggal harus YYYY-MM-DD',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini',
            'nik.required' => 'NIK harus diisi',
            'nik.digits' => 'NIK harus tepat 16 digit',
            'no_kk.digits' => 'Nomor KK harus tepat 16 digit',
            'phone_number.required' => 'Nomor ponsel harus diisi',
            'phone_number.min' => 'Nomor ponsel minimal 10 digit',
        ];
    }
}