<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationAuthor extends Model
{
    use HasFactory;

    protected $fillable = [
        'publication_id',
        'faculty_member_id',
        'author_name_ar',
        'author_name_en',
        'author_order',
        'is_corresponding',
        'affiliation_ar',
        'affiliation_en',
    ];

    protected function casts(): array
    {
        return [
            'author_order' => 'integer',
            'is_corresponding' => 'boolean',
        ];
    }

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->facultyMember) {
            return $this->facultyMember->full_name;
        }

        return app()->getLocale() === 'ar' ? ($this->author_name_ar ?: $this->author_name_en) : ($this->author_name_en ?: $this->author_name_ar);
    }
}
