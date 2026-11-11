<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploymentHistory extends Model
{
    use HasFactory;

    protected $table = 'employment_history';

    protected $fillable = [
        'faculty_member_id',
        'institution_ar',
        'institution_en',
        'position_ar',
        'position_en',
        'department_ar',
        'department_en',
        'start_date',
        'end_date',
        'is_current',
        'description_ar',
        'description_en',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }

    public function getInstitutionAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->institution_ar : ($this->institution_en ?: $this->institution_ar);
    }

    public function getPositionAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->position_ar : ($this->position_en ?: $this->position_ar);
    }

    public function getDepartmentAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->department_ar : ($this->department_en ?: $this->department_ar);
    }

    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : ($this->description_en ?: $this->description_ar);
    }
}
