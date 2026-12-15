import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    // Bind to 127.0.0.1 rather than the default IPv6 [::1]. The hot file records
    // whatever this resolves to, and a loopback origin that doesn't match the page
    // triggers the browser's "access other apps and services on this device" prompt.
    server: {
        host: '127.0.0.1',
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // The admin panel theme. It compiles against its own Tailwind
                // config (resources/css/filament/admin/tailwind.config.js), so the
                // public site's config and bundle are untouched by it.
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),
    ],
});
