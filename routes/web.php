<?php

use App\Http\Controllers\VerificationController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Public verification route (no auth required)
Route::get('/verify/{hash}', [VerificationController::class, 'verify'])->name('verify');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('dashboard', \App\Livewire\Dashboard::class)->name('dashboard');

    // Profile
    Route::view('profile', 'profile')->name('profile');

    // Archives (for all authenticated users)
    Route::prefix('archives')->name('archives.')->group(function () {
        Route::get('/', \App\Livewire\Archives\ArchiveList::class)->name('index');
        Route::get('/create', \App\Livewire\Archives\ArchiveCreate::class)->name('create');
        Route::get('/{archive}', \App\Livewire\Archives\ArchiveShow::class)->name('show');
        Route::get('/{archive}/edit', \App\Livewire\Archives\ArchiveEdit::class)->name('edit');
        Route::get('/{archive}/download', [App\Http\Controllers\ArchiveDownloadController::class, 'download'])->name('download');
        Route::get('/{archive}/preview', [App\Http\Controllers\ArchivePreviewController::class, 'preview'])->name('preview');
        Route::get('/{archive}/certificate', [App\Http\Controllers\ArchiveCertificateController::class, 'show'])->name('certificate');
    });

    // Admin-only routes
    Route::middleware(EnsureUserIsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/archives', \App\Livewire\Admin\AllArchives::class)->name('archives');
        Route::get('/categories', \App\Livewire\Admin\CategoryManagement::class)->name('categories');
        Route::get('/users', \App\Livewire\Admin\UserManagement::class)->name('users');
        Route::get('/logs', \App\Livewire\Admin\ActivityLogs::class)->name('logs');
    });
});

require __DIR__.'/auth.php';
