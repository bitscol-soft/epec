<?php

use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SisterConcernController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\TrackController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\QuotationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */
// NOTE: /clear/cache and /migration web routes removed in redesign (security) — use artisan/SSH.
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/company-profile', [AboutController::class, 'profile'])->name('about.profile');
Route::get('/mission-vision-values', [AboutController::class, 'mission'])->name('about.mission');
Route::get('/message-from-md', [AboutController::class, 'md'])->name('about.md');
Route::get('/leadership-team', [AboutController::class, 'leadership'])->name('about.leadership');
Route::get('/board-of-directors', [AboutController::class, 'board'])->name('about.board');
Route::get('/awards-certifications', [AboutController::class, 'awards'])->name('about.awards');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('service.show');
Route::get('/track-rfq', [TrackController::class, 'index'])->name('track.index');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/sister-concern/{slug}', [SisterConcernController::class, 'show'])->name('concern.show');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/careers', [NewsController::class, 'careers'])->name('careers.index');
Route::post('/careers/apply', [NewsController::class, 'applyJob'])->middleware('throttle:10,1')->name('careers.apply');
Route::view('/tender-boq', 'frontend.tender')->name('tender.index');
Route::post('/book-visit', [ContactController::class, 'bookVisit'])->middleware('throttle:10,1')->name('contact.visit');
Route::post('/request-callback', [ContactController::class, 'callbackRequest'])->middleware('throttle:10,1')->name('contact.callback');
Route::post('/register-interest', [ContactController::class, 'registerInterest'])->middleware('throttle:10,1')->name('project.register-interest');
Route::get('/projects', [ProjectController::class, 'index'])->name('frontend.projects');
Route::get('/projects/{project:slug}', [ProjectController::class, 'showBySlug'])->name('frontend.project.showBySlug');
Route::get('/project-phase/{id}', [ProjectController::class, 'showByPhase'])->name('frontend.project.phase.correct');
Route::get('/get-quotation', [QuotationController::class, 'index'])->name('quotation.index');
Route::post('/get-quotation', [QuotationController::class, 'store'])->middleware('throttle:10,1')->name('quotation.store');
Route::post('/project/search', [ProjectController::class, 'search'])->name('frontend.search');
Route::get('/category/{id}', [ProjectController::class, 'showByCategory'])->name('frontend.project.category');
Route::get('/location/{id}', [ProjectController::class, 'showByLocation'])->name('frontend.project.location');
Route::get('/projeect-phase/{id}', [ProjectController::class, 'showByPhase'])->name('frontend.project.phase');
Route::get('/project-type/{id}', [ProjectController::class, 'showByType'])->name('frontend.project.type');
Route::get('/project-detail/{id}', [ProjectController::class, 'show'])->name('frontend.project.show');
Route::get('/sitemap',[App\Http\Controllers\Frontend\SeoController::class,'sitemap'])->name('sitemap');
Route::get('/sitemap.xml',[App\Http\Controllers\Frontend\SeoController::class,'sitemap'])->name('sitemap.xml');
require __DIR__ . '/auth.php';