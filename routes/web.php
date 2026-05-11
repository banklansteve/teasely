<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscoveryController;
use App\Http\Controllers\InAppNotificationController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserMediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/u/{slug}', [PublicProfileController::class, 'show'])->name('profile.public');
Route::get('/auth/google', function () {
    return back()->with('status', 'Google login will be connected in the next phase.');
})->name('auth.google');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding/save-step', [OnboardingController::class, 'saveStep'])->name('onboarding.save-step');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');

    Route::get('/matches', [MatchController::class, 'index'])->name('matches.index');

    Route::get('/discover', [DiscoveryController::class, 'index'])->name('discover.index');
    Route::get('/discover/matches/{match}', [DiscoveryController::class, 'show'])->name('discover.show');
    Route::post('/discover/matches/{match}/prompt', [DiscoveryController::class, 'storePrompt'])->name('discover.prompt');
    Route::post('/discover/matches/{match}/cards', [DiscoveryController::class, 'storeCards'])->name('discover.cards');
    Route::post('/discover/matches/{match}/quiz', [DiscoveryController::class, 'storeQuiz'])->name('discover.quiz');

    Route::get('/messages', [ConversationController::class, 'inbox'])->name('messages.index');
    Route::get('/messages/{conversation}', [ConversationController::class, 'show'])->name('messages.show');
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->name('conversations.messages.store');
    Route::patch('/chat-messages/{message}', [MessageController::class, 'update'])->name('chat-messages.update');
    Route::delete('/chat-messages/{message}', [MessageController::class, 'destroy'])->name('chat-messages.destroy');

    Route::post('/users/{user}/block', [BlockController::class, 'store'])->name('users.block');
    Route::delete('/users/{user}/block', [BlockController::class, 'destroy'])->name('users.unblock');
    Route::post('/users/{user}/report', [ReportController::class, 'store'])->name('users.report');
});

Route::middleware('auth')->group(function () {
    Route::prefix('in-app')->group(function () {
        Route::get('/notifications', [InAppNotificationController::class, 'index'])->name('in-app.notifications.index');
        Route::patch('/notifications/read-all', [InAppNotificationController::class, 'markAllRead'])->name('in-app.notifications.read-all');
        Route::patch('/notifications/{id}/read', [InAppNotificationController::class, 'markRead'])->name('in-app.notifications.read');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/privacy', [ProfileController::class, 'updatePrivacy'])->name('profile.privacy.update');
    Route::post('/profile/deactivate', [ProfileController::class, 'deactivate'])->name('profile.deactivate');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/media', [UserMediaController::class, 'store'])->name('media.store');
    Route::delete('/media/{media}', [UserMediaController::class, 'destroy'])->name('media.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::get('/resources/{slug}', [AdminResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/{slug}/{id}', [AdminResourceController::class, 'show'])->name('resources.show');
    Route::get('/resources/{slug}/{id}/edit', [AdminResourceController::class, 'edit'])->name('resources.edit');
    Route::patch('/resources/{slug}/{id}', [AdminResourceController::class, 'update'])->name('resources.update');
    Route::delete('/resources/{slug}/{id}', [AdminResourceController::class, 'destroy'])->name('resources.destroy');
});

require __DIR__.'/auth.php';
