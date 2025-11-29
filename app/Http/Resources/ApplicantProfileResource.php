<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_profile' => $this->id_profile,
            'id_user' => $this->id_user,
            'id_program' => $this->id_program, 
            'id_program_2' => $this->id_program_2, // 🔑 BARU
            'id_program_3' => $this->id_program_3, // 🔑 BARU
            'email' => optional($this->user)->email,
            'registration_number' => $this->registration_number,
            'registration_status' => $this->registration_status,
            'full_name' => $this->full_name,
            'gender' => $this->gender,
            'religion' => $this->religion,
            'birth_place' => $this->birth_place,
            'birth_date' => $this->birth_date ? \Carbon\Carbon::parse($this->birth_date)->format('Y-m-d') : null,
            'nik' => $this->nik,
            'birth_certificate_number' => $this->birth_certificate_number,
            'no_kk' => $this->no_kk,
            'citizenship' => $this->citizenship,
            'birth_order' => $this->birth_order,
            'number_of_siblings' => $this->number_of_siblings,
            'full_address' => $this->full_address,
            'dusun' => $this->dusun,
            'kelurahan' => $this->kelurahan,
            'kecamatan' => $this->kecamatan,
            'city_regency' => $this->city_regency,
            'province' => $this->province,
            'postal_code' => $this->postal_code,
            'phone_number' => $this->phone_number,
            'previous_school' => $this->previous_school,
            'graduation_status' => $this->graduation_status,
            'last_ijazah' => $this->last_ijazah,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}