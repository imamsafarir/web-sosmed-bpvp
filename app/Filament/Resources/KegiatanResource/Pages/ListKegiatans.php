<?php

namespace App\Filament\Resources\KegiatanResource\Pages;

use App\Filament\Resources\KegiatanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab; // PENTING: Import ini
use Illuminate\Database\Eloquent\Builder; // PENTING: Import ini

class ListKegiatans extends ListRecords
{
    protected static string $resource = KegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            // TAB 1: Jadwal Aktif (Default)
            'pending' => Tab::make('Jadwal Aktif')
                ->icon('heroicon-m-clock')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->badge(fn() => $this->getResource()::getEloquentQuery()->where('status', 'pending')->count())
                ->badgeColor('warning'),

            // TAB 2: Arsip Selesai (Terpisah)
            'selesai' => Tab::make('Arsip Selesai')
                ->icon('heroicon-m-check-badge')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'selesai'))
                ->badge(fn() => $this->getResource()::getEloquentQuery()->where('status', 'selesai')->count())
                ->badgeColor('success'),

            // TAB 3: Semua (Opsional)
            'all' => Tab::make('Semua')
                ->icon('heroicon-m-list-bullet'),
        ];
    }
}
