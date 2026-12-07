<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Faculty\DashboardController;
use App\Http\Controllers\Faculty\ProfileController;
use App\Http\Controllers\Faculty\PublicationFacultyController;
use App\Http\Controllers\Public\DepartmentController;
use App\Http\Controllers\Public\FacultyDirectoryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PublicationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\FacultyManagementController;
use App\Http\Controllers\Admin\AcademicStructureController;
use App\Http\Controllers\Admin\ProgramCoordinatorController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Faculty\ProgramCoordinatorFacultyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes – Al Fajr Faculty & Researchers Portal
|--------------------------------------------------------------------------
*/

// Dynamic XML Sitemap for Google & Academic Search Engines
Route::get('/sitemap.xml', [\App\Http\Controllers\Public\SitemapController::class, 'index'])->name('sitemap');

// Language Switch
Route::get('/language/{locale}', function (string $locale) {
    if (!in_array($locale, ['ar', 'en'])) {
        $locale = 'ar';
    }
    session(['locale' => $locale]);

    $previous = url()->previous();
    $parsed = parse_url($previous);
    $path = $parsed['path'] ?? '/';

    if (preg_match('#^/(ar|en)(/.*)?$#', $path, $matches)) {
        $newPath = '/' . $locale . ($matches[2] ?? '');
        $query = [];
        if (!empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
            if (array_key_exists('locale', $query)) {
                $query['locale'] = $locale;
            }
        }
        $target = $newPath . (!empty($query) ? '?' . http_build_query($query) : '');
        return redirect($target);
    }

    return redirect()->route('public.home', ['locale' => $locale]);
})->name('language.switch');

// Default redirect to Arabic homepage
Route::get('/', function () {
    return redirect()->route('public.home', ['locale' => session('locale', 'ar')]);
});

// Default redirect to Arabic login
Route::get('/login', function () {
    return redirect()->route('login', ['locale' => session('locale', 'ar')]);
});

// Default redirect to Arabic forgot password
Route::get('/forgot-password', function () {
    return redirect()->route('password.request', ['locale' => session('locale', 'ar')]);
});

