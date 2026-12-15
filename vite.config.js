
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin/app.css',
                'resources/js/admin/app.js',
                'resources/css/admin/pages/dashboard.css',
                'resources/js/admin/pages/dashboard.js',
                'resources/css/home/app.css',
                'resources/js/home/app.js',
            ],
            refresh: true,
        }),
    ],

    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,

        origin: 'http://10.221.104.81:5173',

        cors: {
            origin: [
                'http://localhost:8000',
                'http://127.0.0.1:8000',
                'http://10.221.104.81:8000',
            ],
        },

        hmr: {
            host: '10.221.104.81',
        },

        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
