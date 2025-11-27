<?php
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ProgresslogController;
use App\Http\Controllers\WorkoutController;
use App\Http\Controllers\ScheduleController;


use Illuminate\Support\Facades\Auth;

//
// USER AUTH ROUTES
//
Route::prefix('user')->controller(UserAuthController::class)->group(function () {

    // Public Routes
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'register')->name('register.submit');

    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('user.login.submit');

    // Protected Routes
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', function () {
            return view('fitnessProject.user.dashboard');
        })->name('dashboard');

        Route::post('/logout', 'logout')->name('logout');
    });
});
//
// ADMIN AUTH ROUTES
//
Route::prefix('/admin')->group(function () {

    // Admin login
    Route::get('/login', [AdminAuthController::class, 'showAdminlogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'adminlogin'])->name('admin.login.submit');

    // Protected Admin Routes
    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Admin Logout
        Route::post('/logout', function () {
            Auth::logout();
            return redirect()->route('admin.login');
        })->name('admin.logout');
        
    });
});
Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('admin.dashboard');
        //workout
        Route::middleware(['auth','admin'])->prefix('admin')->group(function () {

    Route::get('/workouts', [WorkoutController::class, 'index'])
        ->name('admin.workouts.index');

    Route::post('/workouts', [WorkoutController::class, 'store'])
        ->name('admin.workouts.store');

    Route::put('/workouts/{id}', [WorkoutController::class, 'update'])
        ->name('admin.workouts.update');

    Route::delete('/workouts/{id}', [WorkoutController::class, 'destroy'])
    ->name('admin.workouts.destroy');
//progresslogs
     Route::get('/progress-logs', [ProgresslogController::class, 'index'])
            ->name('admin.progress.index');

     Route::post('/progresslogs', [ProgresslogController::class, 'store'])
            ->name('admin.progress.store');

     Route::put('/progresslogs/{id}', [ProgresslogController::class, 'update'])
            ->name('admin.progress.update');

     Route::delete('/progresslogs/{id}', [ProgresslogController::class, 'destroy'])
            ->name('admin.progress.destroy');
});

});
