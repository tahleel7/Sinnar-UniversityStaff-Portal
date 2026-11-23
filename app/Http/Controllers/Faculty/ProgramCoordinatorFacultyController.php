<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\FacultyMember;
use App\Models\Role;
use App\Models\Specialization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProgramCoordinatorFacultyController extends Controller
{
    /**
     * Display the faculty members in the coordinator's program.
     */
    public function index(Request $request, string $locale)
    {
        $user = auth()->user();

        if (!$user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            abort(403, $locale === 'ar' ? 'عفواً، هذه الصفحة مخصصة لمنسقي البرامج الأكاديمية فقط.' : 'Access restricted to program coordinators.');
        }

        $department = $user->managedDepartment();

        // If Super Admin has no assigned department, default to first department
        if (!$department && $user->isSuperAdmin()) {
            $department = Department::first();
        }

        if (!$department) {
            return redirect()->route('faculty.dashboard', ['locale' => $locale])
                ->with('error', $locale === 'ar'
                    ? 'لم يتم تعيين برنامج أكاديمي تابع لحسابك كمنسق. يرجى التواصل مع إدارة النظام.'
                    : 'No academic program is currently assigned to your coordinator account.');
        }

        $query = $department->facultyMembers()->with(['academicRank', 'specialization', 'user']);

        if ($request->filled('search')) {
            $s = $request->input('search');
            $query->where(function ($q) use ($s) {
                $q->where('first_name_ar', 'like', "%{$s}%")
                    ->orWhere('last_name_ar', 'like', "%{$s}%")
                    ->orWhere('first_name_en', 'like', "%{$s}%")
                    ->orWhere('last_name_en', 'like', "%{$s}%")
                    ->orWhere('institutional_email', 'like', "%{$s}%");
            });
        }

        if ($request->filled('rank')) {
            $query->where('academic_rank_id', $request->input('rank'));
        }

        $members = $query->latest()->paginate(15)->withQueryString();

        $ranks = AcademicRank::where('is_active', true)->orderBy('order_level')->get();
        $specializations = Specialization::where('department_id', $department->id)->where('is_active', true)->orderBy('name_ar')->get();

        return view('faculty.coordinator.index', compact('department', 'members', 'ranks', 'specializations'));
    }

    /**
     * Store a new faculty member strictly in the coordinator's program.
     */
    public function store(Request $request, string $locale)
    {
        $user = auth()->user();

        if (!$user->isProgramCoordinator() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $department = $user->managedDepartment();
        if (!$department && $user->isSuperAdmin()) {
            $department = Department::first();
        }

        if (!$department) {
            abort(400, 'Department not found.');
        }

        $validated = $request->validate([
            'first_name_ar'    => ['required', 'string', 'max:80'],
            'last_name_ar'     => ['required', 'string', 'max:80'],
            'first_name_en'    => ['required', 'string', 'max:80'],
            'last_name_en'     => ['required', 'string', 'max:80'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:6'],
            'academic_rank_id' => ['required', 'exists:academic_ranks,id'],
            'specialization_id'=> ['nullable', 'exists:specializations,id'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
            'gender'           => ['required', 'in:male,female'],
            'phone'            => ['nullable', 'string', 'max:30'],
        ]);

        $rawPassword = $validated['password'];
        $createdMember = null;

        DB::transaction(function () use ($validated, $department, $rawPassword, &$createdMember) {
            $facultyRole = Role::firstOrCreate(
                ['name' => 'faculty_member'],
                ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']
            );

            // 1. Create User
            $newUser = User::create([
                'name'              => $validated['first_name_ar'] . ' ' . $validated['last_name_ar'],
                'email'             => $validated['email'],
                'password'          => Hash::make($rawPassword),
                'phone'             => $validated['phone'] ?? null,
                'is_active'         => true,
                'email_verified_at' => now(),
            ]);

            $newUser->roles()->sync([$facultyRole->id]);

            // 2. Generate unique slug
            $slug = Str::slug($validated['first_name_en'] . '-' . $validated['last_name_en']);
            if (FacultyMember::where('slug', $slug)->exists()) {
                $slug .= '-' . $newUser->id;
            }

            $defaultStatus = EmploymentStatus::first();
            $spec = !empty($validated['specialization_id']) ? Specialization::find($validated['specialization_id']) : null;

            // 3. Create FacultyMember
            $createdMember = FacultyMember::create([
                'user_id'               => $newUser->id,
                'department_id'         => $department->id, // Locked to coordinator's program!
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
                'phone'                 => $validated['phone'] ?? null,
                'profile_status'        => 'published',
                'is_public'             => true,
                'sub_specialization_ar' => $spec?->name_ar,
                'sub_specialization_en' => $spec?->name_en,
            ]);
        });

        $fullName = $validated['first_name_ar'] . ' ' . $validated['last_name_ar'];

        return redirect()->route('faculty.coordinator.members', ['locale' => $locale])
            ->with('success', $locale === 'ar'
                ? "تم إضافة عضو هيئة التدريس ({$fullName}) بنجاح إلى {$department->name_ar}، ويمكنه الآن تسجيل الدخول مباشرة."
                : "Faculty member {$fullName} successfully added to {$department->name_en}.")
            ->with('new_faculty_credentials', [
                'name'     => $fullName,
                'email'    => $validated['email'],
                'password' => $rawPassword,
                'program'  => $department->name_ar,
            ]);
    }
}
