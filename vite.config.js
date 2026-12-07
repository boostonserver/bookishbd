import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import collectModuleAssetPaths from './vite-module-loader.js';

export default defineConfig(async () => {
    const input = await collectModuleAssetPaths([
        // AdminLTE / Bootstrap
        'resources/sass/app.scss',
        'resources/js/app.js',

        // Admin management
        'resources/js/admin/orders.js',
        'Modules/Admin/resources/assets/css/auth-login.css',
        'Modules/Admin/resources/assets/js/auth-login.js',
        'Modules/Admin/resources/assets/css/admin-green.css',
        'Modules/Admin/resources/assets/js/admin-green.js',
        'Modules/Admin/resources/assets/css/offers.css',
        'Modules/Admin/resources/assets/js/offers.js',

        // Public storefront / Tailwind
        'resources/css/frontend.css',
        'resources/js/storefront/lib/api-response.js',
        'resources/js/storefront/frontend.js',
        'resources/js/storefront/tracking.js',
        'resources/js/storefront/product-show.js',
        'resources/js/storefront/checkout.js',
        'resources/js/storefront/cart.js',
    ], 'Modules');

    return {
        plugins: [
            laravel({
                input,
                refresh: true,
            }),
            tailwindcss(),
        ],
    };
});
