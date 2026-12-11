<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AssessmentAnalyticsController;
use App\Http\Controllers\Admin\CollegeController as AdminCollegeController;
use App\Http\Controllers\Admin\CollegeImportController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\PublicCollegeController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/colleges', [PublicCollegeController::class, 'index'])->name('colleges.index');
Route::get('/colleges/{college:slug}', [PublicCollegeController::class, 'show'])->name('colleges.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Student Portal Routes (AI Assessment Wizard routes will be added in the final AI step)
|--------------------------------------------------------------------------
*/
Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student'])
    ->group(function (): void {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [StudentProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('colleges', AdminCollegeController::class);
        Route::delete('/colleges/{college}/media/{media}', [AdminCollegeController::class, 'destroyMedia'])
            ->name('colleges.media.destroy');

        Route::get('/colleges-import', [CollegeImportController::class, 'index'])
            ->name('colleges-import.index');
        Route::get('/colleges-import/search', [CollegeImportController::class, 'search'])
            ->name('colleges-import.search');
        Route::post('/colleges-import/selected', [CollegeImportController::class, 'importSelected'])
            ->name('colleges-import.selected');
        Route::post('/colleges-import/state-chunk', [CollegeImportController::class, 'importStateChunk'])
            ->name('colleges-import.state-chunk');

        Route::get('/students', [StudentManagementController::class, 'index'])->name('students.index');
        Route::get('/students/{user}', [StudentManagementController::class, 'show'])->name('students.show');
        Route::patch('/students/{user}/toggle-status', [StudentManagementController::class, 'toggleStatus'])
            ->name('students.toggle-status');

        Route::get('/assessments', [AssessmentAnalyticsController::class, 'index'])->name('assessments.index');
    });
