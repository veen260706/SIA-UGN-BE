<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http; 

class Recaptcha implements ValidationRule
{
    /**
     * Pesan error yang akan ditampilkan.
     */
    protected $message = 'Validasi reCAPTCHA gagal. Silakan coba lagi.'; // <-- PASTIKAN ADA TITIK-KOMA DI SINI

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $secretKey = config('services.recaptcha.secret_key');
            
            if (!$secretKey) {
                $this->message = 'Kunci reCAPTCHA server belum diatur.';
                $fail($this->message);
                return;
            }

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $value,
            ]);

            $data = $response->json();

            if (!isset($data['success']) || $data['success'] !== true) {
                if (isset($data['error-codes'])) {
                    $this->message = 'Error reCAPTCHA: ' . implode(', ', $data['error-codes']);
                }
                $fail($this->message);
            }

        } catch (\Exception $e) {
            $this->message = 'Tidak dapat terhubung ke server reCAPTCHA.';
            $fail($this->message);
        }
    }
}