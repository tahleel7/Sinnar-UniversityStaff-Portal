<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacultyQualification extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_member_id',
        'degree_id',
        'degree_name_custom',
        'specialization_ar',
        'specialization_en',
        'university_ar',
        'university_en',
        'country_ar',
        'country_en',
        'graduation_year',
        'document_path',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'graduation_year' => 'integer',
            'is_verified' => 'boolean',
        ];
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }

    public function degree(): BelongsTo
    {
        return $this->belongsTo(Degree::class);
    }

    public function getDegreeTitleAttribute(): string
    {
        if ($this->degree) {
            return $this->degree->name;
        }

        return $this->degree_name_custom ?: '';
    }

    public function getSpecializationAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->specialization_ar : ($this->specialization_en ?: $this->specialization_ar);
    }

    public function getUniversityAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->university_ar : ($this->university_en ?: $this->university_ar);
    }

    public function getCountryAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->country_ar : ($this->country_en ?: $this->country_ar);
    }
}
