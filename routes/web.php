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
use Illuminate\Support\Facades\Auth;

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

// Debug route to check users
Route::get('/debug-users', function () {
    $users = \App\Models\User::all(['name', 'username', 'email', 'role']);
    return response()->json($users);
});

// Debug role page
Route::get('/debug-role', function () {
    return view('debug-role');
});

// Login page + process
// Login page + process
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');



// ✅ Register page + process
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

/*
|--------------------------------------------------------------------------
| Protected Routes (Role-Based)
|--------------------------------------------------------------------------
*/

// ✅ User routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Incident report
    Route::get('/report', [IncidentReportController::class, 'create'])->name('incident.create');
    Route::post('/report', [IncidentReportController::class, 'store'])->name('incident.store');

// My reports
    Route::get('/myreports', [ReportController::class, 'myReports'])->name('myreports');

// User selection
    Route::get('/user-selection', [RegularUserController::class, 'index'])->name('user-selection');
    Route::get('/user-reports/{userId}', [RegularUserController::class, 'userReports'])->name('user-reports');
});

// ✅ Admin-only routes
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

// ✅ Responder-only routes
Route::middleware(['auth', 'role:responder'])->group(function () {
    Route::get('/responder/dashboard', [DashboardController::class, 'responder'])->name('responder.dashboard');
    
    // User Selection
    Route::get('/responder/user-selection', [ResponderUserController::class, 'index'])->name('responder.user-selection');
    Route::get('/responder/user-reports/{userId}', [ResponderUserController::class, 'userReports'])->name('responder.user-reports');
    Route::get('/responder/assign-incident/{userId}', [ResponderUserController::class, 'assignIncident'])->name('responder.assign-incident');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
