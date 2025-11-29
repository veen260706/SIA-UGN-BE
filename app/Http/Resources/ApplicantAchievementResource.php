<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicantAchievementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_achievement' => $this->id_achievement,
            'id_profile' => $this->id_profile,
            'achievement_name' => $this->achievement_name,
            'year' => $this->year,
            'achievement_type' => $this->achievement_type,
            'achievement_level' => $this->achievement_level,
            'organizer' => $this->organizer,
            'ranking' => $this->ranking,
            'certificate_path' => $this->certificate_path,
            'certificate_url' => $this->certificate_path ? url('storage/' . $this->certificate_path) : null,
            'created_at' => $this->created_at,
        ];
    }
}