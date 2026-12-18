<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AccountSecurityController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\PasswordResetController;
use App\Http\Controllers\Admin\Auth\TwoFactorChallengeController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VacancyController;
use Illuminate\Support\Facades\Route;

/*
| Administration routes (prefix /admin, name admin.*). Registered from bootstrap/app.php.
*/

Route::middleware('guest')->group(function (): void {
    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:admin-auth')->name('login.store');
    Route::get('two-factor', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('two-factor', [TwoFactorChallengeController::class, 'store'])->middleware('throttle:admin-auth')->name('two-factor.verify');
    Route::get('forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:admin-reset')->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:admin-reset')->name('password.update');
});

Route::middleware(['auth', 'admin.active'])->group(function (): void {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/', DashboardController::class)->middleware('can:dashboard.view')->name('dashboard');

    Route::resource('pages', PageController::class)->only(['index', 'edit', 'update'])->middleware('can:pages.manage');
    Route::resource('activities', ActivityController::class)->only(['index', 'edit', 'update'])->middleware('can:activities.manage');
    Route::resource('projects', ProjectController::class)->except('show')->middleware('can:projects.manage');
    Route::middleware('can:articles.manage')->group(function (): void {
        Route::post('articles/preview', [ArticleController::class, 'preview'])->name('articles.preview');
        Route::resource('articles', ArticleController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except(['show', 'create'])->parameters(['categories' => 'category']);
    });

    Route::resource('media', MediaController::class)->only(['index', 'store', 'update', 'destroy'])->middleware('can:media.manage');

    Route::prefix('enquiries')->name('enquiries.')->controller(EnquiryController::class)->group(function (): void {
        Route::get('/', 'index')->middleware('can:enquiries.view')->name('index');
        Route::get('export', 'export')->middleware(['can:enquiries.export', 'throttle:admin-sensitive'])->name('export');
        Route::get('{enquiry}', 'show')->middleware('can:enquiries.view')->name('show');
        Route::put('{enquiry}', 'update')->middleware('can:enquiries.manage')->name('update');
        Route::post('{enquiry}/notes', 'addNote')->middleware('can:enquiries.manage')->name('notes.store');
        Route::delete('{enquiry}', 'destroy')->middleware('can:enquiries.manage')->name('destroy');
    });

    Route::resource('vacancies', VacancyController::class)->except('show')->middleware('can:careers.manage');
    Route::prefix('applications')->name('applications.')->controller(ApplicationController::class)->group(function (): void {
        Route::get('/', 'index')->middleware('can:applications.view')->name('index');
        Route::get('{application}', 'show')->middleware('can:applications.view')->name('show');
        Route::get('{application}/cv', 'cv')->middleware(['can:applications.view', 'throttle:admin-sensitive'])->name('cv');
        Route::put('{application}', 'update')->middleware('can:applications.manage')->name('update');
        Route::delete('{application}', 'destroy')->middleware('can:applications.manage')->name('destroy');
    });

    Route::middleware('can:users.manage')->group(function (): void {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::delete('users/{user}/two-factor', [UserController::class, 'resetTwoFactor'])->name('users.two-factor.reset');
    });

    Route::get('audit', [AuditLogController::class, 'index'])->middleware('can:audit.view')->name('audit.index');

    Route::prefix('account')->name('account.')->controller(AccountSecurityController::class)->group(function (): void {
        Route::get('security', 'show')->name('security');
        Route::put('password', 'updatePassword')->middleware('throttle:admin-sensitive')->name('password');
        Route::post('two-factor', 'startTwoFactor')->name('two-factor.start');
        Route::post('two-factor/confirm', 'confirmTwoFactor')->middleware('throttle:admin-sensitive')->name('two-factor.confirm');
        Route::delete('two-factor', 'disableTwoFactor')->middleware('throttle:admin-sensitive')->name('two-factor.disable');
        Route::delete('sessions', 'destroyOtherSessions')->middleware('throttle:admin-sensitive')->name('sessions.destroy');
    });
});
