import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from "node:path";
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/orchid.js',
                'resources/js/app.ts',
                'resources/scss/orchid.scss',
                'resources/scss/app.scss'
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
            '@node': path.resolve(__dirname, 'node_modules'),
        },
    },
    server: {
        hmr: 'localhost',
    },
});
