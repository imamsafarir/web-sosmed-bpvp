<?php

namespace App\Filament\Widgets;

use App\Models\Kegiatan;
use App\Models\Konten;
use App\Filament\Resources\KegiatanResource;
use App\Filament\Resources\KontenResource;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '15s';

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            // 1. Total Kegiatan
            Stat::make('Total', Kegiatan::count())
                ->description('Semua Giat')
                ->descriptionIcon('heroicon-m-camera')
                ->color('primary')
                ->url(KegiatanResource::getUrl('index', ['activeTab' => 'all'])),

            // 2. Ke Tab Review
            Stat::make('Review', Konten::where('status', 'review')->count())
                ->description('Cek Admin')
                ->descriptionIcon('heroicon-m-eye')
                ->color('danger')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                // Mengarahkan langsung ke tab Review
                ->url(KontenResource::getUrl('index', ['activeTab' => 'pengerjaan'])),

            // 3. Ke Tab Selesai
            Stat::make('Tayang', Konten::where('status', 'selesai')->count())
                ->description('Siap Public')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                // Mengarahkan langsung ke tab Selesai
                ->url(KontenResource::getUrl('index', ['activeTab' => 'selesai'])),
        ];
    }
}
