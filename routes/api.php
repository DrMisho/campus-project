<?php

use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\CollegeApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| EduVerity Sanctum API Routes (v1)
|--------------------------------------------------------------------------
| Note: AI Assessment API endpoints will be wired in the final AI step.
*/
Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'success' => true,
        'message' => 'EduVerity API v1 is healthy.',
        'data' => [
            'app' => config('app.name'),
            'version' => '1.0.0',
        ],
    ]))->name('health');

    // Auth Token Endpoints
    Route::prefix('auth')->name('auth.')->group(function (): void {
        Route::post('/register', [AuthApiController::class, 'register'])
            ->middleware('throttle:10,1')
            ->name('register');

        Route::post('/login', [AuthApiController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login');

        Route::post('/logout', [AuthApiController::class, 'logout'])
            ->middleware('auth:sanctum')
            ->name('logout');
    });

    // Public / Authenticated College Search & GeoTag API
    Route::get('/colleges', [CollegeApiController::class, 'index'])->name('colleges.index');
    Route::get('/colleges/{college:slug}', [CollegeApiController::class, 'show'])->name('colleges.show');
});
