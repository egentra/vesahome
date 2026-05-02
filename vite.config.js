import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/admin.js',    // admin.js dosyanı da ekledim
                'resources/css/admin.css', // dashboard.js dosyanı da ekledim
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
