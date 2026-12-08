<?php

use Illuminate\Support\Facades\Route;
use Modules\Publisher\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\Publisher\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\Publisher\Http\Controllers\Auth\EmailVerificationNotificationController;
use Modules\Publisher\Http\Controllers\Auth\EmailVerificationPromptController;
use Modules\Publisher\Http\Controllers\Auth\NewPasswordController;
use Modules\Publisher\Http\Controllers\Auth\PasswordResetLinkController;
use Modules\Publisher\Http\Controllers\Auth\RegisteredAdminController;
use Modules\Publisher\Http\Controllers\Auth\VerifyEmailController;
use Modules\Publisher\Http\Controllers\BookController;
use Modules\Publisher\Http\Controllers\DashboardController;
use Modules\Publisher\Http\Controllers\ProfileController;
use Modules\Publisher\Http\Controllers\TicketController;

Route::prefix('publisher')
    ->name('publisher.')
    ->group(function () {

        Route::middleware(['guest:publisher'])
            ->group(function () {
                Route::get('/', function () {
                    return redirect()->route('publisher.dashboard');
                });

                Route::get('/register', [RegisteredAdminController::class, 'create'])
                    ->name('register');

                Route::post('/register', [RegisteredAdminController::class, 'store']);

                Route::get('/login', [AuthenticatedSessionController::class, 'create'])
                    ->name('login');

                Route::post('/login', [AuthenticatedSessionController::class, 'store']);

                Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
                    ->name('password.request');

                Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
                    ->name('password.email');

                Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
                    ->name('password.reset');

                Route::post('/reset-password', [NewPasswordController::class, 'store'])
                    ->name('password.update');
            });

        Route::middleware(['auth:publisher'])
            ->group(function () {
                Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
                    ->name('verification.notice');

                Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                    ->middleware(['signed:publisher', 'throttle:6,1'])
                    ->name('verification.verify');

                Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                    ->middleware(['throttle:6,1'])
                    ->name('verification.send');

                Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])
                    ->name('password.confirm');

                Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store']);

                Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
                    ->name('logout');
            });

        Route::middleware(['auth:publisher'])
            ->group(function () {
                Route::get('/dashboard', DashboardController::class)->name('dashboard');

                // Books
                Route::get('/books', [BookController::class, 'index'])->name('books.index');

                // Support Tickets
                Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
                Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
                Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
                Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
                Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
                Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
                Route::post('/tickets/{ticket}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');

                // Profile & Settings
                Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
                Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
                Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
            });
    });
