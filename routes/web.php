<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Responder\ResponderUserController;
use App\Http\Controllers\RegularUserController;
use App\Http\Controllers\AboutController;

/*
|--------------------------------------------------------------------------
| Export & My Reports (User-Specific)
|--------------------------------------------------------------------------
*/

// Export My Reports (Excel)
Route::get('/myreports/export', [IncidentReportController::class, 'exportExcel'])->name('myreports.export');

// My Reports page
Route::get('/myreports', [IncidentReportController::class, 'myReports'])->name('myreports');

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication test page
Route::get('/auth-test', function () {
    return view('auth.test');
})->name('auth.test');

// Debug routes (optional)
Route::get('/debug-users', function () {
    $users = \App\Models\User::all(['name', 'username', 'email', 'role']);
    return response()->json($users);
});
Route::get('/debug-role', fn() => view('debug-role'));

// Login & Register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

/*
|--------------------------------------------------------------------------
| Protected Routes (Role-Based)
|--------------------------------------------------------------------------
*/

// ✅ Regular User Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Incident Report (create + store)
    Route::get('/report', [IncidentReportController::class, 'create'])->name('incident.create');
    Route::post('/report', [IncidentReportController::class, 'store'])->name('incident.store');

    // ✅ Added alternate POST route for form with action="{{ route('report.store') }}"
    Route::post('/report/store', [IncidentReportController::class, 'store'])->name('report.store');

    // My Reports
    Route::get('/myreports', [IncidentReportController::class, 'myReports'])->name('myreports');

    // User selection
    Route::get('/user-selection', [RegularUserController::class, 'index'])->name('user-selection');
    Route::get('/user-reports/{userId}', [RegularUserController::class, 'userReports'])->name('user-reports');
});

// ✅ Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/reports', [IncidentReportController::class, 'index'])->name('admin.reports');

    // User Management
    Route::get('/admin/user-management', [UserManagementController::class, 'index'])->name('admin.user-management');
    Route::post('/admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit', [UserManagementController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [UserManagementController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');
});

// ✅ Responder Routes
Route::middleware(['auth', 'role:responder'])->group(function () {
    Route::get('/responder/dashboard', [DashboardController::class, 'responder'])->name('responder.dashboard');
    Route::get('/responder/user-selection', [ResponderUserController::class, 'index'])->name('responder.user-selection');
    Route::get('/responder/user-reports/{userId}', [ResponderUserController::class, 'userReports'])->name('responder.user-reports');
    Route::get('/responder/assign-incident/{userId}', [ResponderUserController::class, 'assignIncident'])->name('responder.assign-incident');
});

/*
|--------------------------------------------------------------------------
| About Page & Logout
|--------------------------------------------------------------------------
*/

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Add to web.php temporarily
Route::get('/debug-reports', function() {
    $allReports = \App\Models\IncidentReport::all();
    $userReports = \App\Models\IncidentReport::where('user_id', auth()->id())->get();
    
    return response()->json([
        'all_reports_count' => $allReports->count(),
        'user_reports_count' => $userReports->count(),
        'current_user_id' => auth()->id(),
        'all_reports' => $allReports,
        'user_reports' => $userReports
    ]);
})->middleware('auth');

Route::get('/debug-reports', function() {
    return response()->json([
        'logged_in' => auth()->check(),
        'user_id' => auth()->id(),
        'user_email' => auth()->user()->email ?? 'not logged in',
        'total_reports_in_db' => \App\Models\IncidentReport::count(),
        'user_reports_count' => \App\Models\IncidentReport::where('user_id', auth()->id())->count(),
        'all_reports' => \App\Models\IncidentReport::all(),
        'user_reports' => \App\Models\IncidentReport::where('user_id', auth()->id())->get(),
    ]);
})->middleware('auth');