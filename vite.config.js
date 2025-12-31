import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    'vendor': [
                        'jquery',
                        'bootstrap',
                        'swiper',
                        'flatpickr',
                        'datatables.net-bs5',
                        'toastr',
                        'sweetalert2'
                    ]
                }
            }
        }
    },
    define: {
        global: 'globalThis',
    },
});
