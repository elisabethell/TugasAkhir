<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'landing'])->name('landing');
Route::get('/reviews/latest', [HomeController::class, 'latestReviews'])->name('reviews.latest');
Route::post('/reviews', [HomeController::class, 'storeReview'])->middleware('throttle:5,1')->name('reviews.store');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

Route::get('/rekomendasi-draft', [DraftController::class, 'draftRecommendation'])->name('draft.recommendation');
Route::get('/rekomendasi-draft-preview', [DraftController::class, 'draftRecommendationPreview'])->name('draft.recommendation.preview');
Route::get('/draft-recommendation', [DraftController::class, 'draftRecommendation'])->name('draft.analyzer');
Route::post('/api/analyze-draft', [DraftController::class, 'analyze'])->name('draft.analyze.api');
Route::match(['get', 'post'], '/api/recommend-map', [DraftController::class, 'recommendMap'])->name('api.recommend.map');

Route::get('/api/teams/{team}/dna', [DraftController::class, 'getTeamDraftDna'])->name('api.team.dna');
Route::get('/api/team-dna', [DraftController::class, 'getTeamDraftDna'])->name('api.team.dna.query');
Route::get('/api/teams/{team}/similar-matches', [DraftController::class, 'getSimilarMatches'])->name('api.team.similar');
Route::get('/api/similar-matches', [DraftController::class, 'getSimilarMatches'])->name('api.team.similar.query');

Route::redirect('/counter-picks', '/rekomendasi-draft', 301)->name('counter.picks');
Route::get('/heroes', [HeroController::class, 'index'])->name('heroes');
Route::get('/statistics', [StatisticsController::class, 'index'])->name('hero.statistics');
Route::get('/matches', [DatasetController::class, 'index'])->name('matches');

// Authentication & Access Request
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPasswordWithRecoveryKey'])->middleware('throttle:5,1')->name('password.recovery');
Route::redirect('/reset-password', '/forgot-password');
Route::post('/admin/request-access', [AuthController::class, 'requestAccess'])->middleware('throttle:5,1')->name('admin.request.access');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout.post');

// Admin Routes
Route::prefix('admin')->middleware([\App\Http\Middleware\AdminAuthMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/datasets/sync', [DatasetController::class, 'syncLiquipedia'])->name('admin.datasets.sync');
    Route::post('/datasets/seed-mockup', [DatasetController::class, 'seedMockup'])->name('admin.datasets.seed');
    Route::get('/heroes', [AdminController::class, 'heroes'])->name('admin.heroes');
    Route::post('/heroes/{id}/update', [AdminController::class, 'updateHero'])->name('admin.heroes.update');
    Route::get('/maps', [AdminController::class, 'maps'])->name('admin.maps');
    Route::post('/maps', [AdminController::class, 'storeMap'])->name('admin.maps.store');
    Route::patch('/maps/{mapPool}/toggle', [AdminController::class, 'toggleMap'])->name('admin.maps.toggle');
});

Route::get('/admin', function() {
    return redirect()->route('admin.dashboard');
});
Route::get('/datasets', function() {
    return redirect()->route('matches');
});