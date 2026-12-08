<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicRank;
use App\Models\Department;
use App\Models\EmploymentStatus;
use App\Models\FacultyMember;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminAccountController extends Controller
{
    /**
     * Show administrator account & security settings.
     */
    public function edit(string $locale)
    {
        $user = auth()->user();
        $faculty = $user->facultyMember;
        $managedDepartment = $user->managedDepartments()->first();
        $departments = Department::where('is_active', true)->orderBy('name_ar')->get();
        $academicRanks = AcademicRank::where('is_active', true)->orderBy('order_level')->get();

        return view('admin.account.index', compact('user', 'faculty', 'managedDepartment', 'departments', 'academicRanks'));
    }

    /**
     * Update administrator profile credentials (name, email, phone).
     */
    public function updateProfile(Request $request, string $locale)
    {
        $user = auth()->user();

        $emailRules = ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)];
        if ($user->facultyMember) {
            $emailRules[] = Rule::unique('faculty_members', 'institutional_email')->ignore($user->facultyMember->id);
        }

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => $emailRules,
            'phone' => 'nullable|string|max:30',
        ], [
            'name.required'  => $locale === 'ar' ? 'الاسم مطلوب' : 'Name is required.',
            'email.required' => $locale === 'ar' ? 'البريد الإلكتروني مطلوب' : 'Email is required.',
            'email.email'    => $locale === 'ar' ? 'صيغة البريد الإلكتروني غير صحيحة' : 'Invalid email format.',
            'email.unique'   => $locale === 'ar' ? 'هذا البريد الإلكتروني مستخدم بالفعل لحساب آخر' : 'Email is already taken by another account.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $request->phone;
        $user->save();

        if ($user->facultyMember) {
            $faculty = $user->facultyMember;
            $nameParts = preg_split('/\s+/u', trim($validated['name']));
            $faculty->first_name_ar = $nameParts[0] ?? $validated['name'];
            $faculty->last_name_ar = count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : '';
            $faculty->institutional_email = $validated['email'];
            $faculty->phone_office = $request->phone;
            $faculty->save();
        }

        $msg = $locale === 'ar'
            ? 'تم تحديث بيانات الحساب والبريد الإلكتروني بنجاح.'
            : 'Account details and institutional email updated successfully.';

        return redirect()->route('admin.account.edit', ['locale' => $locale])
            ->with('success', $msg);
    }

    /**
     * Update administrator login password.
     */
    public function updatePassword(Request $request, string $locale)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => $locale === 'ar' ? 'يرجى إدخال كلمة المرور الحالية للتأكيد' : 'Current password is required for verification.',
            'password.required'         => $locale === 'ar' ? 'يرجى إدخال كلمة المرور الجديدة' : 'New password is required.',
            'password.min'              => $locale === 'ar' ? 'يجب أن لا تقل كلمة المرور عن 8 خانات' : 'Password must be at least 8 characters.',
            'password.confirmed'        => $locale === 'ar' ? 'تأكيد كلمة المرور غير متطابق' : 'Password confirmation does not match.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            $errorMsg = $locale === 'ar'
                ? 'كلمة المرور الحالية المدخلة غير صحيحة. يرجى التأكد والمحاولة مجدداً.'
                : 'Current password does not match our records.';

            return back()->withErrors(['current_password' => $errorMsg])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $msg = $locale === 'ar'
            ? 'تم تغيير كلمة المرور وتحديث أمان الحساب بنجاح!'
            : 'Password changed and account security updated successfully!';

        return redirect()->route('admin.account.edit', ['locale' => $locale])
            ->with('success_password', $msg);
    }

    /**
     * Create an academic faculty profile for the admin (if they are a faculty member).
     */
    public function createFacultyProfile(Request $request, string $locale)
    {
        $user = auth()->user();

        if ($user->facultyMember) {
            return redirect()->route('admin.account.edit', ['locale' => $locale])
                ->with('warning', $locale === 'ar' ? 'لديك بالفعل ملف أكاديمي مفعل.' : 'You already have an active faculty profile.');
        }

        $validated = $request->validate([
            'department_id'    => ['required', 'exists:departments,id'],
            'academic_rank_id' => ['required', 'exists:academic_ranks,id'],
            'title_ar'         => ['nullable', 'string', 'max:20'],
            'title_en'         => ['nullable', 'string', 'max:20'],
            'gender'           => ['required', 'in:male,female'],
            'first_name_ar'    => ['nullable', 'string', 'max:80'],
            'last_name_ar'     => ['nullable', 'string', 'max:80'],
            'first_name_en'    => ['nullable', 'string', 'max:80'],
            'last_name_en'     => ['nullable', 'string', 'max:80'],
        ]);

        // Keep program coordinator's faculty profile unified with their managed program
        $managedDepartment = $user->managedDepartments()->first();
        if ($managedDepartment && !$user->isSuperAdmin()) {
            $validated['department_id'] = $managedDepartment->id;
        }

        $titleAr = $validated['title_ar'] ?? 'د.';
        $titleEn = $validated['title_en'] ?? match ($titleAr) {
            'أ.د.' => 'Prof.',
            'م.'   => 'Eng.',
            'أ.'   => 'Mr.',
            default => 'Dr.',
        };

        // Extract or default Arabic and English names
        $trimmedName = trim($user->name);
        $nameParts = preg_split('/\s+/u', $trimmedName);
        $defaultFirstAr = $validated['first_name_ar'] ?? ($nameParts[0] ?? $trimmedName);
        $defaultLastAr = $validated['last_name_ar'] ?? (count($nameParts) > 1 ? implode(' ', array_slice($nameParts, 1)) : $defaultFirstAr);

        $defaultFirstEn = $validated['first_name_en'] ?? Str::ascii($defaultFirstAr);
        $defaultLastEn = $validated['last_name_en'] ?? Str::ascii($defaultLastAr);

        $slug = Str::slug($defaultFirstEn . ' ' . $defaultLastEn);
        if (empty($slug)) {
            $slug = 'faculty-' . $user->id;
        }

        // Check if a soft-deleted or existing faculty record exists for this user
        $existingFaculty = FacultyMember::withTrashed()->where('user_id', $user->id)->first();

        if ($existingFaculty) {
            if ($existingFaculty->trashed()) {
                $existingFaculty->restore();
            }

            if (FacultyMember::where('slug', $slug)->where('id', '!=', $existingFaculty->id)->exists()) {
                $slug .= '-' . $user->id;
            }

            $existingFaculty->update([
                'department_id'        => $validated['department_id'],
                'academic_rank_id'     => $validated['academic_rank_id'],
                'first_name_ar'        => $defaultFirstAr,
                'last_name_ar'         => $defaultLastAr,
                'first_name_en'        => $defaultFirstEn ?: 'Faculty',
                'last_name_en'         => $defaultLastEn ?: 'Member',
                'slug'                 => $slug,
                'title_ar'             => $titleAr,
                'title_en'             => $titleEn,
                'gender'               => $validated['gender'],
                'institutional_email'  => $user->email,
                'phone_office'         => $user->phone,
                'profile_status'       => 'published',
                'is_public'            => true,
                'published_at'         => $existingFaculty->published_at ?? now(),
            ]);
        } else {
            if (FacultyMember::where('slug', $slug)->exists()) {
                $slug .= '-' . $user->id;
            }

            $defaultStatus = EmploymentStatus::first();

            FacultyMember::create([
                'user_id'              => $user->id,
                'department_id'        => $validated['department_id'],
                'academic_rank_id'     => $validated['academic_rank_id'],
                'employment_status_id' => $defaultStatus?->id,
                'first_name_ar'        => $defaultFirstAr,
                'last_name_ar'         => $defaultLastAr,
                'first_name_en'        => $defaultFirstEn ?: 'Faculty',
                'last_name_en'         => $defaultLastEn ?: 'Member',
                'slug'                 => $slug,
                'title_ar'             => $titleAr,
                'title_en'             => $titleEn,
                'gender'               => $validated['gender'],
                'institutional_email'  => $user->email,
                'phone_office'         => $user->phone,
                'profile_status'       => 'published',
                'is_public'            => true,
                'published_at'         => now(),
                'completion_percentage'=> 40,
            ]);
        }

        $facultyRole = Role::firstOrCreate(['name' => 'faculty_member'], ['label_ar' => 'عضو هيئة تدريس', 'label_en' => 'Faculty Member']);
        $user->roles()->syncWithoutDetaching([$facultyRole->id]);

        $msg = $locale === 'ar'
            ? 'تم إنشاء وتفعيل صفتك كعضو هيئة تدريس بنجاح! ظهر رابط «ملفي الأكاديمي» في القائمة لإدارة بياناتك وأبحاثك.'
            : 'Faculty profile activated successfully! "My Academic Profile" is now available in your navigation.';

        return redirect()->route('admin.account.edit', ['locale' => $locale])
            ->with('success_faculty', $msg);
    }

    /**
     * Remove / unlink academic faculty profile (if the admin is purely administrative).
     */
    public function destroyFacultyProfile(string $locale)
    {
        $user = auth()->user();
        $faculty = $user->facultyMember;

        if ($faculty) {
            $faculty->delete();
        }

        $facultyRole = Role::where('name', 'faculty_member')->first();
        if ($facultyRole) {
            $user->roles()->detach($facultyRole->id);
        }

        $msg = $locale === 'ar'
            ? 'تم إلغاء الصفة الأكاديمية وحذف الملف بنجاح. حسابك الآن إداري بحت، ولن يظهر في دليل الأساتذة العام.'
            : 'Academic profile unlinked. Your account is now purely administrative and not listed as faculty.';

        return redirect()->route('admin.account.edit', ['locale' => $locale])
            ->with('success_faculty', $msg);
    }
}
