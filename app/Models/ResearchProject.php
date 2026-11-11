<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResearchProject extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title_ar',
        'title_en',
        'abstract_ar',
        'abstract_en',
        'start_date',
        'end_date',
        'status',
        'funding_source',
        'grant_number',
        'budget',
        'currency',
        'project_url',
        'verification_status',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    public function facultyMembers(): BelongsToMany
    {
        return $this->belongsToMany(FacultyMember::class, 'faculty_projects')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', 'verified');
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    public function getAbstractAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->abstract_ar ?: $this->abstract_en) : ($this->abstract_en ?: $this->abstract_ar);
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'ongoing' => app()->getLocale() === 'ar' ? 'قيد التنفيذ' : 'Ongoing',
            'completed' => app()->getLocale() === 'ar' ? 'مكتمل' : 'Completed',
            'proposed' => app()->getLocale() === 'ar' ? 'مقترح' : 'Proposed',
        ];

        return $labels[$this->status] ?? $this->status;
    }
}