// ─── Bilingual Public Routes ───────────────────────────────────────────────
Route::prefix('{locale}')->whereIn('locale', ['ar', 'en'])->group(function () {

    // Public pages (no auth required)
    Route::get('/', [HomeController::class, 'index'])->name('public.home');
    Route::get('/faculty', [FacultyDirectoryController::class, 'index'])->name('public.faculty.index');
    Route::get('/faculty/{slug}', [FacultyDirectoryController::class, 'show'])->name('public.faculty.show');
    Route::get('/faculty/{slug}/cv/download', [FacultyDirectoryController::class, 'downloadCv'])->name('public.faculty.cv.download');
    Route::get('/faculty/{slug}/cv/view', [FacultyDirectoryController::class, 'viewCv'])->name('public.faculty.cv.view');
    Route::get('/departments', [DepartmentController::class, 'index'])->name('public.departments.index');
    Route::get('/departments/{slug}', [DepartmentController::class, 'show'])->name('public.departments.show');
    Route::get('/publications', [PublicationController::class, 'index'])->name('public.publications.index');

    // Authentication
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Password Reset
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'updatePassword'])->name('password.update');

    // Faculty Member Portal (authenticated)
    Route::middleware(['auth', 'role:faculty_member,super_admin,program_coordinator', 'faculty.profile'])->prefix('portal')->name('faculty.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile management
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/personal', [ProfileController::class, 'editPersonal'])->name('profile.personal');
        Route::put('/profile/personal', [ProfileController::class, 'updatePersonal'])->name('profile.personal.update');
        Route::get('/profile/academic', [ProfileController::class, 'editAcademic'])->name('profile.academic');
        Route::put('/profile/academic', [ProfileController::class, 'updateAcademic'])->name('profile.academic.update');
        Route::get('/profile/bio', [ProfileController::class, 'editBio'])->name('profile.bio');
        Route::put('/profile/bio', [ProfileController::class, 'updateBio'])->name('profile.bio.update');
        Route::get('/profile/cv/download', [ProfileController::class, 'downloadCv'])->name('profile.cv.download');
        Route::get('/profile/cv/view', [ProfileController::class, 'viewCv'])->name('profile.cv.view');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

        // Qualifications
        Route::resource('/qualifications', \App\Http\Controllers\Faculty\QualificationController::class)->except(['show'])->names('qualifications');

        // Employment History
        Route::resource('/employment', \App\Http\Controllers\Faculty\EmploymentHistoryController::class)->except(['show'])->names('employment');

        // Research Interests
        Route::get('/interests', [ProfileController::class, 'editInterests'])->name('interests');
        Route::put('/interests', [ProfileController::class, 'updateInterests'])->name('interests.update');

        // Identifiers
        Route::get('/identifiers', [ProfileController::class, 'editIdentifiers'])->name('identifiers');
        Route::post('/identifiers', [ProfileController::class, 'storeIdentifier'])->name('identifiers.store');
        Route::delete('/identifiers/{identifier}', [ProfileController::class, 'destroyIdentifier'])->name('identifiers.destroy');

        // Publications
        Route::resource('/publications', PublicationFacultyController::class)->names('publications');

        // Update requests redirected directly to dashboard
        Route::any('/requests{any?}', fn($locale) => redirect()->route('faculty.dashboard', ['locale' => $locale]))->where('any', '.*')->name('requests.index');

        // Profile preview
        Route::get('/preview', [ProfileController::class, 'preview'])->name('profile.preview');

        // Program Coordinator: Manage program faculty members
        Route::get('/coordinator/faculty', [ProgramCoordinatorFacultyController::class, 'index'])->name('coordinator.members');
        Route::post('/coordinator/faculty', [ProgramCoordinatorFacultyController::class, 'store'])->name('coordinator.members.store');
    });

    // Admin / Coordinator Portal
    Route::middleware(['auth', 'role:super_admin,program_coordinator'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Admin Account Credentials & Security Settings
        Route::get('/account', [AdminAccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AdminAccountController::class, 'updateProfile'])->name('account.profile.update');
        Route::put('/account/password', [AdminAccountController::class, 'updatePassword'])->name('account.password.update');
        Route::post('/account/faculty', [AdminAccountController::class, 'createFacultyProfile'])->name('account.faculty.create');
        Route::delete('/account/faculty', [AdminAccountController::class, 'destroyFacultyProfile'])->name('account.faculty.destroy');

        // Review workflow redirected directly to admin dashboard
        Route::any('/reviews{any?}', fn($locale) => redirect()->route('admin.dashboard', ['locale' => $locale]))->where('any', '.*')->name('reviews.index');

        // Faculty management
        Route::get('/faculty', [FacultyManagementController::class, 'index'])->name('faculty.index');
        Route::post('/faculty', [FacultyManagementController::class, 'store'])->name('faculty.store');
        Route::get('/faculty/{member}', [FacultyManagementController::class, 'show'])->name('faculty.show');
        Route::put('/faculty/{member}', [FacultyManagementController::class, 'update'])->name('faculty.update');
        Route::delete('/faculty/{member}', [FacultyManagementController::class, 'destroy'])->name('faculty.destroy');

        // Super Admin ONLY: Program Coordinators and Academic Structure
        Route::middleware(['role:super_admin'])->group(function () {
            // Program Coordinators Management
            Route::get('/coordinators', [ProgramCoordinatorController::class, 'index'])->name('coordinators.index');
            Route::post('/coordinators', [ProgramCoordinatorController::class, 'store'])->name('coordinators.store');
            Route::put('/coordinators/{department}', [ProgramCoordinatorController::class, 'update'])->name('coordinators.update');
            Route::delete('/coordinators/{department}', [ProgramCoordinatorController::class, 'destroy'])->name('coordinators.destroy');

            // Academic structure CRUD
            Route::get('/structure', [AcademicStructureController::class, 'index'])->name('structure.index');
            
            // Departments (Academic Programs) CRUD
            Route::post('/structure/department', [AcademicStructureController::class, 'storeDepartment'])->name('structure.department.store');
            Route::put('/structure/department/{id}', [AcademicStructureController::class, 'updateDepartment'])->name('structure.department.update');
            Route::delete('/structure/department/{id}', [AcademicStructureController::class, 'destroyDepartment'])->name('structure.department.destroy');
            Route::get('/structure/department/{id}', fn($locale) => redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'programs']));

            // Academic Ranks CRUD
            Route::post('/structure/rank', [AcademicStructureController::class, 'storeRank'])->name('structure.rank.store');
            Route::put('/structure/rank/{id}', [AcademicStructureController::class, 'updateRank'])->name('structure.rank.update');
            Route::delete('/structure/rank/{id}', [AcademicStructureController::class, 'destroyRank'])->name('structure.rank.destroy');
            Route::get('/structure/rank/{id}', fn($locale) => redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'ranks']));

            // Specializations CRUD
            Route::post('/structure/specialization', [AcademicStructureController::class, 'storeSpecialization'])->name('structure.specialization.store');
            Route::put('/structure/specialization/{id}', [AcademicStructureController::class, 'updateSpecialization'])->name('structure.specialization.update');
            Route::delete('/structure/specialization/{id}', [AcademicStructureController::class, 'destroySpecialization'])->name('structure.specialization.destroy');
            Route::get('/structure/specialization/{id}', fn($locale) => redirect()->route('admin.structure.index', ['locale' => $locale, 'tab' => 'specializations']));

            // Portal Appearance / Hero Media Settings
            Route::get('/site-settings', [SiteSettingController::class, 'index'])->name('site-settings.index');
            Route::post('/site-settings/hero-image', [SiteSettingController::class, 'updateHeroImage'])->name('site-settings.hero-image.update');
            Route::delete('/site-settings/hero-image/slide', [SiteSettingController::class, 'destroySlide'])->name('site-settings.hero-image.slide.destroy');
            Route::post('/site-settings/hero-image/move', [SiteSettingController::class, 'moveSlide'])->name('site-settings.hero-image.move');
            Route::delete('/site-settings/hero-image', [SiteSettingController::class, 'destroyHeroImage'])->name('site-settings.hero-image.destroy');
            Route::post('/site-settings/hero-image/restore', [SiteSettingController::class, 'restoreHeroImage'])->name('site-settings.hero-image.restore');
        });
    });
});
