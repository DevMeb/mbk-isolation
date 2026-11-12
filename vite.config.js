import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            ssr: 'resources/js/ssr.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        tailwindcss(),
    ],
    // Bundle SSR autonome (vue, @inertiajs/vue3… inclus) : le service ssr n'a besoin que de
    // bootstrap/ssr/, sans node_modules en production
    ssr: {
        noExternal: true,
    },
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
