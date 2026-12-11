import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { ViteImageOptimizer } from 'vite-plugin-image-optimizer';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        ViteImageOptimizer({
            png: { quality: 80 },
            jpeg: { quality: 80 },
            webp: { quality: 80, lossless: false },
            avif: { quality: 70, lossless: false },
            svg: {
                multipass: true,
                plugins: [
                    { name: 'removeViewBox', active: false },
                    { name: 'removeDimensions', active: true },
                ],
            },
            cache: true,
            cacheLocation: 'node_modules/.cache/vite-plugin-image-optimizer',
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: undefined,
            },
        },
    },
});