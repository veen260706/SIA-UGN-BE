<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Recaptcha; // <--- 1. TAMBAHKAN INI

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email|max:50',
            'password' => 'required|min:8',
            
            // 2. TAMBAHKAN INI
            'g-recaptcha-response' => ['required', new Recaptcha],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',

            // 3. TAMBAHKAN INI
            'g-recaptcha-response.required' => 'Captcha harus diisi.',
        ];
    }
}