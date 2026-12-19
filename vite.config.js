import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                local('Plus Jakarta Sans', {
                    optimizedFallbacks: false,
                    variants: [{ src: 'resources/fonts/plus-jakarta-sans.woff2', weight: '200 800' }],
                }),
                local('Lora', {
                    optimizedFallbacks: false,
                    variants: [
                        { src: 'resources/fonts/lora.woff2', weight: '400 700' },
                        { src: 'resources/fonts/lora-italic.woff2', weight: '400 700', style: 'italic' },
                    ],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
