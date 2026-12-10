<?php

use App\Http\Controllers\Admin\PointRedemptionController as AdminPointRedemptionController;
use App\Http\Controllers\Admin\WasteSubmissionController as AdminWasteSubmissionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Peserta\PointRedemptionController;
use App\Http\Controllers\Peserta\WasteSubmissionController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user instanceof User && $user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('peserta.dashboard');
    })->name('dashboard');

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminWasteSubmissionController::class, 'dashboard'])->name('dashboard');
            Route::get('/submissions', [AdminWasteSubmissionController::class, 'index'])->name('submissions.index');
            Route::get('/submissions/{submission}', [AdminWasteSubmissionController::class, 'show'])->name('submissions.show');
            Route::patch('/submissions/{submission}', [AdminWasteSubmissionController::class, 'update'])->name('submissions.update');
            Route::post('/submissions/{submission}/approve', [AdminWasteSubmissionController::class, 'approve'])->name('submissions.approve');
            Route::post('/submissions/{submission}/reject', [AdminWasteSubmissionController::class, 'reject'])->name('submissions.reject');

            Route::get('/redemptions', [AdminPointRedemptionController::class, 'index'])->name('redemptions.index');
            Route::post('/redemptions/{redemption}/complete', [AdminPointRedemptionController::class, 'complete'])->name('redemptions.complete');
            Route::post('/redemptions/{redemption}/reject', [AdminPointRedemptionController::class, 'reject'])->name('redemptions.reject');
        });

    Route::prefix('peserta')
        ->name('peserta.')
        ->middleware('role:peserta')
        ->group(function () {
            Route::get('/dashboard', [WasteSubmissionController::class, 'dashboard'])->name('dashboard');
            Route::get('/submissions', [WasteSubmissionController::class, 'index'])->name('submissions.index');
            Route::get('/submissions/create', [WasteSubmissionController::class, 'create'])->name('submissions.create');
            Route::post('/submissions', [WasteSubmissionController::class, 'store'])->name('submissions.store');
            Route::get('/redemptions', [PointRedemptionController::class, 'index'])->name('redemptions.index');
            Route::post('/redemptions', [PointRedemptionController::class, 'store'])->name('redemptions.store');
        });
});
