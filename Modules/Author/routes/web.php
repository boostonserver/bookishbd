<?php

use Illuminate\Support\Facades\Route;
use Modules\Author\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\Author\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\Author\Http\Controllers\Auth\EmailVerificationNotificationController;
use Modules\Author\Http\Controllers\Auth\EmailVerificationPromptController;
use Modules\Author\Http\Controllers\Auth\NewPasswordController;
use Modules\Author\Http\Controllers\Auth\PasswordResetLinkController;
use Modules\Author\Http\Controllers\Auth\RegisteredAdminController;
use Modules\Author\Http\Controllers\Auth\VerifyEmailController;
use Modules\Author\Http\Controllers\BookController;
use Modules\Author\Http\Controllers\DashboardController;
use Modules\Author\Http\Controllers\ProfileController;

Route::prefix('author')
    ->name('author.')
    ->group(function () {

        Route::middleware(['guest:author'])
            ->group(function () {
                Route::get('/', function () {
                    return redirect()->route('author.dashboard');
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

        Route::middleware(['auth:author'])
            ->group(function () {
                Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
                    ->name('verification.notice');

                Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                    ->middleware(['signed:author', 'throttle:6,1'])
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

        Route::middleware(['auth:author'])
            ->group(function () {
                Route::get('/dashboard', DashboardController::class)->name('dashboard');

                // Books
                Route::get('/books', [BookController::class, 'index'])->name('books.index');

                // Profile & Settings
                Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
                Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
                Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
            });
    });
