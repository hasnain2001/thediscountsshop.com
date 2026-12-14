import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/mazer.css',
            ],
            refresh: true,
        }),
    ],
    // Add this resolve alias
    resolve: {
        alias: {
            '@mazer': '/public/admin/assets',
        },
    },
});