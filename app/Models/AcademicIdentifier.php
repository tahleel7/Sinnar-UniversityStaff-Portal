<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicIdentifier extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_member_id',
        'identifier_type',
        'identifier_value',
        'url',
        'is_verified',
        'verified_by_user_id',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by_user_id');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->identifier_type) {
            'orcid' => 'ORCID',
            'google_scholar' => 'Google Scholar',
            'scopus' => 'Scopus Author ID',
            'researchgate' => 'ResearchGate',
            'linkedin' => 'LinkedIn',
            default => 'Other Academic Link',
        };
    }

    public function getLinkUrlAttribute(): ?string
    {
        if (!empty($this->url)) {
            return $this->url;
        }

        if (empty($this->identifier_value)) {
            return null;
        }

        return match ($this->identifier_type) {
            'orcid' => 'https://orcid.org/' . ltrim($this->identifier_value, '/'),
            'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=' . $this->identifier_value,
            'google_scholar' => 'https://scholar.google.com/citations?user=' . $this->identifier_value,
            'researchgate' => 'https://www.researchgate.net/profile/' . $this->identifier_value,
            'linkedin' => str_starts_with($this->identifier_value, 'http') ? $this->identifier_value : 'https://www.linkedin.com/in/' . $this->identifier_value,
            default => null,
        };
    }
}
