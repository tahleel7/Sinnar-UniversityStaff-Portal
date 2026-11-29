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

class ProgramCoordinatorController extends Controller
{
    public function index(Request $request, string $locale)
    {
        $departments = Department::with(['college', 'manager.roles', 'manager.facultyMember', 'facultyMembers'])
            ->orderBy('name_ar')
            ->get();

        $coordinators = User::whereHas('roles', function ($q) {
            $q->where('name', 'program_coordinator');
        })->with(['managedDepartments', 'facultyMember.academicRank'])->get();

        $academicRanks = AcademicRank::where('is_active', true)->orderBy('order_level')->get();

        $potentialFaculty = FacultyMember::with(['user', 'academicRank', 'department'])
            ->whereNotNull('user_id')
            ->orderBy('first_name_ar')
            ->get();

        return view('admin.coordinators.index', compact('departments', 'coordinators', 'academicRanks', 'potentialFaculty'));
    }

    public function store(Request $request, string $locale)
    {
        $validated = $request->validate([
            'department_id'    => ['required', 'exists:departments,id'],
            'assign_type'      => ['required', 'in:new,existing'],
            // If existing user
            'user_id'          => ['nullable', 'required_if:assign_type,existing', 'exists:users,id'],
            // If new user
            'first_name_ar'    => ['nullable', 'required_if:assign_type,new', 'string', 'max:80'],
            'last_name_ar'     => ['nullable', 'required_if:assign_type,new', 'string', 'max:80'],
            'first_name_en'    => ['nullable', 'required_if:assign_type,new', 'string', 'max:80'],
            'last_name_en'     => ['nullable', 'required_if:assign_type,new', 'string', 'max:80'],
            'email'            => ['nullable', 'required_if:assign_type,new', 'email', 'unique:users,email'],
            'password'         => ['nullable', 'required_if:assign_type,new', 'string', 'min:6'],
            'phone'            => ['nullable', 'string', 'max:30'],
            'is_faculty'       => ['nullable', 'boolean'],
            'academic_rank_id' => ['nullable', 'exists:academic_ranks,id'],
            'gender'           => ['nullable', 'in:male,female'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $coordinatorRole = Role::firstOrCreate(
            ['name' => 'program_coordinator'],
            [
                'label_ar' => 'منسق البرنامج الأكاديمي',
                'label_en' => 'Program Coordinator',
                'description_ar' => 'إدارة أعضاء هيئة التدريس في البرنامج وإضافة حسابات الأساتذة.',
                'description_en' => 'Manage program faculty accounts and records.',
            ]
        );

        $newCredentials = null;

        DB::transaction(function () use ($validated, $department, $coordinatorRole, &$newCredentials) {
            if ($validated['assign_type'] === 'existing') {
                $user = User::findOrFail($validated['user_id']);
                if (!$user->roles()->where('name', 'program_coordinator')->exists()) {
                    $user->roles()->attach($coordinatorRole->id);
                }
            } else {
                $rawPassword = $validated['password'];
                $user = User::create([
                    'name'              => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                    'email'             => $validated['email'],
                    'password'          => Hash::make($rawPassword),
                    'phone'             => $validated['phone'] ?? null,
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ]);

                $user->roles()->syncWithoutDetaching([$coordinatorRole->id]);

                // Create academic profile and attach faculty_member role ONLY if the coordinator is also an academic faculty member
                if ($request->boolean('is_faculty')) {
                    $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);
                    $user->roles()->syncWithoutDetaching([$facultyRole->id]);

                    // Create coordinator FacultyMember profile
                    $slug = Str::slug(($validated['first_name_en'] ?? 'faculty') . '-' . ($validated['last_name_en'] ?? $user->id));
                    if (empty($slug)) {
                        $slug = 'faculty-' . $user->id;
                    }
                    if (FacultyMember::where('slug', $slug)->exists()) {
                        $slug .= '-' . $user->id;
                    }

                    $defaultStatus = EmploymentStatus::first();

                    FacultyMember::create([
                        'user_id'              => $user->id,
                        'department_id'        => $department->id,
                        'academic_rank_id'     => $validated['academic_rank_id'] ?? AcademicRank::first()?->id,
                        'employment_status_id' => $defaultStatus?->id,
                        'first_name_ar'        => $validated['first_name_ar'],
                        'last_name_ar'         => $validated['last_name_ar'],
                        'first_name_en'        => $validated['first_name_en'],
                        'last_name_en'         => $validated['last_name_en'],
                        'slug'                 => $slug,
                        'title_ar'             => $validated['title_ar'] ?? 'د.',
                        'title_en'             => $validated['title_en'] ?? 'Dr.',
                        'gender'               => $validated['gender'] ?? 'male',
                        'institutional_email'  => $validated['email'],
                        'phone'                => $validated['phone'] ?? null,
                        'profile_status'       => 'published',
                        'is_public'            => true,
                    ]);
                }

                $newCredentials = [
                    'name'     => $user->name,
                    'email'    => $user->email,
                    'password' => $rawPassword,
                    'program'  => $department->name_ar,
                ];
            }

            // Link department manager
            $department->update(['manager_user_id' => $user->id]);
        });

        $message = $locale === 'ar'
            ? "تم تعيين منسق البرنامج بنجاح لـ {$department->name_ar}."
            : "Program coordinator successfully assigned for {$department->name_en}.";

        $redirect = redirect()->route('admin.coordinators.index', ['locale' => $locale])
            ->with('success', $message);

        if ($newCredentials) {
            $redirect->with('new_coordinator_credentials', $newCredentials);
        }

        return $redirect;
    }

    public function update(Request $request, string $locale, $departmentId)
    {
        $department = Department::findOrFail($departmentId);

        $validated = $request->validate([
            'mode'             => ['required', 'in:reassign_existing,update_current,create_new'],
            'new_user_id'      => ['nullable', 'required_if:mode,reassign_existing', 'exists:users,id'],
            // Same fields as add
            'first_name_ar'    => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'last_name_ar'     => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'first_name_en'    => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'last_name_en'     => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'email'            => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'email'],
            'phone'            => ['nullable', 'string', 'max:30'],
            'is_faculty'       => ['nullable', 'boolean'],
            'is_faculty_toggle'=> ['nullable', 'boolean'],
            'password'         => ['nullable', 'required_if:mode,create_new', 'string', 'min:6'],
            'academic_rank_id' => ['nullable', 'exists:academic_ranks,id'],
            'gender'           => ['nullable', 'in:male,female'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
        ]);

        $coordinatorRole = Role::firstOrCreate(['name' => 'program_coordinator'], [
            'label_ar' => 'منسق البرنامج الأكاديمي',
            'label_en' => 'Program Coordinator',
        ]);

        $newCredentials = null;

        DB::transaction(function () use ($validated, $department, $coordinatorRole, &$newCredentials) {
            $oldManagerId = $department->manager_user_id;

            if ($validated['mode'] === 'update_current' && $department->manager) {
                $user = $department->manager;
                $user->name = trim(($validated['first_name_ar'] ?? '') . ' ' . ($validated['last_name_ar'] ?? ''));
                if (!empty($validated['email']) && $user->email !== $validated['email']) {
                    request()->validate(['email' => 'unique:users,email,' . $user->id]);
                    $user->email = $validated['email'];
                }
                if (isset($validated['phone'])) {
                    $user->phone = $validated['phone'];
                }
                if (!empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                    $newCredentials = [
                        'name'     => $user->name,
                        'email'    => $user->email,
                        'password' => $validated['password'],
                        'program'  => $department->name_ar,
                    ];
                }
                $user->save();

                if ($request->has('is_faculty_toggle')) {
                    $isFaculty = $request->boolean('is_faculty');
                    if ($isFaculty && !$user->facultyMember) {
                        $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);
                        $user->roles()->syncWithoutDetaching([$facultyRole->id]);

                        $slug = Str::slug(($validated['first_name_en'] ?? 'faculty') . '-' . ($validated['last_name_en'] ?? $user->id));
                        if (empty($slug)) {
                            $slug = 'faculty-' . $user->id;
                        }
                        if (FacultyMember::where('slug', $slug)->exists()) {
                            $slug .= '-' . $user->id;
                        }

                        $defaultStatus = EmploymentStatus::first();

                        FacultyMember::create([
                            'user_id'              => $user->id,
                            'department_id'        => $department->id,
                            'academic_rank_id'     => $validated['academic_rank_id'] ?? AcademicRank::first()?->id,
                            'employment_status_id' => $defaultStatus?->id,
                            'first_name_ar'        => $validated['first_name_ar'] ?? $user->name,
                            'last_name_ar'         => $validated['last_name_ar'] ?? '',
                            'first_name_en'        => $validated['first_name_en'] ?? 'Faculty',
                            'last_name_en'         => $validated['last_name_en'] ?? 'Member',
                            'slug'                 => $slug,
                            'title_ar'             => $validated['title_ar'] ?? 'د.',
                            'title_en'             => $validated['title_en'] ?? 'Dr.',
                            'gender'               => $validated['gender'] ?? 'male',
                            'institutional_email'  => $user->email,
                            'phone'                => $user->phone,
                            'profile_status'       => 'published',
                            'is_public'            => true,
                        ]);
                    } elseif (!$isFaculty && $user->facultyMember) {
                        $user->facultyMember->delete();
                        $facultyRole = Role::where('name', 'faculty_member')->first();
                        if ($facultyRole) {
                            $user->roles()->detach($facultyRole->id);
                        }
                    }
                } elseif ($user->facultyMember) {
                    $user->facultyMember->update([
                        'first_name_ar'       => $validated['first_name_ar'] ?? $user->facultyMember->first_name_ar,
                        'last_name_ar'        => $validated['last_name_ar'] ?? $user->facultyMember->last_name_ar,
                        'first_name_en'       => $validated['first_name_en'] ?? $user->facultyMember->first_name_en,
                        'last_name_en'        => $validated['last_name_en'] ?? $user->facultyMember->last_name_en,
                        'academic_rank_id'    => $validated['academic_rank_id'] ?? $user->facultyMember->academic_rank_id,
                        'gender'              => $validated['gender'] ?? $user->facultyMember->gender,
                        'title_ar'            => $validated['title_ar'] ?? $user->facultyMember->title_ar,
                        'title_en'            => $validated['title_en'] ?? $user->facultyMember->title_en,
                        'phone'               => $user->phone,
                        'institutional_email' => $user->email,
                    ]);
                }
            } elseif ($validated['mode'] === 'reassign_existing') {
                $newUser = User::findOrFail($validated['new_user_id']);
                if (!$newUser->roles()->where('name', 'program_coordinator')->exists()) {
                    $newUser->roles()->attach($coordinatorRole->id);
                }
                $department->update(['manager_user_id' => $newUser->id]);

                if ($oldManagerId && $oldManagerId !== $newUser->id) {
                    if (Department::where('manager_user_id', $oldManagerId)->count() === 0) {
                        $oldUser = User::find($oldManagerId);
                        $oldUser?->roles()->detach($coordinatorRole->id);
                    }
                }
            } elseif ($validated['mode'] === 'create_new') {
                $rawPassword = $validated['password'];
                $newUser = User::create([
                    'name'              => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                    'email'             => $validated['email'],
                    'password'          => Hash::make($rawPassword),
                    'phone'             => $validated['phone'] ?? null,
                    'is_active'         => true,
                    'email_verified_at' => now(),
                ]);

                $userRoles = [$coordinatorRole->id];
                $isFaculty = $request->boolean('is_faculty');
                if ($isFaculty) {
                    $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);
                    $userRoles[] = $facultyRole->id;
                }
                $newUser->roles()->sync($userRoles);

                if ($isFaculty) {
                    $slug = Str::slug($validated['first_name_en'] . '-' . $validated['last_name_en']);
                    if (empty($slug)) {
                        $slug = 'faculty-' . $newUser->id;
                    }
                    if (FacultyMember::where('slug', $slug)->exists()) {
                        $slug .= '-' . $newUser->id;
                    }

                    $defaultStatus = EmploymentStatus::first();

                    FacultyMember::create([
                        'user_id'              => $newUser->id,
                        'department_id'        => $department->id,
                        'academic_rank_id'     => $validated['academic_rank_id'] ?? AcademicRank::first()?->id,
                        'employment_status_id' => $defaultStatus?->id,
                        'first_name_ar'        => $validated['first_name_ar'],
                        'last_name_ar'         => $validated['last_name_ar'],
                        'first_name_en'        => $validated['first_name_en'],
                        'last_name_en'         => $validated['last_name_en'],
                        'slug'                 => $slug,
                        'title_ar'             => $validated['title_ar'] ?? 'د.',
                        'title_en'             => $validated['title_en'] ?? 'Dr.',
                        'gender'               => $validated['gender'] ?? 'male',
                        'institutional_email'  => $validated['email'],
                        'phone'                => $validated['phone'] ?? null,
                        'profile_status'       => 'published',
                        'is_public'            => true,
                    ]);
                }

                $department->update(['manager_user_id' => $newUser->id]);

                if ($oldManagerId && $oldManagerId !== $newUser->id) {
                    if (Department::where('manager_user_id', $oldManagerId)->count() === 0) {
                        $oldUser = User::find($oldManagerId);
                        $oldUser?->roles()->detach($coordinatorRole->id);
                    }
                }

                $newCredentials = [
                    'name'     => $newUser->name,
                    'email'    => $newUser->email,
                    'password' => $rawPassword,
                    'program'  => $department->name_ar,
                ];
            }
        });

        $redirect = redirect()->route('admin.coordinators.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? "تم تحديث وتعديل بيانات منسق برنامج ({$department->name_ar}) بنجاح."
                : "Coordinator updated successfully for {$department->name_en}.");

        if ($newCredentials) {
            $redirect->with('new_coordinator_credentials', $newCredentials);
        }

        return $redirect;
    }

    public function destroy(Request $request, string $locale, $departmentId)
    {
        $department = Department::findOrFail($departmentId);
        $oldManagerId = $department->manager_user_id;

        $department->update(['manager_user_id' => null]);

        // If the user does not manage any other departments, remove the program_coordinator role
        if ($oldManagerId) {
            $user = User::find($oldManagerId);
            if ($user && Department::where('manager_user_id', $oldManagerId)->count() === 0) {
                $role = Role::where('name', 'program_coordinator')->first();
                if ($role) {
                    $user->roles()->detach($role->id);
                }
            }
        }

        return redirect()->route('admin.coordinators.index', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? "تم إلغاء تعيين المنسق لـ {$department->name_ar} بنجاح."
                : "Coordinator unassigned successfully.");
    }
}
