<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Founder\DashboardController as FounderDashboardController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\TeamLeaderController;
use App\Http\Controllers\Staff\LeaderProjectController;

// Untuk tamu (belum login)
Route::get('/', function () {
    return redirect()->route('login');
})->middleware('guest');

// Login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // 🔹 Redirect otomatis ke dashboard berdasarkan role
    Route::get('/dashboard', function () {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'founder':
                return redirect()->route('founder.dashboard');
            case 'manager':
                return redirect()->route('manager.dashboard');
            case 'staff':
                return redirect()->route('staff.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali.');
        }
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/project/create', [ProjectController::class, 'create'])->name('admin.project.create');
        Route::post('/project', [ProjectController::class, 'store'])->name('admin.project.store');
        Route::get('/project/{id}', [ProjectController::class, 'showProject'])->name('admin.project.show');

        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('admin.reports.export');
        Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])->name('admin.reports.exportPdf');
    });

    /*
    |--------------------------------------------------------------------------
    | FOUNDER
    |--------------------------------------------------------------------------
    */
    Route::prefix('founder')->group(function () {
        Route::get('/dashboard', [FounderDashboardController::class, 'index'])->name('founder.dashboard');
        Route::get('/users', [UserController::class, 'index'])->name('founder.users.index');

        Route::get('/project/create', [ProjectController::class, 'create'])->name('founder.project.create');
        Route::post('/project', [ProjectController::class, 'store'])->name('founder.project.store');
        Route::get('/project/{id}', [ProjectController::class, 'showProject'])->name('founder.project.show');

        Route::get('/report', [ReportController::class, 'index'])->name('founder.report.index');
        Route::get('/report/export', [ReportController::class, 'export'])->name('founder.report.export');
        Route::get('/report/export-pdf', [ReportController::class, 'exportPdf'])->name('founder.report.exportPdf');
    });

    /*
    |--------------------------------------------------------------------------
    | MANAGER
    |--------------------------------------------------------------------------
    */
    Route::prefix('manager')->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
        Route::get('/project/{id}', [ProjectController::class, 'showProject'])->name('manager.project.show');

        // ✅ PERBAIKAN: Routes TeamController yang lengkap
        Route::get('/team', [TeamController::class, 'index'])->name('manager.team.index');
        Route::get('/team/create', [TeamController::class, 'create'])->name('manager.team.create');
        Route::post('/team', [TeamController::class, 'store'])->name('manager.team.store');
        Route::get('/team/{team}', [TeamController::class, 'show'])->name('manager.team.show');
        Route::get('/team/{team}/edit', [TeamController::class, 'edit'])->name('manager.team.edit');
        Route::put('/team/{team}', [TeamController::class, 'update'])->name('manager.team.update');
        Route::delete('/team/{team}', [TeamController::class, 'destroy'])->name('manager.team.destroy');

        // Task routes
        Route::get('/task', [TaskController::class, 'index'])->name('manager.task.index');
        Route::get('/task/validate/{team_member}', [TaskController::class, 'showValidationPage'])->name('manager.task.validate.page');
        Route::patch('/task/progress/{progress}/validate', [TaskController::class, 'validateProgress'])->name('manager.task.validate.progress');
        Route::patch('/task/validate-all/{team_member}', [TaskController::class, 'validateAllProgress'])->name('manager.task.validate.all');

        Route::get('report', [\App\Http\Controllers\Manager\ReportController::class, 'index'])->name('manager.report.index');
        Route::get('report/export-pdf', [\App\Http\Controllers\Manager\ReportController::class, 'exportPdf'])->name('manager.report.exportPdf');
        Route::get('report/export-excel', [\App\Http\Controllers\Manager\ReportController::class, 'exportExcel'])->name('manager.report.exportExcel');
    });

    /*------------------ KETUA TIM ------------------*/
    Route::prefix('leader')->middleware('auth')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
        Route::post('/team/{id}/jobdesk', [TeamLeaderController::class, 'assignJobdesk'])->name('leader.jobdesk.assign');
    });

    /*
    |--------------------------------------------------------------------------
    | STAFF
    |--------------------------------------------------------------------------
    */
    Route::prefix('staff')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('staff.dashboard');
        Route::get('/project/{id}', [ProjectController::class, 'showProject'])->name('staff.project.show');
        Route::get('/progress/create', [ProgressController::class, 'create'])->name('staff.progress.create');
        Route::post('/progress', [ProgressController::class, 'store'])->name('staff.progress.store');

        Route::get('/tasks', [App\Http\Controllers\MemberTaskController::class, 'index'])->name('staff.task.index');

        Route::get('/leader/project/{project}', [\App\Http\Controllers\Staff\LeaderProjectController::class, 'show'])
            ->name('leader.project.show');
        Route::post('/leader/project/{project}/assign-job', [\App\Http\Controllers\Staff\LeaderProjectController::class, 'assignJob'])
            ->name('leader.project.assignJob');
        Route::get('/project/{project}/progress', [App\Http\Controllers\Staff\LeaderProjectController::class, 'progress'])
            ->name('leader.project.progress');
        
    });

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';