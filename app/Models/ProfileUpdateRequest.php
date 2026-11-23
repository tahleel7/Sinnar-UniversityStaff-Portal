<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfileUpdateRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'faculty_member_id',
        'request_type',
        'status',
        'submission_notes',
        'submitted_at',
        'reviewed_at',
        'read_at',
        'reviewed_by_user_id',
        'review_decision_notes',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'read_at' => 'datetime',
        ];
    }

    public function facultyMember(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(FacultyMember::class, 'faculty_member_id');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_user_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(ProfileRevision::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ApprovalComment::class)->orderBy('created_at', 'asc');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->whereIn('status', ['submitted', 'under_review']);
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'draft' => app()->getLocale() === 'ar' ? 'مسودة' : 'Draft',
            'submitted' => app()->getLocale() === 'ar' ? 'تم الإرسال للمراجعة' : 'Submitted',
            'under_review' => app()->getLocale() === 'ar' ? 'قيد المراجعة' : 'Under Review',
            'approved' => app()->getLocale() === 'ar' ? 'معتمد' : 'Approved',
            'rejected' => app()->getLocale() === 'ar' ? 'مرفوض' : 'Rejected',
            'published' => app()->getLocale() === 'ar' ? 'منشور' : 'Published',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
            'submitted' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300',
            'under_review' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
            'approved', 'published' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300',
            'rejected' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
