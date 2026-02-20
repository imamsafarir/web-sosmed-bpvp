<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use App\Models\Konten;
use App\Observers\KontenObserver;

// === TAMBAHAN IMPORT PENTING ===
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Cek header dari Cloudflare (x-forwarded-proto)
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // 2. Optimasi Model
        Model::unguard();

        // 3. Observer
        if (class_exists(Konten::class) && class_exists(KontenObserver::class)) {
            Konten::observe(KontenObserver::class);
        }

        // 4. === INTEGRASI PWA & IOS FULLSCREEN ===
        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn(): string => Blade::render(<<<HTML
                <link rel="manifest" href="{{ asset('build/manifest.webmanifest') }}" />

                <meta name="apple-mobile-web-app-capable" content="yes">
                <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
                <meta name="apple-mobile-web-app-title" content="TimSosmed">

                <link rel="apple-touch-icon" href="{{ asset('pwa-192x192.png') }}">

                <script>
                    if ('serviceWorker' in navigator) {
                        navigator.serviceWorker.register("{{ asset('build/sw.js') }}");
                    }
                </script>

                <!-- <style>
                /* Kode CSS Jahat untuk memaksa 3 kolom */
                .fi-wi-stats-overview .grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                }

                /* Opsional: Kecilkan font di HP biar muat 3 kolom */
                @media (max-width: 640px) {
                    .fi-wi-stats-overview-stat-label { font-size: 1rem !important; }
                    .fi-wi-stats-overview-stat-value { font-size: 1rem !important; }
                    .fi-wi-stats-overview-stat-description { font-size: 1rem /*display: none*/ !important; } /* Sembunyikan deskripsi di HP biar rapi */
                }
                </style> -->
            HTML)
        );
    }
}
