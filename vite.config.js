import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    server: {
        host: '0.0.0.0',       // 1. Membuka server Vite agar bisa diakses proxy
        port: 5173,
        allowedHosts: true,     // 2. Mengizinkan semua domain *.trycloudflare.com secara otomatis
        hmr: {
            clientPort: 443,   // 3. Memaksa Hot Module Replacement lewat jalur HTTPS (443) Cloudflare
        },
    },

    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
})