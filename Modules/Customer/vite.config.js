import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

const moduleDirectory = path.dirname(fileURLToPath(import.meta.url));

/** Root-relative paths consumed by the application's central Vite config. */
export const paths = [
    'Modules/Customer/resources/assets/css/customer-golden.css',
    'Modules/Customer/resources/assets/js/customer-golden.js',
];

/** Standalone module build for projects that compile modules independently. */
export default defineConfig({
    build: {
        outDir: path.resolve(moduleDirectory, '../../public/build-customer'),
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            publicDirectory: path.resolve(moduleDirectory, '../../public'),
            buildDirectory: 'build-customer',
            input: paths.map((asset) => path.resolve(moduleDirectory, '../..', asset)),
            refresh: [
                path.resolve(moduleDirectory, 'resources/views/**/*.blade.php'),
                path.resolve(moduleDirectory, 'app/**/*.php'),
            ],
        }),
    ],
});
