<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\Http\Controllers\AdminController;
use Modules\Admin\Http\Controllers\AdsPopupController;
use Modules\Admin\Http\Controllers\AppearanceController;
use Modules\Admin\Http\Controllers\Auth\AuthenticatedSessionController;
use Modules\Admin\Http\Controllers\Auth\ConfirmablePasswordController;
use Modules\Admin\Http\Controllers\Auth\EmailVerificationNotificationController;
use Modules\Admin\Http\Controllers\Auth\EmailVerificationPromptController;
use Modules\Admin\Http\Controllers\Auth\NewPasswordController;
use Modules\Admin\Http\Controllers\Auth\PasswordResetLinkController;
use Modules\Admin\Http\Controllers\Auth\RegisteredAdminController;
use Modules\Admin\Http\Controllers\Auth\VerifyEmailController;
use Modules\Admin\Http\Controllers\AuthorController;
use Modules\Admin\Http\Controllers\CategoryController;
use Modules\Admin\Http\Controllers\CouponController;
use Modules\Admin\Http\Controllers\CustomerController;
use Modules\Admin\Http\Controllers\DashboardController;
use Modules\Admin\Http\Controllers\DeliveryRateController;
use Modules\Admin\Http\Controllers\DocumentationController;
use Modules\Admin\Http\Controllers\MaintenanceController;
use Modules\Admin\Http\Controllers\MediaController;
use Modules\Admin\Http\Controllers\MenuController;
use Modules\Admin\Http\Controllers\OfferController;
use Modules\Admin\Http\Controllers\OrderController;
use Modules\Admin\Http\Controllers\PageController;
use Modules\Admin\Http\Controllers\PaymentGatewayController;
use Modules\Admin\Http\Controllers\PointController;
use Modules\Admin\Http\Controllers\ProductController;
use Modules\Admin\Http\Controllers\ProfileController;
use Modules\Admin\Http\Controllers\PublisherController;
use Modules\Admin\Http\Controllers\ReviewController;
use Modules\Admin\Http\Controllers\RoleController;
use Modules\Admin\Http\Controllers\SeoController;
use Modules\Admin\Http\Controllers\SettingController;
use Modules\Admin\Http\Controllers\SliderController;
use Modules\Admin\Http\Controllers\TicketController;
use Modules\Admin\Http\Controllers\TranslatorController;
use Modules\Admin\Http\Controllers\WalletWithdrawalController;



