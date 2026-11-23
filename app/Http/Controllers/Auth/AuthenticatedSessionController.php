<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isSuperAdmin() || $user->isProgramCoordinator()) {
                return redirect()->route('admin.dashboard', ['locale' => app()->getLocale()]);
            }
            return redirect()->route('faculty.dashboard', ['locale' => app()->getLocale()]);
        }
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Determine redirect based on role: Super Admin or Coordinator to admin dashboard, Faculty to portal
            if ($user->isSuperAdmin() || $user->isProgramCoordinator()) {
                return redirect()->intended(route('admin.dashboard', ['locale' => app()->getLocale()]));
            }

            return redirect()->intended(route('faculty.dashboard', ['locale' => app()->getLocale()]));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors([
                'email' => app()->getLocale() === 'ar'
                    ? 'بيانات الدخول غير صحيحة. يرجى التحقق من البريد الإلكتروني وكلمة المرور.'
                    : 'These credentials do not match our records.',
            ]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.home', ['locale' => app()->getLocale()]);
    }
}
