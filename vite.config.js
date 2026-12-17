import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/bootstrap-ltr.css', 'resources/css/bootstrap-rtl.css', 'resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Bricolage Grotesque', {
                    weights: [600, 700, 800],
                }),
                bunny('Public Sans', {
                    weights: [400, 500, 600, 700],
                }),
                // Arabic: Cairo for headings, IBM Plex Sans Arabic for text.
                bunny('Cairo', {
                    weights: [600, 700, 800],
                    subsets: ['arabic', 'latin'],
                }),
                bunny('IBM Plex Sans Arabic', {
                    weights: [400, 500, 600, 700],
                    subsets: ['arabic', 'latin'],
                }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
