<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\TownController;
use App\Http\Controllers\PurokController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProfileController;
use App\Models\ActivityLog;

// Redirect home to login
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// Dashboard
Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile Settings
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Authenticated user access
Route::middleware(['auth'])->group(function () {
    Route::resource('residents', ResidentController::class)->except(['show', 'destroy']);
    Route::delete('/residents/{resident}', [ResidentController::class, 'archive'])->name('residents.archive');

    Route::resource('certificates', CertificateController::class)->only(['index', 'create', 'store']);

    Route::get('/activity-logs', function () {
        $logs = ActivityLog::with('user')->latest()->paginate(30);
        return view('activity_logs.index', compact('logs'));
    })->name('activity-logs.index');
});

// Admin & SSA routes
Route::middleware(['auth', 'role:System Super Admin,Admin'])->group(function () {
    Route::resource('towns', TownController::class)->except(['show', 'destroy']);
    Route::resource('barangays', BarangayController::class)->except(['show', 'destroy']);
    Route::resource('puroks', PurokController::class)->except(['show', 'destroy']);
    Route::resource('users', UserController::class)->except(['show', 'destroy']);
});
