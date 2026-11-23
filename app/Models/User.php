<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function facultyMember(): HasOne
    {
        return $this->hasOne(FacultyMember::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function reviewedRequests(): HasMany
    {
        return $this->hasMany(ProfileUpdateRequest::class, 'reviewed_by_user_id');
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_string($roles)) {
            $roles = [$roles];
        }

        return $this->roles->pluck('name')->intersect($roles)->isNotEmpty();
    }

    public function hasPermission(string $permissionName): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        foreach ($this->roles as $role) {
            if ($role->permissions->pluck('name')->contains($permissionName)) {
                return true;
            }
        }

        return false;
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }

    public function isFacultyMember(): bool
    {
        return $this->hasRole('faculty_member');
    }

    public function canReviewProfiles(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isFacultyAffairs(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isDepartmentManager(): bool
    {
        return $this->isSuperAdmin() 
            || $this->hasRole('program_coordinator') 
            || Department::where('manager_user_id', $this->id)->exists();
    }

    public function isProgramCoordinator(): bool
    {
        return $this->isSuperAdmin() 
            || $this->hasRole('program_coordinator') 
            || Department::where('manager_user_id', $this->id)->exists();
    }

    public function managedDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'manager_user_id');
    }

    public function managedDepartment(): ?Department
    {
        return $this->getManagedDepartmentsList()->first();
    }

    public function getManagedDepartmentsList()
    {
        $depts = $this->managedDepartments;
        if ($depts->isEmpty() && $this->hasRole('program_coordinator') && $this->facultyMember?->department) {
            return collect([$this->facultyMember->department]);
        }
        return $depts;
    }

    public function getManagedDepartmentIds(): array
    {
        return $this->getManagedDepartmentsList()->pluck('id')->all();
    }

    public function isResearchAdmin(): bool
    {
        return $this->isSuperAdmin();
    }

    public function getPrimaryRoleAttribute(): ?Role
    {
        return $this->roles->first();
    }
}
