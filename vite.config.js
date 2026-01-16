import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'node:path';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/orchid.js',
                'resources/js/app.ts',
                'resources/scss/orchid.scss',
                'resources/scss/app.scss',
                'resources/js/screens/feeds.js',
            ],
            refresh: true,
        }),
        vue(),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'ui-libs': [
                        'swiper',
                        '@fancyapps/ui',
                        'tippy.js',
                        'nouislider',
                        'nice-select2',
                        'inputmask',
                    ],
                },
            },
        },
    },
    resolve: {
        alias: {
            '@': path.resolve(__dirname, 'resources/js/src'),
            '@svg': path.resolve(__dirname, 'resources/svg'),
            '@node': path.resolve(__dirname, 'node_modules'),
        },
    },
    server: {
        hmr: 'localhost',
    },
});
