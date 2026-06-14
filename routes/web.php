<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\BidController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');

// ─── Auth (user must be logged in and not banned) ────────────────────────────
Route::middleware(['auth', 'check.banned'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Auctions
    Route::get('/auctions/create', [AuctionController::class, 'create'])->name('auctions.create');
    Route::post('/auctions', [AuctionController::class, 'store'])->name('auctions.store');

    Route::get('/auctions/{auction:slug}/edit', [AuctionController::class, 'edit'])->name('auctions.edit');
    Route::put('/auctions/{auction:slug}', [AuctionController::class, 'update'])->name('auctions.update');
    Route::delete('/auctions/{auction:slug}', [AuctionController::class, 'destroy'])->name('auctions.destroy');

    Route::post('/auctions/{auction:slug}/watch', [AuctionController::class, 'toggleWatch'])->name('auctions.watch');

    // Bidding
    Route::post('/auctions/{auction}/bids', [BidController::class, 'store'])->name('auctions.bids.store');

    // User Dashboard
    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [UserDashboardController::class, 'index'])->name('index');
        Route::get('/my-auctions', [UserDashboardController::class, 'myAuctions'])->name('my-auctions');
        Route::get('/my-bids', [UserDashboardController::class, 'myBids'])->name('my-bids');
        Route::get('/won', [UserDashboardController::class, 'wonAuctions'])->name('won');
        Route::get('/watchlist', [UserDashboardController::class, 'watchlist'])->name('watchlist');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/count', [NotificationController::class, 'unreadCount'])->name('count');
    });
});

// ─── Public Auction Routes Using Slugs (KEEP THESE AFTER CREATE ROUTE) ──────
Route::get('/auctions/{auction:slug}/price', [AuctionController::class, 'currentPrice'])
    ->name('auctions.price');

Route::get('/auctions/{auction}/bids', [BidController::class, 'history'])
    ->name('auctions.bids.history');

Route::get('/auctions/{auction:slug}', [AuctionController::class, 'show'])
    ->name('auctions.show');

// ─── Admin ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/toggle-ban', [Admin\UserController::class, 'toggleBan'])->name('users.toggle-ban');
        Route::post('/users/{user}/change-role', [Admin\UserController::class, 'changeRole'])->name('users.change-role');
        Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

        // Auctions
        Route::get('/auctions', [Admin\AuctionController::class, 'index'])->name('auctions.index');
        Route::get('/auctions/{auction}', [Admin\AuctionController::class, 'show'])->name('auctions.show');
        Route::post('/auctions/{auction}/approve', [Admin\AuctionController::class, 'approve'])->name('auctions.approve');
        Route::post('/auctions/{auction}/reject', [Admin\AuctionController::class, 'reject'])->name('auctions.reject');
        Route::post('/auctions/{auction}/force-close', [Admin\AuctionController::class, 'forceClose'])->name('auctions.force-close');
        Route::delete('/auctions/{auction}', [Admin\AuctionController::class, 'destroy'])->name('auctions.destroy');

        // Categories
        Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Reports
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    });

require __DIR__.'/auth.php';