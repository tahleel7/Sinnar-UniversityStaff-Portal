<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class FacultyMember extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'department_id',
        'academic_rank_id',
        'specialization_id',
        'employment_status_id',
        'first_name_ar',
        'last_name_ar',
        'first_name_en',
        'last_name_en',
        'slug',
        'title_ar',
        'title_en',
        'gender',
        'institutional_email',
        'phone_office',
        'office_location',
        'sub_specialization_ar',
        'sub_specialization_en',
        'photo_path',
        'cv_path',
        'biography_ar',
        'biography_en',
        'profile_status',
        'is_public',
        'published_at',
        'completion_percentage',
        'external_ref_id',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'published_at' => 'datetime',
            'completion_percentage' => 'integer',
        ];
    }

    public function scopeOrderByRankHierarchy(Builder $query): Builder
    {
        return $query
            ->leftJoin('academic_ranks as ar_sort', 'faculty_members.academic_rank_id', '=', 'ar_sort.id')
            ->select('faculty_members.*')
            ->orderByRaw('COALESCE(ar_sort.order_level, 9999) ASC')
            ->orderBy('faculty_members.first_name_ar', 'asc')
            ->orderBy('faculty_members.last_name_ar', 'asc');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function academicRank(): BelongsTo
    {
        return $this->belongsTo(AcademicRank::class);
    }

    public function specialization(): BelongsTo
    {
        return $this->belongsTo(Specialization::class);
    }

    public function employmentStatus(): BelongsTo
    {
        return $this->belongsTo(EmploymentStatus::class);
    }

    public function qualifications(): HasMany
    {
        return $this->hasMany(FacultyQualification::class)->orderBy('graduation_year', 'desc');
    }

    public function employmentHistories(): HasMany
    {
        return $this->hasMany(EmploymentHistory::class)->orderBy('is_current', 'desc')->orderBy('start_date', 'desc');
    }

    public function employmentHistory(): HasMany
    {
        return $this->employmentHistories();
    }

    public function researchInterests(): BelongsToMany
    {
        return $this->belongsToMany(ResearchInterest::class, 'faculty_research_interests')
            ->withPivot(['is_verified', 'verified_by_user_id', 'verified_at'])
            ->withTimestamps();
    }

    public function academicIdentifiers(): HasMany
    {
        return $this->hasMany(AcademicIdentifier::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_authors')
            ->withPivot(['author_order', 'is_corresponding', 'author_name_ar', 'author_name_en', 'affiliation_ar', 'affiliation_en'])
            ->withTimestamps();
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(ResearchProject::class, 'faculty_projects')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function researchProjects(): BelongsToMany
    {
        return $this->projects();
    }

    public function updateRequests(): HasMany
    {
        return $this->hasMany(ProfileUpdateRequest::class)->orderBy('created_at', 'desc');
    }

    public function profileUpdateRequests(): HasMany
    {
        return $this->hasMany(ProfileUpdateRequest::class)->orderBy('created_at', 'desc');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ProfileRevision::class)->orderBy('created_at', 'desc');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->where('is_public', true)
            ->whereIn('profile_status', ['published', 'approved'])
            ->whereHas('user', function ($q) {
                $q->where('is_active', true);
            });
    }

    public function getFullNameArAttribute(): string
    {
        $prefix = $this->title_ar ? $this->title_ar . ' ' : '';
        return trim($prefix . $this->first_name_ar . ' ' . $this->last_name_ar);
    }

    public function getFullNameEnAttribute(): string
    {
        $prefix = $this->title_en ? $this->title_en . ' ' : '';
        return trim($prefix . $this->first_name_en . ' ' . $this->last_name_en);
    }

    public function getFullNameAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->full_name_ar : $this->full_name_en;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->full_name;
    }

    public function getBiographyAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->biography_ar ?: $this->biography_en) : ($this->biography_en ?: $this->biography_ar);
    }

    public function getSubSpecializationAttribute(): ?string
    {
        $spec = $this->relationLoaded('specialization')
            ? $this->specialization
            : $this->specialization()->first();

        if ($spec) {
            return $spec->name;
        }

        return app()->getLocale() === 'ar'
            ? ($this->sub_specialization_ar ?: $this->sub_specialization_en)
            : ($this->sub_specialization_en ?: $this->sub_specialization_ar);
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            if (file_exists(public_path('storage/' . $this->photo_path))) {
                return asset('storage/' . $this->photo_path);
            }
            if (file_exists(public_path($this->photo_path))) {
                return asset($this->photo_path);
            }
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($this->photo_path)) {
                return asset('storage/' . $this->photo_path);
            }
        }

        // Clean name for initials fallback without academic titles
        $name = $this->first_name_en && $this->last_name_en
            ? trim($this->first_name_en . ' ' . $this->last_name_en)
            : trim(preg_replace('/^(د\.|أ\.د\.|دكتور|بروفيسور)\s+/u', '', $this->full_name_ar));

        $nameEncoded = urlencode($name);

        // Smart Blue Theme shades (harmonized with the portal palette)
        $themeShades = ['0284c7', '0369a1', '0284c7', '0ea5e9'];
        $bg = $themeShades[($this->id ?? 1) % count($themeShades)];

        return "https://ui-avatars.com/api/?name={$nameEncoded}&background={$bg}&color=ffffff&size=256&bold=true&font-size=0.42";
    }

    public function getCvUrlAttribute(): ?string
    {
        if (!$this->cv_path || !\Illuminate\Support\Facades\Storage::disk('public')->exists($this->cv_path)) {
            return null;
        }
        return asset('storage/' . $this->cv_path);
    }

    public function calculateCompletionPercentage(): int
    {
        $points = 0;
        $total = 100;

        // Basic Profile (30%)
        if ($this->first_name_ar && $this->last_name_ar && $this->first_name_en && $this->last_name_en) $points += 10;
        if ($this->institutional_email) $points += 5;
        if ($this->photo_path) $points += 10;
        if ($this->biography_ar || $this->biography_en) $points += 5;

        // Academic Affiliation (20%)
        if ($this->department_id) $points += 10;
        if ($this->academic_rank_id) $points += 5;
        if ($this->specialization_id || $this->sub_specialization_ar) $points += 5;

        // Qualifications (20%)
        if ($this->qualifications()->count() > 0) $points += 20;

        // Employment History (10%)
        if ($this->employmentHistories()->count() > 0) $points += 10;

        // Research Interests & Identifiers (10%)
        if ($this->researchInterests()->count() > 0) $points += 5;
        if ($this->academicIdentifiers()->count() > 0) $points += 5;

        // Publications (10%)
        if ($this->publications()->count() > 0) $points += 10;

        return min(100, $points);
    }
}
