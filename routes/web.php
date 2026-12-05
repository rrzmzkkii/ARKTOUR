
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\JoinTournamentController;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminTournamentController;
use App\Http\Controllers\Admin\AdminTeamController;
use App\Http\Controllers\Admin\AdminMatchController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminRevenueController;

// ==========================================
// PUBLIC
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/games/{game}', [HomeController::class, 'showGame'])
    ->name('games.show');

Route::get('/tournaments', [HomeController::class, 'tournaments'])
    ->name('tournaments.index');

Route::get('/tournaments/{tournament}', [HomeController::class, 'showTournament'])
    ->name('tournaments.show');


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});


// ==========================================
// CUSTOMER
// ==========================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Join Tournament
    Route::get('/tournaments/{tournament}/join', [
        JoinTournamentController::class,
        'show'
    ])->name('tournaments.join.form');

    Route::post('/tournaments/{tournament}/join', [
        JoinTournamentController::class,
        'store'
    ])->name('tournaments.join');

    // Payment
    Route::post('/registrations/{registration}/payment', [
        PaymentController::class,
        'create'
    ])->name('payments.create');

    Route::get('/payment/{payment}/checkout', [
        PaymentController::class,
        'checkout'
    ])->name('payments.checkout');

    Route::post('/payment/{payment}/process', [
        PaymentController::class,
        'process'
    ])->name('payments.process');

    Route::get('/payment/{payment}/success', [
        PaymentController::class,
        'success'
    ])->name('payments.success');

    // Notifications
    Route::get('/notifications', [
        NotificationController::class,
        'index'
    ])->name('notifications.index');

    Route::patch('/notifications/{notification}/read', [
        NotificationController::class,
        'markAsRead'
    ])->name('notifications.read');

    Route::patch('/notifications/read-all', [
        NotificationController::class,
        'markAllAsRead'
    ])->name('notifications.read-all');
});


// ==========================================
// ADMIN AUTHENTICATION & MANAGEMENT
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.store');


    // ADMIN PROTECTED ROUTES
    Route::middleware('admin')->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // Tournament Management
        Route::resource('tournaments', AdminTournamentController::class);

        // Team Management
        Route::resource('teams', AdminTeamController::class)->only([
            'index',
            'show',
        ]);

        // Match & Bracket
        // Match Schedule
        Route::get('/schedule', [AdminScheduleController::class, 'index'])
            ->name('schedule.index');

        Route::put('/schedule/{match}', [AdminScheduleController::class, 'update'])
            ->name('schedule.update');
        Route::get('/matches', [AdminMatchController::class, 'index'])
            ->name('matches.index');

        Route::get('/matches/{tournament}', [AdminMatchController::class, 'show'])
            ->name('matches.show');

        Route::post('/matches/{tournament}/shuffle', [AdminMatchController::class, 'shuffle'])
            ->name('matches.shuffle');

        Route::post('/matches/{tournament}/generate', [AdminMatchController::class, 'generate'])
            ->name('matches.generate');

        // Payment Center
        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        // Revenue Reports
        Route::get('/revenue', [AdminRevenueController::class, 'index'])
            ->name('revenue.index');

        // Admin Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');
    });
});
