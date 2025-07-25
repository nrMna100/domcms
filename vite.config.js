import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from "node:path";
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/admin.js',
                'resources/js/app.ts',
                'resources/css/admin.scss',
                'resources/css/app.scss'
            ],
            refresh: true,
        }),
        vue()
    ],
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js/src'),
            '@fonts': path.resolve(__dirname, 'resources/fonts'),
            '@images': path.resolve(__dirname, 'resources/images'),
        },
    },
    server: {
        hmr: 'localhost',
    },
});
