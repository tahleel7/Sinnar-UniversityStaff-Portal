<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\FacultyMember;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FacultyManagementController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isCoordinator = $user->isProgramCoordinator() && !$user->isSuperAdmin();
        $managedDepts = $isCoordinator ? $user->getManagedDepartmentsList() : collect();
        $managedDeptIds = $managedDepts->pluck('id')->all();

        $query = FacultyMember::with(['academicRank', 'department', 'specialization']);

        if ($isCoordinator) {
            if ($deptId = request('department')) {
                if (in_array($deptId, $managedDeptIds)) {
                    $query->where('department_id', $deptId);
                } else {
                    $query->whereIn('department_id', $managedDeptIds);
                }
            } else {
                $query->whereIn('department_id', $managedDeptIds);
            }
        } else {
            if ($deptId = request('department')) {
                $query->where('department_id', $deptId);
            }
        }

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhere('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%")
                  ->orWhere('institutional_email', 'like', "%{$search}%");
            });
        }

        $members = $query->orderBy('last_name_ar')->paginate(20);
        
        $departments = $isCoordinator
            ? $managedDepts
            : Department::orderBy('name_ar')->get();

        $ranks = AcademicRank::orderBy('order_level')->get();
        
        $specializations = $isCoordinator
            ? \App\Models\Specialization::where('is_active', true)
                ->where(function($q) use ($managedDeptIds) {
                    $q->whereIn('department_id', $managedDeptIds)->orWhereNull('department_id');
                })->orderBy('name_ar')->get()
            : \App\Models\Specialization::where('is_active', true)->orderBy('name_ar')->get();

        return view('admin.faculty.index', compact('members', 'departments', 'ranks', 'specializations', 'isCoordinator', 'managedDepts'));
    }

    public function store(Request $request, string $locale)
    {
        $user = auth()->user();
        $isCoordinator = $user->isProgramCoordinator() && !$user->isSuperAdmin();
        $managedDeptIds = $isCoordinator ? $user->getManagedDepartmentIds() : [];

        $validated = $request->validate([
            'first_name_ar'    => ['required', 'string', 'max:80'],
            'last_name_ar'     => ['required', 'string', 'max:80'],
            'first_name_en'    => ['required', 'string', 'max:80'],
            'last_name_en'     => ['required', 'string', 'max:80'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:6'],
            'department_id'    => ['required', 'exists:departments,id'],
            'academic_rank_id' => ['required', 'exists:academic_ranks,id'],
            'specialization_id'=> ['nullable', 'exists:specializations,id'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
            'gender'           => ['required', 'in:male,female'],
        ]);

        if ($isCoordinator) {
            if (!in_array($validated['department_id'], $managedDeptIds)) {
                abort(403, __('Unauthorized: You can only add faculty to programs you manage.'));
            }
        }

        DB::transaction(function () use ($validated) {
            $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);

            $user = User::create([
                'name'              => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);

            $user->roles()->sync([$facultyRole->id]);

            $slug = Str::slug($validated['first_name_en'] . '-' . $validated['last_name_en']);
            if (FacultyMember::where('slug', $slug)->exists()) {
                $slug .= '-' . $user->id;
            }

            $defaultStatus = EmploymentStatus::first();
            $spec = !empty($validated['specialization_id']) ? \App\Models\Specialization::find($validated['specialization_id']) : null;

            FacultyMember::create([
                'user_id'               => $user->id,
                'department_id'         => $validated['department_id'],
                'academic_rank_id'      => $validated['academic_rank_id'],
                'specialization_id'     => $spec?->id,
                'employment_status_id'  => $defaultStatus?->id,
                'first_name_ar'         => $validated['first_name_ar'],
                'last_name_ar'          => $validated['last_name_ar'],
                'first_name_en'         => $validated['first_name_en'],
                'last_name_en'          => $validated['last_name_en'],
                'slug'                  => $slug,
                'title_ar'              => $validated['title_ar'] ?? 'د.',
                'title_en'              => $validated['title_en'] ?? 'Dr.',
                'gender'                => $validated['gender'],
                'institutional_email'   => $validated['email'],
                'profile_status'        => 'published',
                'is_public'             => true,
                'sub_specialization_ar' => $spec?->name_ar,
                'sub_specialization_en' => $spec?->name_en,
                'completion_percentage' => 45,
            ]);
        });

        return redirect()
            ->route('admin.faculty.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تم إنشاء حساب عضو هيئة التدريس بنجاح، ويمكنه الآن تسجيل الدخول مباشرة ببياناته.'
                : 'Faculty member account created successfully. They can now log in.');
    }

    public function show(string $locale, int $member)
    {
        $member = FacultyMember::with([
            'user', 'academicRank', 'department.college', 'specialization',
            'qualifications', 'employmentHistories', 'researchInterests',
            'publications', 'academicIdentifiers',
            'profileUpdateRequests' => fn ($q) => $q->latest()->take(5),
        ])->findOrFail($member);

        $user = auth()->user();
        if ($user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            $managedDeptIds = $user->getManagedDepartmentIds();
            if (!in_array($member->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized: You can only view faculty in your assigned programs.'));
            }
        }

        return view('admin.faculty.show', compact('member'));
    }

    public function update(Request $request, string $locale, int $member)
    {
        $facultyMember = FacultyMember::with('user')->findOrFail($member);
        $user = auth()->user();
        $isCoordinator = $user->isProgramCoordinator() && !$user->isSuperAdmin();
        $managedDeptIds = $isCoordinator ? $user->getManagedDepartmentIds() : [];

        if ($isCoordinator) {
            if (!in_array($facultyMember->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized'));
            }
        }

        $userId = $facultyMember->user_id;

        $validated = $request->validate([
            'first_name_ar'         => ['required', 'string', 'max:80'],
            'last_name_ar'          => ['required', 'string', 'max:80'],
            'first_name_en'         => ['required', 'string', 'max:80'],
            'last_name_en'          => ['required', 'string', 'max:80'],
            'email'                 => ['required', 'email', 'max:150', 'unique:users,email,' . $userId],
            'department_id'         => ['required', 'exists:departments,id'],
            'academic_rank_id'      => ['required', 'exists:academic_ranks,id'],
            'specialization_id'     => ['nullable', 'exists:specializations,id'],
            'title_ar'              => ['nullable', 'string', 'max:20'],
            'title_en'              => ['nullable', 'string', 'max:20'],
            'gender'                => ['required', 'in:male,female'],
            'profile_status'        => ['required', 'in:published,under_review,draft'],
            'sub_specialization_ar' => ['nullable', 'string', 'max:150'],
            'sub_specialization_en' => ['nullable', 'string', 'max:150'],
            'password'              => ['nullable', 'string', 'min:6'],
        ]);

        if ($isCoordinator) {
            if (!in_array($validated['department_id'], $managedDeptIds)) {
                abort(403, __('Unauthorized: You can only assign faculty to programs you manage.'));
            }
        }

        DB::transaction(function () use ($facultyMember, $validated) {
            // Update User Account
            if ($facultyMember->user) {
                $userData = [
                    'name'  => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                    'email' => $validated['email'],
                ];
                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }
                $facultyMember->user->update($userData);
            }

            // Determine Specialization from database registered choices
            $specId = $validated['specialization_id'] ?? null;
            $spec = $specId ? \App\Models\Specialization::find($specId) : null;

            // Update FacultyMember Record
            $memberData = [
                'department_id'         => $validated['department_id'],
                'academic_rank_id'      => $validated['academic_rank_id'],
                'specialization_id'     => $spec?->id,
                'first_name_ar'         => $validated['first_name_ar'],
                'last_name_ar'          => $validated['last_name_ar'],
                'first_name_en'         => $validated['first_name_en'],
                'last_name_en'          => $validated['last_name_en'],
                'title_ar'              => $validated['title_ar'] ?? 'د.',
                'title_en'              => $validated['title_en'] ?? 'Dr.',
                'gender'                => $validated['gender'],
                'institutional_email'   => $validated['email'],
                'profile_status'        => $validated['profile_status'],
                'is_public'             => $validated['profile_status'] === 'published',
                'sub_specialization_ar' => $spec ? $spec->name_ar : ($validated['sub_specialization_ar'] ?? $facultyMember->sub_specialization_ar),
                'sub_specialization_en' => $spec ? $spec->name_en : ($validated['sub_specialization_en'] ?? $facultyMember->sub_specialization_en),
            ];

            if ($validated['profile_status'] === 'published' && !$facultyMember->published_at) {
                $memberData['published_at'] = now();
            }

            $facultyMember->update($memberData);
        });

        return redirect()
            ->route('admin.faculty.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تم تحديث بيانات عضو هيئة التدريس بنجاح.'
                : 'Faculty member details updated successfully.');
    }

    public function destroy(string $locale, int $member)
    {
        $facultyMember = FacultyMember::with('user')->findOrFail($member);
        $user = auth()->user();
        if ($user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            $managedDeptIds = $user->getManagedDepartmentIds();
            if (!in_array($facultyMember->department_id, $managedDeptIds)) {
                abort(403, __('Unauthorized'));
            }
        }

        if ($facultyMember->user_id === auth()->id()) {
            return redirect()
                ->route('admin.faculty.index', ['locale' => $locale])
                ->with('error', $locale === 'ar'
                    ? 'لا يمكنك حذف حسابك الشخصي المسجل به حالياً.'
                    : 'You cannot delete your own active account.');
        }

        DB::transaction(function () use ($facultyMember) {
            $user = $facultyMember->user;
            $facultyMember->delete();

            if ($user) {
                $user->is_active = false;
                $user->email = 'deleted_' . time() . '_' . $user->email;
                $user->save();
            }
        });

        return redirect()
            ->route('admin.faculty.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? 'تم حذف عضو هيئة التدريس بنجاح.'
                : 'Faculty member deleted successfully.');
    }
}
