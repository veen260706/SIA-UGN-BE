<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guardian extends Model
{
    protected $table = 'guardians';
    protected $primaryKey = 'id_guardian';

    protected $fillable = [
        'id_profile',
        'relationship_type',
        'full_name',
        'address',
        'phone_number',
        'occupation',
        'last_education',
        'income_range',
    ];

    public function applicantProfile(): BelongsTo
    {
        return $this->belongsTo(ApplicantProfile::class, 'id_profile', 'id_profile');
    }
}