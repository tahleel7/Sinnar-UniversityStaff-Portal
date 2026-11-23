<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ResearchInterest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'slug',
    ];

    public function facultyMembers(): BelongsToMany
    {
        return $this->belongsToMany(FacultyMember::class, 'faculty_research_interests')
            ->withPivot(['is_verified', 'verified_by_user_id', 'verified_at'])
            ->withTimestamps();
    }

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }
}
