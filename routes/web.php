<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Faculty\DashboardController;
use App\Http\Controllers\Faculty\ProfileController;
use App\Http\Controllers\Faculty\PublicationFacultyController;
use App\Http\Controllers\Faculty\UpdateRequestController;
use App\Http\Controllers\Public\DepartmentController;
use App\Http\Controllers\Public\FacultyDirectoryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PublicationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\FacultyManagementController;
use App\Http\Controllers\Admin\AcademicStructureController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes – Al Fajr Faculty & Researchers Portal
|--------------------------------------------------------------------------
*/

// Language Switch
Route::get('/language/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('language.switch');

// Default redirect to Arabic homepage
Route::get('/', function () {
    return redirect()->route('public.home', ['locale' => session('locale', 'ar')]);
});

// Default redirect to Arabic login
Route::get('/login', function () {
    return redirect()->route('login', ['locale' => session('locale', 'ar')]);
});

// ─── Bilingual Public Routes ───────────────────────────────────────────────
Route::prefix('{locale}')->whereIn('locale', ['ar', 'en'])->group(function () {

    // Public pages (no auth required)
    Route::get('/', [HomeController::class, 'index'])->name('public.home');
    Route::get('/faculty', [FacultyDirectoryController::class, 'index'])->name('public.faculty.index');
    Route::get('/faculty/{slug}', [FacultyDirectoryController::class, 'show'])->name('public.faculty.show');
    Route::get('/departments', [DepartmentController::class, 'index'])->name('public.departments.index');
    Route::get('/departments/{slug}', [DepartmentController::class, 'show'])->name('public.departments.show');
    Route::get('/publications', [PublicationController::class, 'index'])->name('public.publications.index');

    // Authentication
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Faculty Member Portal (authenticated)
    Route::middleware(['auth', 'role:faculty_member,faculty_affairs,department_manager,research_admin,super_admin'])->prefix('portal')->name('faculty.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile management
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/personal', [ProfileController::class, 'editPersonal'])->name('profile.personal');
        Route::put('/profile/personal', [ProfileController::class, 'updatePersonal'])->name('profile.personal.update');
        Route::get('/profile/academic', [ProfileController::class, 'editAcademic'])->name('profile.academic');
        Route::put('/profile/academic', [ProfileController::class, 'updateAcademic'])->name('profile.academic.update');
        Route::get('/profile/bio', [ProfileController::class, 'editBio'])->name('profile.bio');
        Route::put('/profile/bio', [ProfileController::class, 'updateBio'])->name('profile.bio.update');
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

        // Update requests
        Route::get('/requests', [UpdateRequestController::class, 'index'])->name('requests.index');
        Route::post('/requests', [UpdateRequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/{request}', [UpdateRequestController::class, 'show'])->name('requests.show');

        // Profile preview
        Route::get('/preview', [ProfileController::class, 'preview'])->name('profile.preview');
    });

    // Admin / Staff Portal
    Route::middleware(['auth', 'role:super_admin,faculty_affairs,department_manager,research_admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Review workflow
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('/reviews/{request}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::post('/reviews/{request}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
        Route::post('/reviews/{request}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');

        // Faculty management
        Route::get('/faculty', [FacultyManagementController::class, 'index'])->name('faculty.index');
        Route::get('/faculty/{member}', [FacultyManagementController::class, 'show'])->name('faculty.show');

        // Academic structure
        Route::get('/structure', [AcademicStructureController::class, 'index'])->name('structure.index');
    });
});
