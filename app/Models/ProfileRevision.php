<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_update_request_id',
        'faculty_member_id',
        'section',
        'proposed_data',
        'original_data',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'proposed_data' => 'array',
            'original_data' => 'array',
        ];
    }

    public function updateRequest(): BelongsTo
    {
        return $this->belongsTo(ProfileUpdateRequest::class, 'profile_update_request_id');
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }
}
