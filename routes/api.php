<?php

use App\Http\Controllers\Api\V1\AcademicStructureApiController;
use App\Http\Controllers\Api\V1\FacultyApiController;
use App\Http\Controllers\Api\V1\PublicationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Al Fajr Faculty & Researchers Portal
|--------------------------------------------------------------------------
| Designed for future integrations:
| - College Main Website (fajr.edu.sd)
| - Digital Repository (DSpace)
| - Scientific Journal (SJHS)
*/

Route::prefix('v1')->group(function () {
    // Health & System Info
    Route::get('/health', function () {
        return response()->json([
            'status' => 'healthy',
            'portal' => 'Al Fajr Faculty & Researchers Portal',
            'college' => 'Al Fajr College of Science and Technology',
            'version' => '1.0.0',
            'timestamp' => now()->toIso8601String(),
        ]);
    });

    // Public API endpoints
    Route::get('/colleges', [AcademicStructureApiController::class, 'colleges']);
    Route::get('/departments', [AcademicStructureApiController::class, 'departments']);
    Route::get('/ranks', [AcademicStructureApiController::class, 'ranks']);
    Route::get('/faculty', [FacultyApiController::class, 'index']);
    Route::get('/faculty/{slug}', [FacultyApiController::class, 'show']);
    Route::get('/publications', [PublicationApiController::class, 'index']);
    Route::get('/stats', [AcademicStructureApiController::class, 'stats']);

    // Authenticated API endpoints (Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (Request $request) {
            return $request->user();
        });
    });
});
