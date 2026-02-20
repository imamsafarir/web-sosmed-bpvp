import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa'; // <--- 1. Import ini

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),

        // === 2. Tambahkan Konfigurasi PWA ini ===
        VitePWA({
            registerType: 'autoUpdate',
            outDir: 'public/build',
            manifest: {
                name: 'Sistem Manajemen Konten BPVP',
                short_name: 'Tim Sosmed BPVP',
                description: 'Aplikasi manajemen konten sosial media BPVP.',
                theme_color: '#ffffff',
                background_color: '#ffffff',
                display: 'standalone',
                orientation: 'portrait',
                scope: '/',
                start_url: '/admin',

                // === BAGIAN ICON (WAJIB ADA DI FOLDER PUBLIC) ===
                icons: [
                    {
                        src: '/pwa-192x192.png', // Pastikan filenya ada di public/
                        sizes: '192x192',
                        type: 'image/png',
                        purpose: 'any maskable'
                    },
                    {
                        src: '/pwa-512x512.png', // Pastikan filenya ada di public/
                        sizes: '512x512',
                        type: 'image/png',
                        purpose: 'any maskable'
                    }
                ],

                // === BAGIAN SCREENSHOT (BIAR WARNING HILANG) ===
                screenshots: [
                    {
                        src: '/screenshot-desktop.png', // Screenshot Landscape
                        sizes: '1280x720', // Sesuaikan kira-kira ukuran layar laptop
                        type: 'image/png',
                        form_factor: 'wide' // Label khusus Desktop
                    },
                    {
                        src: '/screenshot-mobile.png', // Screenshot Portrait
                        sizes: '750x1334', // Sesuaikan kira-kira ukuran layar HP
                        type: 'image/png'
                    }
                ]
            },
            workbox: {
                navigateFallback: null,
            }
        }),
    ],
});
