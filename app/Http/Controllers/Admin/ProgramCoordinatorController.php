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
use Illuminate\Validation\Rule;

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
        $isFaculty = $request->input('assign_type') === 'new' && $request->boolean('is_faculty');
        $emailRules = ['nullable', 'required_if:assign_type,new', 'email', 'unique:users,email'];
        if ($isFaculty) {
            $emailRules[] = 'unique:faculty_members,institutional_email';
        }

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
            'email'            => $emailRules,
            'password'         => ['nullable', 'required_if:assign_type,new', 'string', 'min:6'],
            'phone'            => ['nullable', 'string', 'max:30'],
            'is_faculty'       => ['nullable', 'boolean'],
            'academic_rank_id' => ['nullable', 'exists:academic_ranks,id'],
            'gender'           => ['nullable', 'in:male,female'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
        ], $this->validationMessages($locale));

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

        DB::transaction(function () use ($request, $validated, $department, $coordinatorRole, &$newCredentials) {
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

                    $this->upsertFacultyProfile($user, $department, $validated);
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

        $isFaculty = $request->boolean('is_faculty');
        $emailRules = ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'email'];
        if ($request->input('mode') === 'create_new') {
            $emailRules[] = 'unique:users,email';
            if ($isFaculty) {
                $emailRules[] = 'unique:faculty_members,institutional_email';
            }
        } elseif ($request->input('mode') === 'update_current' && $department->manager) {
            $mgr = $department->manager;
            $emailRules[] = Rule::unique('users', 'email')->ignore($mgr->id);
            if ($isFaculty) {
                $existingFacultyId = FacultyMember::withTrashed()->where('user_id', $mgr->id)->value('id');
                $emailRules[] = $existingFacultyId
                    ? Rule::unique('faculty_members', 'institutional_email')->ignore($existingFacultyId)
                    : 'unique:faculty_members,institutional_email';
            }
        }

        $englishNameRequired = ($request->input('mode') === 'create_new')
            || ($request->input('mode') === 'update_current' && $isFaculty);

        $validated = $request->validate([
            'mode'             => ['required', 'in:reassign_existing,update_current,create_new'],
            'new_user_id'      => ['nullable', 'required_if:mode,reassign_existing', 'exists:users,id'],
            // Same fields as add
            'first_name_ar'    => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'last_name_ar'     => ['nullable', 'required_if:mode,update_current', 'required_if:mode,create_new', 'string', 'max:80'],
            'first_name_en'    => [$englishNameRequired ? 'required' : 'nullable', 'string', 'max:80'],
            'last_name_en'     => [$englishNameRequired ? 'required' : 'nullable', 'string', 'max:80'],
            'email'            => $emailRules,
            'phone'            => ['nullable', 'string', 'max:30'],
            'is_faculty'       => ['nullable', 'boolean'],
            'is_faculty_toggle'=> ['nullable', 'boolean'],
            'password'         => ['nullable', 'required_if:mode,create_new', 'string', 'min:6'],
            'academic_rank_id' => ['nullable', 'exists:academic_ranks,id'],
            'gender'           => ['nullable', 'in:male,female'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
        ], $this->validationMessages($locale));

        $coordinatorRole = Role::firstOrCreate(['name' => 'program_coordinator'], [
            'label_ar' => 'منسق البرنامج الأكاديمي',
            'label_en' => 'Program Coordinator',
        ]);

        $newCredentials = null;

        DB::transaction(function () use ($request, $validated, $department, $coordinatorRole, &$newCredentials) {
            $oldManagerId = $department->manager_user_id;

            if ($validated['mode'] === 'update_current' && $department->manager) {
                $user = $department->manager;
                $user->name = trim(($validated['first_name_ar'] ?? '') . ' ' . ($validated['last_name_ar'] ?? ''));
                if (!empty($validated['email'])) {
                    $user->email = $validated['email'];
                }
                if (array_key_exists('phone', $validated)) {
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

                $isFaculty = $request->has('is_faculty_toggle')
                    ? $request->boolean('is_faculty')
                    : (bool) $user->facultyMember;

                if ($isFaculty) {
                    $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);
                    $user->roles()->syncWithoutDetaching([$facultyRole->id]);
                    $this->upsertFacultyProfile($user, $department, $validated);
                } elseif ($user->facultyMember) {
                    $user->facultyMember->delete();
                    $facultyRole = Role::where('name', 'faculty_member')->first();
                    if ($facultyRole) {
                        $user->roles()->detach($facultyRole->id);
                    }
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
                    $this->upsertFacultyProfile($newUser, $department, $validated);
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

    /**
     * Create, restore, or update a coordinator's linked FacultyMember profile
     * so department, email, phone, and titles stay consistent across all screens.
     */
    private function upsertFacultyProfile(User $user, Department $department, array $data): FacultyMember
    {
        $titleAr = $data['title_ar'] ?? 'د.';
        $titleEn = $data['title_en'] ?? $this->mapTitleEn($titleAr);

        $firstNameAr = $data['first_name_ar'] ?? $user->name;
        $lastNameAr = $data['last_name_ar'] ?? '';
        $firstNameEn = !empty($data['first_name_en']) ? $data['first_name_en'] : (Str::ascii($firstNameAr) ?: 'Faculty');
        $lastNameEn = !empty($data['last_name_en']) ? $data['last_name_en'] : (Str::ascii($lastNameAr) ?: 'Member');

        $existing = FacultyMember::withTrashed()->where('user_id', $user->id)->first();

        if ($existing) {
            if ($existing->trashed()) {
                $existing->restore();
            }

            $existing->update([
                'department_id'       => $department->id,
                'academic_rank_id'    => $data['academic_rank_id'] ?? $existing->academic_rank_id ?? AcademicRank::first()?->id,
                'first_name_ar'       => $firstNameAr,
                'last_name_ar'        => $lastNameAr,
                'first_name_en'       => $firstNameEn,
                'last_name_en'        => $lastNameEn,
                'title_ar'            => $titleAr,
                'title_en'            => $titleEn,
                'gender'              => $data['gender'] ?? $existing->gender ?? 'male',
                'institutional_email' => $user->email,
                'phone_office'        => $user->phone,
                'profile_status'      => 'published',
                'is_public'           => true,
                'published_at'        => $existing->published_at ?? now(),
            ]);

            return $existing;
        }

        $slug = Str::slug($firstNameEn . '-' . $lastNameEn);
        if (empty($slug)) {
            $slug = 'faculty-' . $user->id;
        }
        if (FacultyMember::where('slug', $slug)->exists()) {
            $slug .= '-' . $user->id;
        }

        $defaultStatus = EmploymentStatus::first();

        return FacultyMember::create([
            'user_id'               => $user->id,
            'department_id'         => $department->id,
            'academic_rank_id'      => $data['academic_rank_id'] ?? AcademicRank::first()?->id,
            'employment_status_id'  => $defaultStatus?->id,
            'first_name_ar'         => $firstNameAr,
            'last_name_ar'          => $lastNameAr,
            'first_name_en'         => $firstNameEn,
            'last_name_en'          => $lastNameEn,
            'slug'                  => $slug,
            'title_ar'              => $titleAr,
            'title_en'              => $titleEn,
            'gender'                => $data['gender'] ?? 'male',
            'institutional_email'   => $user->email,
            'phone_office'          => $user->phone,
            'profile_status'        => 'published',
            'is_public'             => true,
            'published_at'          => now(),
            'completion_percentage' => 40,
        ]);
    }

    private function mapTitleEn(?string $titleAr): string
    {
        return match ($titleAr) {
            'أ.د.' => 'Prof.',
            'م.'   => 'Eng.',
            'أ.'   => 'Mr.',
            default => 'Dr.',
        };
    }

    private function validationMessages(string $locale): array
    {
        if ($locale === 'ar') {
            return [
                'department_id.required' => 'يرجى اختيار البرنامج الأكاديمي.',
                'user_id.required_if'    => 'يرجى اختيار الأستاذ الحالي من القائمة.',
                'new_user_id.required_if'=> 'يرجى اختيار الأستاذ الجديد من القائمة.',
                'first_name_ar.required' => 'الاسم الأول (بالعربية) مطلوب.',
                'first_name_ar.required_if' => 'الاسم الأول (بالعربية) مطلوب.',
                'last_name_ar.required'  => 'اسم العائلة (بالعربية) مطلوب.',
                'last_name_ar.required_if' => 'اسم العائلة (بالعربية) مطلوب.',
                'first_name_en.required' => 'الاسم الأول (بالإنجليزية) مطلوب.',
                'first_name_en.required_if' => 'الاسم الأول (بالإنجليزية) مطلوب.',
                'last_name_en.required'  => 'اسم العائلة (بالإنجليزية) مطلوب.',
                'last_name_en.required_if' => 'اسم العائلة (بالإنجليزية) مطلوب.',
                'email.required'         => 'البريد الإلكتروني المؤسسي مطلوب.',
                'email.required_if'      => 'البريد الإلكتروني المؤسسي مطلوب.',
                'email.email'            => 'صيغة البريد الإلكتروني غير صحيحة.',
                'email.unique'           => 'البريد الإلكتروني المؤسسي مستخدم بالفعل في حساب أو ملف عضو هيئة تدريس آخر.',
                'password.required'      => 'كلمة المرور مطلوبة.',
                'password.required_if'   => 'كلمة المرور مطلوبة.',
                'password.min'           => 'كلمة المرور يجب أن لا تقل عن 6 أحرف.',
            ];
        }

        return [
            'department_id.required'    => 'Please select an academic program.',
            'user_id.required_if'       => 'Please select an existing faculty member.',
            'new_user_id.required_if'   => 'Please select the new faculty member.',
            'first_name_ar.required_if' => 'First name (Arabic) is required.',
            'last_name_ar.required_if'  => 'Last name (Arabic) is required.',
            'first_name_en.required'    => 'First name (English) is required.',
            'first_name_en.required_if' => 'First name (English) is required.',
            'last_name_en.required'     => 'Last name (English) is required.',
            'last_name_en.required_if'  => 'Last name (English) is required.',
            'email.required_if'         => 'Institutional email is required.',
            'email.email'               => 'Please enter a valid email address.',
            'email.unique'              => 'This institutional email is already registered to another user or faculty member.',
            'password.required_if'      => 'Password is required.',
            'password.min'              => 'Password must be at least 6 characters.',
        ];
    }
}
