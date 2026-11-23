<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title_ar',
        'title_en',
        'publication_type',
        'abstract_ar',
        'abstract_en',
        'publication_year',
        'publication_date',
        'journal_or_conference_name',
        'volume',
        'issue',
        'pages',
        'doi',
        'publisher_url',
        'repository_url',
        'language',
        'verification_status',
        'verified_by_user_id',
        'verified_at',
        'verification_notes',
        'created_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'publication_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function authors(): HasMany
    {
        return $this->hasMany(PublicationAuthor::class)->orderBy('author_order', 'asc');
    }

    public function facultyMembers(): BelongsToMany
    {
        return $this->belongsToMany(FacultyMember::class, 'publication_authors')
            ->withPivot(['author_order', 'is_corresponding', 'author_name_ar', 'author_name_en'])
            ->withTimestamps();
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('verification_status', 'verified');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('title_ar', 'like', "%{$term}%")
              ->orWhere('title_en', 'like', "%{$term}%")
              ->orWhere('abstract_ar', 'like', "%{$term}%")
              ->orWhere('abstract_en', 'like', "%{$term}%")
              ->orWhere('journal_or_conference_name', 'like', "%{$term}%")
              ->orWhere('doi', 'like', "%{$term}%");
        });
    }

    public function getIsVerifiedAttribute(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function getFacultyMemberAttribute(): ?FacultyMember
    {
        return $this->facultyMembers->first() ?? $this->createdBy?->facultyMember;
    }

    public function getAuthorsTextAttribute(): string
    {
        if ($this->authors->isNotEmpty()) {
            return $this->authors->map(function ($a) {
                return app()->getLocale() === 'ar' ? ($a->author_name_ar ?: $a->author_name_en) : ($a->author_name_en ?: $a->author_name_ar);
            })->filter()->join(', ');
        }

        $fm = $this->facultyMember;
        if ($fm) {
            $name = $fm->display_name;
            $rank = app()->getLocale() === 'ar' ? $fm->academicRank?->name_ar : $fm->academicRank?->name_en;
            return $rank ? "{$name} ({$rank})" : $name;
        }

        return '';
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? ($this->title_ar ?: $this->title_en) : ($this->title_en ?: $this->title_ar);
    }

    public function getAbstractAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? ($this->abstract_ar ?: $this->abstract_en) : ($this->abstract_en ?: $this->abstract_ar);
    }

    public function getTypeLabelAttribute(): string
    {
        $types = [
            'journal_article' => app()->getLocale() === 'ar' ? 'مقال في مجلة علمية' : 'Journal Article',
            'conference_paper' => app()->getLocale() === 'ar' ? 'ورقة مؤتمر' : 'Conference Paper',
            'book' => app()->getLocale() === 'ar' ? 'كتاب' : 'Book',
            'book_chapter' => app()->getLocale() === 'ar' ? 'فصل في كتاب' : 'Book Chapter',
            'thesis' => app()->getLocale() === 'ar' ? 'أطروحة علمية' : 'Thesis',
            'other' => app()->getLocale() === 'ar' ? 'عمل علمي آخر' : 'Other Scholarly Work',
        ];

        return $types[$this->publication_type] ?? $this->publication_type;
    }

    public function getFormattedCitationAttribute(): string
    {
        $authorNames = $this->authors->map(fn($a) => $a->display_name)->join(', ');
        $journal = $this->journal_or_conference_name ? " <em>{$this->journal_or_conference_name}</em>" : '';
        $year = " ({$this->publication_year})";
        $title = " \"{$this->title}\".";
        $doi = $this->doi ? " DOI: https://doi.org/{$this->doi}" : '';

        return trim("{$authorNames}{$year}.{$title}{$journal}.{$doi}");
    }
}
