<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\HeroController;
use App\Http\Controllers\Public\BuildController;
use App\Http\Controllers\Public\TierListController;
use App\Http\Controllers\Public\PatchNoteController;
use App\Http\Controllers\Ajax\BuildLikeController;
use App\Http\Controllers\Ajax\BuildCommentController;
use App\Http\Controllers\Ajax\HeroVoteController;
use App\Http\Controllers\Ajax\SearchController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\ItemController as AdminItemController;
use App\Http\Controllers\Admin\ArcanaController as AdminArcanaController;
use App\Http\Controllers\Admin\BattleSpellController as AdminBattleSpellController;
use App\Http\Controllers\Admin\TierListController as AdminTierListController;
use App\Http\Controllers\Admin\PatchNoteController as AdminPatchNoteController;
use App\Http\Controllers\Admin\BuildModerationController as AdminBuildModerationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/heroes', [HeroController::class, 'index'])->name('heroes.index');
Route::get('/heroes/{slug}', [HeroController::class, 'show'])->name('heroes.show');
Route::get('/builds', [BuildController::class, 'index'])->name('builds.index');
Route::get('/tierlist', [TierListController::class, 'index'])->name('tierlist.index');
Route::get('/tierlist/{id}', [TierListController::class, 'show'])->name('tierlist.show');
Route::get('/patch-notes', [PatchNoteController::class, 'index'])->name('patch-notes.index');
Route::get('/patch-notes/{version}', [PatchNoteController::class, 'show'])->name('patch-notes.show');

// AJAX Endpoints
Route::post('/ajax/builds/{id}/view', [BuildController::class, 'incrementView'])->name('ajax.builds.view');
Route::get('/ajax/heroes/search', [SearchController::class, 'searchHeroes'])->name('ajax.heroes.search');
Route::get('/ajax/items/search', [SearchController::class, 'searchItems'])->name('ajax.items.search');
Route::get('/ajax/builds/{id}/comments', [BuildCommentController::class, 'index'])->name('ajax.builds.comments.index');

// Auth Required Routes
Route::middleware('auth')->group(function () {
    // Dashboard & Profile
    Route::get('/dashboard', [BuildController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Build CRUD for user
    Route::get('/builds/create', [BuildController::class, 'create'])->name('builds.create');
    Route::post('/builds', [BuildController::class, 'store'])->name('builds.store');
    
    Route::middleware('build.owner')->group(function () {
        Route::get('/builds/{slug}/edit', [BuildController::class, 'edit'])->name('builds.edit');
        Route::put('/builds/{slug}', [BuildController::class, 'update'])->name('builds.update');
        Route::delete('/builds/{slug}', [BuildController::class, 'destroy'])->name('builds.destroy');
    });

    // Authenticated AJAX Endpoints
    Route::post('/ajax/builds/{id}/like', [BuildLikeController::class, 'toggleLike'])->name('ajax.builds.like');
    Route::post('/ajax/builds/{id}/comment', [BuildCommentController::class, 'store'])->name('ajax.builds.comment.store');
    Route::post('/ajax/heroes/{id}/vote', [HeroVoteController::class, 'vote'])->name('ajax.heroes.vote');
});

Route::get('/builds/{slug}', [BuildController::class, 'show'])->name('builds.show');

// Admin & Editor Routes
Route::middleware(['auth', 'role:admin|editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUDs
    Route::resource('heroes', AdminHeroController::class);
    Route::resource('items', AdminItemController::class);
    Route::resource('arcanas', AdminArcanaController::class);
    Route::resource('battle-spells', AdminBattleSpellController::class);
    Route::resource('tierlists', AdminTierListController::class);
    Route::resource('patch-notes', AdminPatchNoteController::class);

    // AJAX Drag & Drop Tier List Auto-Save
    Route::post('/tierlists/{id}/arrange', [AdminTierListController::class, 'arrange'])->name('tierlists.arrange');

    // Admin-Only Routes
    Route::middleware('role:admin')->group(function () {
        // Build Moderation
        Route::get('/builds', [AdminBuildModerationController::class, 'index'])->name('builds.index');
        Route::patch('/builds/{id}/approve', [AdminBuildModerationController::class, 'approve'])->name('builds.approve');
        Route::patch('/builds/{id}/reject', [AdminBuildModerationController::class, 'reject'])->name('builds.reject');
        Route::delete('/builds/{id}', [AdminBuildModerationController::class, 'destroy'])->name('builds.destroy');

        // User Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{id}/update-role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
    });
});

require __DIR__.'/auth.php';
