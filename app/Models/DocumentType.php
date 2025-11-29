<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    protected $table = 'document_types';
    protected $primaryKey = 'id_document_type';

    protected $fillable = [
        'document_name',  // ✅ Sesuai kolom database
        'description',
        'is_mandatory',
        'is_active',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'is_active' => 'boolean',
    ];

    // ✅ ACCESSOR: Agar frontend bisa pakai 'name'
    public function getNameAttribute(): string
    {
        return $this->document_name;  // ✅ Dari kolom 'document_name'
    }

    // ✅ APPENDS: Agar 'name' otomatis muncul di JSON
    protected $appends = ['name'];

    public function applicantDocuments(): HasMany
    {
        return $this->hasMany(ApplicantDocument::class, 'id_document_type', 'id_document_type');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMandatory($query)
    {
        return $query->where('is_mandatory', true);
    }
}