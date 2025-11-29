<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $table = 'programs';
    protected $primaryKey = 'id_program';

    protected $fillable = [
        'name_program',  // ✅ Sesuai kolom database
        'code_program',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ✅ ACCESSOR: Agar frontend bisa pakai 'name'
    public function getNameAttribute(): string
    {
        return $this->name_program;  // ✅ Dari kolom 'name_program'
    }

    // ✅ APPENDS: Agar 'name' otomatis muncul di JSON
    protected $appends = ['name'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function applicantProfiles()
    {
        return $this->hasMany(ApplicantProfile::class, 'id_program', 'id_program');
    }
}