Route::prefix('admin')
    ->name('admin.')
    ->middleware([\App\Http\Middleware\SetAdminGuard::class])
    ->group(function () {

        Route::middleware(['guest:admin'])
            ->group(function () {
                Route::get('/', function () {
                    return redirect()->route('admin.dashboard');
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

        Route::middleware(['auth:admin'])
            ->group(function () {
                Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])
                    ->name('verification.notice');

                Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                    ->middleware(['signed:admin', 'throttle:6,1'])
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

        Route::middleware(['auth:admin', 'verified:admin'])
            ->group(function () {
                Route::get('/dashboard', DashboardController::class)->name('dashboard');

                // OFFERS
                Route::controller(DocumentationController::class)
                    ->prefix('documentations')
                    ->name('documentations.')
                    ->group(function (): void {
                    Route::get('/', 'index')->name('index');

                    Route::get('/{documentation:slug}', 'show')
                        ->name('show');
                });

                // DELIVERY CHARGE MANAGEMENT
                Route::controller(DeliveryRateController::class)
                    ->prefix('delivery-rates')
                    ->name('delivery-rates.')
                    ->group(function (): void {
                        Route::get('/', 'index')->middleware('can:delivery-charge.view')->name('index');
                        Route::post('/update-mode', 'updateMode')->middleware('can:delivery-charge.update')->name('update-mode');
                        Route::post('/update-sub-areas', 'updateSubAreas')->middleware('can:delivery-charge.update')->name('update-sub-areas');
                        Route::get('/create', 'create')->middleware('can:delivery-charge.create')->name('create');
                        Route::post('/', 'store')->middleware('can:delivery-charge.create')->name('store');
                        Route::post('/reset-defaults', 'resetDefaults')->middleware('can:delivery-charge.create')->name('reset-defaults');
                        Route::get('/{deliveryRate}/edit', 'edit')->middleware('can:delivery-charge.update')->name('edit');
                        Route::put('/{deliveryRate}', 'update')->middleware('can:delivery-charge.update')->name('update');
                        Route::patch('/{deliveryRate}/toggle-status', 'toggleStatus')->middleware('can:delivery-charge.update')->name('toggle-status');
                        Route::delete('/{deliveryRate}', 'destroy')->middleware('can:delivery-charge.delete')->name('destroy');
                    });

                // MANAGE SETTING
                Route::controller(SettingController::class)
                    ->prefix('settings')
                    ->name('settings.')
                    ->group(function (): void {
                    Route::get('/', 'index')
                        ->middleware('can:setting.view')
                        ->name('index');

                    Route::put('/', 'update')
                        ->middleware('can:setting.update')
                        ->name('update');

                    Route::match(['post', 'put'], '/test-mail', 'testMail')
                        ->middleware('can:setting.update')
                        ->name('test-mail');
                });

                // SEO & WEBMASTER SUITE
                Route::controller(SeoController::class)
                    ->prefix('seo')
                    ->name('seo.')
                    ->group(function (): void {
                        Route::get('/', 'index')
                            ->middleware('can:setting.view')
                            ->name('index');

                        Route::post('/', 'update')
                            ->middleware('can:setting.update')
                            ->name('update');
                    });

                // ADMIN PROFILE
                Route::controller(ProfileController::class)
                    ->prefix('profile')
                    ->name('profile.')
                    ->group(function (): void {
                        Route::get('/', 'index')->name('index');
                        Route::put('/', 'update')->name('update');
                        Route::put('/password', 'updatePassword')->name('password.update');
                        Route::delete('/avatar', 'removeAvatar')->name('avatar.remove');
                    });

                // MANAGE ADMINS
                Route::resource('admins', AdminController::class);
                Route::controller(AdminController::class)
                    ->prefix('admins')
                    ->name('admins.')
                    ->group(function () {
                        Route::get('/{admin}/permissions', 'permissions')
                            ->name('permissions');

                        Route::post('/update/{admin}/permissions', 'updatePermissions')
                            ->name('update.permissions');

                        Route::post('/restore/{id}', 'restore')
                            ->withTrashed()
                            ->name('restore');

                        Route::delete('/force-delete/{id}', 'forceDelete')
                            ->withTrashed()
                            ->name('force-delete');
                    });


                // CUSTOMERS
                Route::post('customers/bulk-action', [CustomerController::class, 'bulkAction'])
                    ->name('customers.bulk-action');
                Route::resource('customers', CustomerController::class);
                Route::controller(CustomerController::class)
                    ->prefix('customers')
                    ->name('customers.')
                    ->group(function () {
                        Route::get('/{customer}/login-as', 'impersonate')
                            ->name('impersonate');

                        Route::patch('/{customer}/toggle-status', 'toggleStatus')
                            ->name('toggle-status');

                        Route::patch('/{customer}/toggle-verify', 'toggleVerify')
                            ->name('toggle-verify');

                        Route::post('/restore/{id}', 'restore')
                            ->withTrashed()
                            ->name('restore');

                        Route::delete('/force-delete/{id}', 'forceDelete')
                            ->withTrashed()
                            ->name('force-delete');
                    });


                // AUTHORS
                Route::post('authors/bulk-action', [AuthorController::class, 'bulkAction'])
                    ->name('authors.bulk-action');
                Route::post('authors/quick-store', [AuthorController::class, 'quickStore'])
                    ->name('authors.quick-store');
                Route::resource('authors', AuthorController::class);
                Route::controller(AuthorController::class)
                    ->prefix('authors')
                    ->name('authors.')
                    ->group(function () {
                        Route::get('/{author}/login-as', 'impersonate')
                            ->name('impersonate');

                        Route::patch('/{author}/toggle-status', 'toggleStatus')
                            ->name('toggle-status');

                        Route::patch('/{author}/toggle-verify', 'toggleVerify')
                            ->name('toggle-verify');

                        Route::post('/restore/{id}', 'restore')
                            ->withTrashed()
                            ->name('restore');

                        Route::delete('/force-delete/{id}', 'forceDelete')
                            ->withTrashed()
                            ->name('force-delete');
                    });


                // PUBLISHERS
                Route::post('publishers/bulk-action', [PublisherController::class, 'bulkAction'])
                    ->name('publishers.bulk-action');
                Route::post('publishers/quick-store', [PublisherController::class, 'quickStore'])
                    ->name('publishers.quick-store');
                Route::resource('publishers', PublisherController::class);
                Route::controller(PublisherController::class)
                    ->prefix('publishers')
                    ->name('publishers.')
                    ->group(function () {
                        Route::get('/{publisher}/login-as', 'impersonate')
                            ->name('impersonate');

                        Route::patch('/{publisher}/toggle-status', 'toggleStatus')
                            ->name('toggle-status');

                        Route::patch('/{publisher}/toggle-verify', 'toggleVerify')
                            ->name('toggle-verify');

                        Route::post('/restore/{id}', 'restore')
                            ->withTrashed()
                            ->name('restore');

                        Route::delete('/force-delete/{id}', 'forceDelete')
                            ->withTrashed()
                            ->name('force-delete');
                    });

                // TRANSLATORS
                Route::post('translators/quick-store', [TranslatorController::class, 'quickStore'])
                    ->name('translators.quick-store');
                Route::resource('translators', TranslatorController::class);
                Route::controller(TranslatorController::class)
                    ->prefix('translators')
                    ->name('translators.')
                    ->group(function () {
                        Route::patch('/{translator}/toggle-status', 'toggleStatus')
                            ->name('toggle-status');

                        Route::patch('/{translator}/toggle-verify', 'toggleVerify')
                            ->name('toggle-verify');

                        Route::post('/restore/{id}', 'restore')
                            ->withTrashed()
                            ->name('restore');

                        Route::delete('/force-delete/{id}', 'forceDelete')
                            ->withTrashed()
                            ->name('force-delete');
                    });


                // ROLES PERMISSIONS
                // Route::controller(PermissionController::class)
                //     ->prefix('roles')
                //     ->name('roles.permissions.')
                //     ->group(function () {
        
                //         Route::get('{role}/permissions', 'index')->name('index');
                //         Route::put('{role}/permissions', 'update')->name('update');
                //     });
        
                Route::resource('media', MediaController::class)
                    ->parameters(['media' => 'media'])
                    ->except(['create', 'edit']);
                Route::resource('sliders', SliderController::class);
                Route::resource('pages', PageController::class);
                Route::resource('roles', RoleController::class);

                Route::post('categories/quick-store', [CategoryController::class, 'quickStore'])
                    ->name('categories.quick-store');
                Route::resource('categories', CategoryController::class)
                    ->except('show');

                Route::post('products/bulk-action', [ProductController::class, 'bulkAction'])
                    ->name('products.bulk-action');
                Route::patch('products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])
                    ->name('products.toggle-featured');
                Route::resource('products', ProductController::class)->except('show');

                Route::get('offers/product-options', [OfferController::class, 'productOptions'])
                    ->name('offers.product-options');
                Route::post('offers/bulk-action', [OfferController::class, 'bulkAction'])
                    ->name('offers.bulk-action');
                Route::resource('offers', OfferController::class)->except('show');

                // COUPONS MANAGEMENT
                Route::get('coupons/product-options', [CouponController::class, 'productOptions'])
                    ->name('coupons.product-options');
                Route::get('coupons/customer-options', [CouponController::class, 'customerOptions'])
                    ->name('coupons.customer-options');
                Route::patch('coupons/{coupon}/toggle-status', [CouponController::class, 'toggleStatus'])
                    ->name('coupons.toggle-status');
                Route::get('coupons/{coupon}/usages', [CouponController::class, 'usages'])
                    ->name('coupons.usages');
                Route::resource('coupons', CouponController::class)->except('show');

                // REVIEWS MANAGEMENT
                Route::controller(ReviewController::class)
                    ->prefix('reviews')
                    ->name('reviews.')
                    ->group(function (): void {
                        Route::get('/', 'index')->name('index');
                        Route::get('/{review}', 'show')->name('show');
                        Route::put('/{review}', 'update')->name('update');
                        Route::patch('/{review}/approve', 'approve')->name('approve');
                        Route::patch('/{review}/reject', 'reject')->name('reject');
                        Route::delete('/{review}', 'destroy')->name('destroy');
                        Route::post('/bulk-action', 'bulkAction')->name('bulk-action');
                    });

                // ORDERS MANAGEMENT
                Route::controller(OrderController::class)
                    ->prefix('orders')
                    ->name('orders.')
                    ->group(function (): void {
                        // Backward-compatible aliases for the old duplicated /orders/orders URLs.
                        Route::redirect('/orders', '/admin/orders', 301)
                            ->middleware('can:orders.view');
                        Route::redirect('/orders/pending', '/admin/orders/pending', 301)
                            ->middleware('can:orders.view');
                        Route::get('/orders/{order}', 'show')
                            ->middleware('can:orders.view');
                        Route::patch('/orders/{order}/status', 'updateStatus')
                            ->middleware('can:orders.update');

                        Route::get('/', 'index')
                            ->middleware('can:orders.view')
                            ->name('index');
                        Route::post('/bulk-action', 'bulkAction')
                            ->middleware('can:orders.update')
                            ->name('bulk-action');
                        Route::get('/pending', 'pending')
                            ->middleware('can:orders.view')
                            ->name('pending');
                        Route::get('/{order}', 'show')
                            ->middleware('can:orders.view')
                            ->name('show');
                        Route::patch('/{order}/status', 'updateStatus')
                            ->middleware('can:orders.update')
                            ->name('status.update');
                        Route::patch('/{order}/payments/{payment}/verify', 'verifyPayment')
                            ->middleware('can:orders.update')
                            ->name('payments.verify');
                        Route::patch('/{order}/payments/{payment}/reject', 'rejectPayment')
                            ->middleware('can:orders.update')
                            ->name('payments.reject');
                        Route::get('/{order}/payments/{payment}/proof', 'paymentProof')
                            ->middleware('can:orders.view')
                            ->name('payments.proof');
                        Route::post('/{order}/payments', 'recordPayment')
                            ->middleware('can:orders.update')
                            ->name('payments.store');
                    });

                Route::controller(PaymentGatewayController::class)
                    ->prefix('payment-gateways')
                    ->name('payment-gateways.')
                    ->group(function (): void {
                        Route::get('/', 'index')
                            ->middleware('can:setting.view')
                            ->name('index');
                        Route::put('/', 'update')
                            ->middleware('can:setting.update')
                            ->name('update');
                        Route::post('/test-bkash', 'testBkash')
                            ->middleware('can:setting.update')
                            ->name('test-bkash');
                    });


                Route::controller(MaintenanceController::class)
                    ->prefix('maintenance')
                    ->name('maintenance.')
                    ->group(function (): void {
                        Route::get('/', 'index')
                            ->middleware('can:system.maintenance.view')
                            ->name('index');

                        Route::post('/run', 'run')
                            ->middleware(['can:system.maintenance.execute', 'throttle:10,1'])
                            ->name('run');

                        Route::get('/runs/{maintenanceRun}', 'show')
                            ->middleware('can:system.maintenance.view')
                            ->name('runs.show');
                    });

                // APPEARANCE MANAGEMENT (WORDPRESS STYLE)
                Route::controller(AppearanceController::class)
                    ->prefix('appearance')
                    ->name('appearance.')
                    ->group(function (): void {
                        Route::get('/general', 'general')->middleware('can:setting.view')->name('general');
                        Route::put('/general', 'updateGeneral')->middleware('can:setting.update')->name('general.update');

                        Route::get('/contact', 'contact')->middleware('can:setting.view')->name('contact');
                        Route::put('/contact', 'updateContact')->middleware('can:setting.update')->name('contact.update');

                        Route::get('/announcement', 'announcement')->middleware('can:setting.view')->name('announcement');
                        Route::put('/announcement', 'updateAnnouncement')->middleware('can:setting.update')->name('announcement.update');

                        Route::get('/footer', 'footer')->middleware('can:setting.view')->name('footer');
                        Route::put('/footer', 'updateFooter')->middleware('can:setting.update')->name('footer.update');
                    });

                // APPEARANCE: MENUS (WORDPRESS STYLE MENU BUILDER)
                Route::controller(MenuController::class)
                    ->prefix('appearance/menus')
                    ->name('appearance.menus.')
                    ->middleware('can:setting.view')
                    ->group(function (): void {
                        Route::get('/', 'index')->name('index');
                        Route::post('/', 'store')->name('store');
                        Route::put('/{menu}', 'update')->name('update');
                        Route::post('/{menu}/structure', 'saveStructure')->name('structure');
                        Route::delete('/{menu}', 'destroy')->name('destroy');
                    });

                // ADS & POPUP SUITE
                Route::controller(AdsPopupController::class)
                    ->prefix('ads-popup')
                    ->name('ads.')
                    ->group(function (): void {
                        Route::get('/scripts', 'scripts')->middleware('can:setting.view')->name('scripts');
                        Route::put('/scripts', 'updateScripts')->middleware('can:setting.update')->name('scripts.update');

                        Route::get('/popup', 'popup')->middleware('can:setting.view')->name('popup');
                        Route::put('/popup', 'updatePopup')->middleware('can:setting.update')->name('popup.update');
                    });

                // SUPPORT TICKETS
                Route::controller(TicketController::class)
                    ->prefix('tickets')
                    ->name('tickets.')
                    ->group(function (): void {
                        Route::get('/', 'index')->name('index');
                        Route::post('/bulk-action', 'bulkAction')->name('bulk');
                        Route::get('/{ticket}', 'show')->name('show');
                        Route::post('/{ticket}/reply', 'reply')->name('reply');
                        Route::patch('/{ticket}/status', 'updateStatus')->name('status.update');
                        Route::delete('/{ticket}', 'destroy')->name('destroy');
                    });

                // POINT & REWARD SYSTEM
                Route::controller(PointController::class)
                    ->prefix('points')
                    ->name('points.')
                    ->group(function (): void {
                        Route::get('/withdrawals', 'withdrawals')->name('withdrawals.index');
                        Route::post('/withdrawals/{withdrawal}/approve', 'approveWithdrawal')->name('withdrawals.approve');
                        Route::post('/withdrawals/{withdrawal}/reject', 'rejectWithdrawal')->name('withdrawals.reject');

                        Route::get('/settings', 'settings')->name('settings');
                        Route::put('/settings', 'updateSettings')->name('settings.update');

                        Route::get('/customers', 'customers')->name('customers');
                        Route::get('/search-customers', 'searchCustomers')->name('search-customers');
                        Route::post('/transfer-order', 'transferOrder')->name('transfer-order');
                    });

                // WALLET WITHDRAWALS
                Route::controller(WalletWithdrawalController::class)
                    ->prefix('wallet')
                    ->name('wallet.')
                    ->group(function (): void {
                        Route::get('/withdrawals', 'index')->name('withdrawals.index');
                        Route::post('/withdrawals/{withdrawal}/approve', 'approve')->name('withdrawals.approve');
                        Route::post('/withdrawals/{withdrawal}/reject', 'reject')->name('withdrawals.reject');
                    });
            });
    });
