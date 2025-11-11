<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Residents\ResidentIndex;
use App\Livewire\Residents\ResidentCreate;
use App\Livewire\Residents\ResidentEdit;
use App\Livewire\Barangays\BarangayIndex;
use App\Livewire\Towns\TownIndex;
use App\Livewire\Puroks\PurokIndex;
use App\Livewire\Users\UserIndex;
use App\Livewire\Certificates\CertificateIndex;
use App\Livewire\Certificates\CertificateCreate;
use App\Livewire\Profile\ProfileEdit;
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
    Route::get('/profile', ProfileEdit::class)->name('profile.edit');
});

// Logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Authenticated user access
Route::middleware(['auth'])->group(function () {
    Route::get('/residents', ResidentIndex::class)->name('residents.index');
    Route::get('/residents/create', ResidentCreate::class)->name('residents.create');
    Route::get('/residents/{resident}/edit', ResidentEdit::class)->name('residents.edit');

    Route::get('/certificates', CertificateIndex::class)->name('certificates.index');
    Route::get('/certificates/create', CertificateCreate::class)->name('certificates.create');

    Route::get('/activity-logs', function () {
        $logs = ActivityLog::with('user')->latest()->paginate(30);
        return view('activity_logs.index', compact('logs'));
    })->name('activity-logs.index');
});

// Admin & SSA routes
Route::middleware(['auth', 'role:System Super Admin,Admin'])->group(function () {
    Route::get('/towns', TownIndex::class)->name('towns.index');
    Route::get('/barangays', BarangayIndex::class)->name('barangays.index');
    Route::get('/puroks', PurokIndex::class)->name('puroks.index');
    Route::get('/users', UserIndex::class)->name('users.index');
});
