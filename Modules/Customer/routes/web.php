<?php

use App\Http\Middleware\LoadTheme;
use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\Account\PasswordController;
use Modules\Customer\Http\Controllers\Account\ProfileController;
use Modules\Customer\Http\Controllers\AddressController;
use Modules\Customer\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\Customer\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\Customer\Http\Controllers\Auth\EmailVerificationNotificationController;
use Modules\Customer\Http\Controllers\Auth\EmailVerificationPromptController;
use Modules\Customer\Http\Controllers\Auth\NewPasswordController;
use Modules\Customer\Http\Controllers\Auth\PasswordResetLinkController;
use Modules\Customer\Http\Controllers\Auth\RegisteredCustomerController;
use Modules\Customer\Http\Controllers\Auth\VerifyEmailController;
use Modules\Customer\Http\Controllers\DashboardController;
use Modules\Customer\Http\Controllers\FeaturePageController;
use Modules\Customer\Http\Controllers\OrderController;
use Modules\Customer\Http\Controllers\ReviewController;
use Modules\Customer\Http\Controllers\WishlistController;


Route::prefix('customer')
    ->name('customer.')
    ->group(function () {

        Route::middleware(['guest:customer'])
            ->group(function () {
                Route::get('/', function () {
                    return redirect()->route('customer.dashboard');
                });

                Route::get('/register', [RegisteredCustomerController::class, 'create'])
                    ->name('register');

                Route::post('/register', [RegisteredCustomerController::class, 'store']);

                Route::get('/login', [AuthenticatedSessionController::class, 'create'])
                    ->name('login')->middleware(LoadTheme::class);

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

        Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');

        Route::middleware(['auth:customer'])
            ->group(function () {
                Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
                    ->name('verification.notice');

                Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                    ->middleware(['throttle:6,1'])
                    ->name('verification.send');

                Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])
                    ->name('password.confirm');

                Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store']);

                Route::match(['get', 'post'], '/logout', [AuthenticatedSessionController::class, 'destroy'])
                    ->name('logout');
            });

        // The argument to verified is the redirect route name, not a guard name.
        Route::middleware(['auth:customer', 'verified:customer.verification.notice'])
            ->group(function (): void {
                Route::get('/dashboard', DashboardController::class)->name('dashboard');

                Route::get('/account/profile', [ProfileController::class, 'edit'])
                    ->name('account.profile.edit');
                Route::put('/account/profile', [ProfileController::class, 'update'])
                    ->name('account.profile.update');

                Route::get('/account/password', [PasswordController::class, 'edit'])
                    ->name('account.password.edit');
                Route::put('/account/password', [PasswordController::class, 'update'])
                    ->middleware('throttle:6,1')
                    ->name('account.password.update');

                if (config('customer.features.orders', true)) {
                    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
                    Route::get('/orders/{orderPublicId}', [OrderController::class, 'show'])->name('orders.show');
                    Route::post('/orders/{orderPublicId}/cancel', [OrderController::class, 'cancel'])
                        ->middleware('throttle:6,1')
                        ->name('orders.cancel');
                }

                if (config('customer.features.addresses', false)) {
                    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
                    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
                    Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
                    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
                }

                if (config('customer.features.wishlist', false)) {
                    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
                    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])->name('wishlist.store');
                    Route::post('/wishlist/{product}/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
                    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
                }

                if (config('customer.features.reviews', false)) {
                    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
                    Route::post('/reviews/{product}', [ReviewController::class, 'store'])->name('reviews.store');
                    Route::delete('/reviews/{reviewPublicId}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
                }

                if (config('customer.features.ebook_library', false)) {
                    Route::get('/ebook-library', [FeaturePageController::class, 'ebookLibrary'])->name('ebook-library.index');
                }
                if (config('customer.features.lists', false)) {
                    Route::get('/lists', [FeaturePageController::class, 'lists'])->name('lists.index');
                }
                if (config('customer.features.bookshelf', false)) {
                    Route::get('/bookshelf', [FeaturePageController::class, 'bookshelf'])->name('bookshelf.index');
                }
                if (config('customer.features.interests', false)) {
                    Route::get('/interests', [FeaturePageController::class, 'interests'])->name('interests.index');
                }
                if (config('customer.features.wallet', false)) {
                    Route::get('/wallet', [\Modules\Customer\Http\Controllers\WalletController::class, 'index'])->name('wallet.index');
                    Route::post('/wallet/withdraw', [\Modules\Customer\Http\Controllers\WalletController::class, 'withdraw'])
                        ->middleware('throttle:5,1')
                        ->name('wallet.withdraw');
                }
                if (config('customer.features.points', false)) {
                    Route::get('/points', [\Modules\Customer\Http\Controllers\PointController::class, 'index'])->name('points.index');
                    Route::post('/points/withdraw', [\Modules\Customer\Http\Controllers\PointController::class, 'withdraw'])
                        ->middleware('throttle:5,1')
                        ->name('points.withdraw');
                }
                if (config('customer.features.following_authors', false)) {
                    Route::get('/following-authors', [\Modules\Customer\Http\Controllers\FollowingController::class, 'index'])->name('following-authors.index');
                    Route::post('/following-authors/unfollow-author/{author}', [\Modules\Customer\Http\Controllers\FollowingController::class, 'unfollowAuthor'])->name('following-authors.unfollow-author');
                    Route::post('/following-authors/unfollow-publisher/{publisher}', [\Modules\Customer\Http\Controllers\FollowingController::class, 'unfollowPublisher'])->name('following-authors.unfollow-publisher');
                }
                if (config('customer.features.courses', false)) {
                    Route::get('/courses', [FeaturePageController::class, 'courses'])->name('courses.index');
                }
                if (config('customer.features.vouchers', false)) {
                    Route::get('/vouchers', [FeaturePageController::class, 'vouchers'])->name('vouchers.index');
                }
                if (config('customer.features.saved_payment_methods', false)) {
                    Route::get('/payment-methods', [FeaturePageController::class, 'paymentMethods'])->name('payment-methods.index');
                }
            });
    });
