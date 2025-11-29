<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantDocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_document' => $this->id_document,
            'id_profile' => $this->id_profile,
            'id_document_type' => $this->id_document_type,
            'file_path' => $this->file_path,
            'file_url' => url('storage/' . $this->file_path),
            'verification_status' => $this->verification_status,
            'rejection_reason' => $this->rejection_reason,
            'upload_date' => $this->upload_date,
            'created_at' => $this->created_at,
        ];
    }
}