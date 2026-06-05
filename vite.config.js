import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '0.0.0.0',   // listen on all interfaces inside Docker
        port: 5173,
        hmr: {
            host: 'localhost',
            clientPort: 5880, // matches the host port mapped in docker-compose
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
