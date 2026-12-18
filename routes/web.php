<?php

declare(strict_types=1);

use App\Http\Controllers\Site\ActivityController;
use App\Http\Controllers\Site\CareersController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\InsightController;
use App\Http\Controllers\Site\LegalController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Controllers\Site\SeoController;
use Illuminate\Support\Facades\Route;

/*
| Public website
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/investments-and-development', [PageController::class, 'investments'])->name('investments');

Route::get('/business-activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/business-activities/{slug}', [ActivityController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('activities.show');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('projects.show');
Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/category/{category:slug}', [InsightController::class, 'index'])->name('insights.category');
Route::get('/insights/{slug}', [InsightController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('insights.show');
Route::get('/careers', [CareersController::class, 'index'])->name('careers.index');
Route::post('/careers/apply', [CareersController::class, 'apply'])->middleware('throttle:applications')->name('careers.apply');
Route::get('/careers/{slug}', [CareersController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('careers.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:enquiries')->name('contact.store');

Route::get('/legal/{slug}', [LegalController::class, 'show'])
    ->whereIn('slug', LegalController::slugs())
    ->name('legal.show');
