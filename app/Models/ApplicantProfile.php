<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApplicantProfile extends Model
{
    protected $table = 'applicant_profiles';
    protected $primaryKey = 'id_profile';

    protected $fillable = [
        'id_user',
        'id_program',
        'id_program_2', // 🔑 BARU
        'id_program_3', // 🔑 BARU
        'registration_number',
        'registration_status',
        'full_name',
        'gender',
        'religion',
        'birth_place',
        'birth_date',
        'nik',
        'birth_certificate_number',
        'no_kk',
        'citizenship',
        'birth_order',
        'number_of_siblings',
        'full_address',
        'dusun',
        'kelurahan',
        'kecamatan',
        'city_regency',
        'province',
        'postal_code',
        'phone_number',
        'previous_school',
        'graduation_status',
        'last_ijazah',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'birth_order' => 'integer',
        'number_of_siblings' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class, 'id_profile', 'id_profile');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicantDocument::class, 'id_profile', 'id_profile');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(ApplicantAchievement::class, 'id_profile', 'id_profile');
    }

    public function reviewLogs(): HasMany
    {
        return $this->hasMany(ReviewLog::class, 'id_profile', 'id_profile');
    }

    public function scopeDraft($query)
    {
        return $query->where('registration_status', 'draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('registration_status', 'submitted');
    }

    public function scopeApproved($query)
    {
        return $query->where('registration_status', 'approved');
    }
}