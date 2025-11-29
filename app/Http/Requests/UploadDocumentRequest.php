<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_document_type' => 'required|exists:document_types,id_document_type',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'id_document_type.required' => 'Jenis dokumen harus dipilih',
            'id_document_type.exists' => 'Jenis dokumen tidak valid',
            'file.required' => 'File harus diupload',
            'file.mimes' => 'File harus berformat PDF, JPG, JPEG, atau PNG',
            'file.max' => 'Ukuran file maksimal 5MB',
        ];
    }
}