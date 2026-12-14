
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

        // اجازه دریافت فایل‌ها از آدرس پنل مدیریت
      cors: {
    origin: [
        'http://localhost:8000',
        'http://127.0.0.1:8000',
        'http://192.168.1.5:8000',
    ],
},

        hmr: {
            host: '192.168.1.5',
        },

        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
