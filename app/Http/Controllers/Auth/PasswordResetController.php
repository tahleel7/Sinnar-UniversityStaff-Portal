<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Display the form to request a password reset link.
     */
    public function create(string $locale)
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle the password reset link request.
     */
    public function store(Request $request, string $locale)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => $locale === 'ar' ? 'البريد الإلكتروني مطلوب' : 'Email is required.',
            'email.email'    => $locale === 'ar' ? 'صيغة البريد الإلكتروني غير صحيحة' : 'Invalid email format.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            $msg = $locale === 'ar'
                ? 'لم يتم العثور على أي حساب مسجل بهذا البريد الإلكتروني.'
                : 'We could not find an account with that email address.';

            return back()->withErrors(['email' => $msg])->withInput();
        }

        // Generate a secure reset token
        $token = Str::random(64);

        // Store token in database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'locale' => $locale,
            'token'  => $token,
            'email'  => $user->email,
        ]);

        // Send password reset email
        try {
            \Illuminate\Support\Facades\Mail::raw(
                $locale === 'ar'
                    ? "مرحباً {$user->name}،\n\nلقد تلقينا طلباً لإعادة تعيين كلمة المرور لحسابك في بوابة كلية الفجر للعلوم والتكنولوجيا.\n\nيمكنك إعادة تعيين كلمة المرور الخاصة بك عبر النقر على الرابط التالي:\n{$resetUrl}\n\nهذا الرابط متاح للاستخدام لمرة واحدة فقط.\nإذا لم تكن أنت من طلب إعادة التعيين، فيرجى تجاهل هذه الرسالة، وستبقى بياناتك آمنة."
                    : "Hello {$user->name},\n\nWe received a request to reset your password for the Al Fajr College of Science and Technology Portal.\n\nYou can reset your password by clicking the link below:\n{$resetUrl}\n\nThis link is for one-time use only.\nIf you did not request a password reset, please ignore this email.",
                function ($message) use ($user, $locale) {
                    $message->to($user->email)
                        ->subject($locale === 'ar' ? 'إعادة تعيين كلمة المرور — كلية الفجر' : 'Password Reset — Al Fajr College');
                }
            );
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch password reset email to {$user->email}: " . $e->getMessage());
        }

        $successMsg = $locale === 'ar'
            ? 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني بنجاح. يرجى مراجعة بريدك الوارد.'
            : 'Password reset link has been sent to your email address successfully. Please check your inbox.';

        return back()->with('status', $successMsg);
    }

    /**
     * Display the password reset form with token.
     */
    public function showResetForm(Request $request, string $locale, string $token)
    {
        $email = $request->query('email', '');
        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Reset the user's password.
     */
    public function updatePassword(Request $request, string $locale)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required'     => $locale === 'ar' ? 'البريد الإلكتروني مطلوب' : 'Email is required.',
            'password.required'  => $locale === 'ar' ? 'كلمة المرور الجديدة مطلوبة' : 'New password is required.',
            'password.min'       => $locale === 'ar' ? 'يجب أن لا تقل كلمة المرور عن 8 خانات' : 'Password must be at least 8 characters.',
            'password.confirmed' => $locale === 'ar' ? 'تأكيد كلمة المرور غير متطابق' : 'Password confirmation does not match.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record) {
            $msg = $locale === 'ar'
                ? 'طلب إعادة تعيين كلمة المرور غير صالح أو منتهي الصلاحية.'
                : 'Invalid or expired password reset request.';

            return back()->withErrors(['email' => $msg])->withInput();
        }

        // Check if token expired (valid for 60 minutes)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            $msg = $locale === 'ar'
                ? 'انتهت صلاحية هذا الرابط (صالح لمدة 60 دقيقة فقط). يرجى طلب رابط جديد.'
                : 'This reset link has expired. Please request a new one.';

            return redirect()->route('password.request', ['locale' => $locale])
                ->withErrors(['email' => $msg]);
        }

        // Verify token match
        if (!Hash::check($request->token, $record->token) && $record->token !== $request->token) {
            $msg = $locale === 'ar'
                ? 'رمز التحقق غير صالح أو تم تغييره.'
                : 'Invalid password reset token.';

            return back()->withErrors(['token' => $msg])->withInput();
        }

        // Update user password
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'المستخدم غير موجود.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        $successMsg = $locale === 'ar'
            ? 'تمت إعادة تعيين كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول بكلمة المرور الجديدة.'
            : 'Your password has been reset successfully! You can now log in.';

        return redirect()->route('login', ['locale' => $locale])
            ->with('status', $successMsg);
    }
}
