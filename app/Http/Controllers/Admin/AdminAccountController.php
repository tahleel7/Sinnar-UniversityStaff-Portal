<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminAccountController extends Controller
{
    /**
     * Show administrator account & security settings.
     */
    public function edit(string $locale)
    {
        $user = auth()->user();
        $faculty = $user->facultyMember;

        return view('admin.account.index', compact('user', 'faculty'));
    }

    /**
     * Update administrator profile credentials (name, email, phone).
     */
    public function updateProfile(Request $request, string $locale)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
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
}
