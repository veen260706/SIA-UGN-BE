<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GuardianResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_guardian' => $this->id_guardian,
            'id_profile' => $this->id_profile,
            'relationship_type' => $this->relationship_type,
            'full_name' => $this->full_name,
            'address' => $this->address,
            'phone_number' => $this->phone_number,
            'occupation' => $this->occupation,
            'last_education' => $this->last_education,
            'income_range' => $this->income_range,
            'created_at' => $this->created_at,
        ];
    }
}