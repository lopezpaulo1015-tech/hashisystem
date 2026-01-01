import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js'
            ],
            refresh: true,
            // Esta línea es la clave para decirle a Laravel dónde buscar el manifiesto.
            // Le indicamos que el manifiesto está dentro de la subcarpeta 'build/assets'.
            buildDirectory: 'build/assets',
        }),
        tailwindcss(),
    ],
    build: {
        // También es importante alinear la ruta de salida de Vite para que
        // coincida con lo que espera el plugin de Laravel.
        outDir: 'public/build/assets',
    },
});
