<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureHasFacultyProfile
{
    /**
     * Handle an incoming request.
     * Ensure that the authenticated user actually has an academic faculty profile
     * before accessing academic profile management routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user) {
            $locale = $request->route('locale') ?: session('locale', 'ar');
            return redirect()->route('login', ['locale' => $locale]);
        }

        // Program coordinator specific departmental tools under /portal do not require the coordinator to be a faculty member
        if ($request->routeIs('faculty.coordinator.*')) {
            return $next($request);
        }

        // If the user does not have a linked faculty member profile
        if (!$user->facultyMember) {
            $locale = $request->route('locale') ?: session('locale', 'ar');

            if ($user->isSuperAdmin() || $user->isProgramCoordinator()) {
                $message = $locale === 'ar'
                    ? 'حسابك الحالي إداري بحت ولا يمتلك ملفاً أكاديمياً. يمكنك تفعيل وصفتك كعضو هيئة تدريس وإنشاء ملفك الأكاديمي من بطاقة «الصفة الأكاديمية» أدناه إذا كنت من أعضاء هيئة التدريس بالكلية.'
                    : 'Your account is administrative only and does not have an academic faculty profile. You can activate it below if you hold a faculty appointment.';

                return redirect()->route('admin.account.edit', ['locale' => $locale])
                    ->with('warning', $message);
            }

            abort(403, __('Unauthorized: Faculty profile not found.'));
        }

        return $next($request);
    }
}
