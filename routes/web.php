<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserProfileController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Teacher\IepController;

Route::redirect('/', '/edutrack/login');

Route::prefix('edutrack')->group(function () {

    // Auth
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLogin')->name('login');
        Route::post('/login', 'login')->name('login.submit');
        Route::post('/logout', 'logout')->name('logout');
    });

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])
        ->name('password.forgot');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'findUser'])
        ->name('password.find');
    Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showReset'])
        ->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])
        ->name('password.update');

    // Account (all roles)
    Route::middleware('role:admin,teacher,parent')->group(function () {
        Route::get('/account', [AccountController::class, 'show'])->name('account.show');
        Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    });

    // Admin
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{role}/{id}', [UserProfileController::class, 'show'])->name('users.show');
        Route::get('/users/{role}/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{role}/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{role}/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::resource('classes', ClassController::class);
        Route::resource('students', StudentController::class);

        Route::post('/students/{student}/remarks', [StudentController::class, 'storeRemark'])
            ->name('students.remarks.store');
        Route::delete('/remarks/{remark}', [StudentController::class, 'destroyRemark'])
            ->name('remarks.destroy');
    });

    // Teacher
    Route::prefix('teacher')->name('teacher.')->middleware('role:teacher')->group(function () {
        Route::view('/dashboard', 'teacher.dashboard')->name('dashboard');

        Route::resource('students', StudentController::class);
        Route::post('/students/{student}/remarks', [StudentController::class, 'storeRemark'])
            ->name('students.remarks.store');
        Route::delete('/remarks/{remark}', [StudentController::class, 'destroyRemark'])
            ->name('remarks.destroy');

        Route::get('/iep/create', [IepController::class, 'create'])->name('iep.create');
        Route::post('/iep', [IepController::class, 'store'])->name('iep.store');
        Route::get('/iep/{iep}/edit', [IepController::class, 'edit'])->name('iep.edit');
        Route::put('/iep/{iep}', [IepController::class, 'update'])->name('iep.update');
        Route::delete('/iep/{iep}', [IepController::class, 'destroy'])->name('iep.destroy');
        Route::get('/parents/{parent}', [StudentController::class, 'showParent'])
            ->name('parent.show');
            
        Route::get('/progress', [ProgressController::class, 'index'])->name('progress.index');
        Route::get('/iep/{iep}/progress/create', [ProgressController::class, 'create'])
            ->name('progress.create');
        Route::post('/iep/{iep}/progress', [ProgressController::class, 'store'])
            ->name('progress.store');
        Route::get('/progress/{progress}/edit', [ProgressController::class, 'edit'])
            ->name('progress.edit');
        Route::put('/progress/{progress}', [ProgressController::class, 'update'])
            ->name('progress.update');
        Route::delete('/progress/{progress}', [ProgressController::class, 'destroy'])
            ->name('progress.destroy');

        Route::get('/reports/{student}', [ReportController::class, 'preview'])
            ->name('reports.preview');
        Route::get('/reports/{student}/pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.pdf');
    });

    // Parent
    Route::prefix('parent')->name('parent.')->middleware('role:parent')->group(function () {
        Route::get('/dashboard', [ProgressController::class, 'parentDashboard'])->name('dashboard');
        Route::get('/progress', [ProgressController::class, 'parentIndex'])->name('progress.index');

        // Parent views own child profile — named 'parent.student.show' (singular, no s)
        Route::get('/student/{student}', [StudentController::class, 'show'])
            ->name('student.show');
    });
});
