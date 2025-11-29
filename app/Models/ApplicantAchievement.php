<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ApplicantAchievement extends Model
{
    protected $table = 'applicant_achievements';
    protected $primaryKey = 'id_achievement';

    protected $fillable = [
        'id_profile',
        'achievement_name',
        'year',
        'achievement_type',
        'achievement_level',
        'organizer',
        'ranking',
        'certificate_path',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    public function applicantProfile(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'id_profile', 'id_profile');
    }

    public function getCertificateUrlAttribute(): ?string
    {
        return $this->certificate_path ? Storage::url($this->certificate_path) : null;
    }
}