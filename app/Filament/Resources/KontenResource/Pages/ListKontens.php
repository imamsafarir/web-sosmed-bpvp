<?php

namespace App\Filament\Resources\KontenResource\Pages;

use App\Filament\Resources\KontenResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab; // PENTING: Import ini
use Illuminate\Database\Eloquent\Builder; // PENTING: Import ini

class ListKontens extends ListRecords
{
    protected static string $resource = KontenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    // === FITUR PEMISAH TABEL (TABS) ===
    public function getTabs(): array
    {
        return [
            // TAB 1: Yang Masih Dikerjakan (Draft, Edit, Review)
            'pengerjaan' => Tab::make('Dalam Pengerjaan')
                ->icon('heroicon-m-clock')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', '!=', 'selesai'))
                ->badge(fn() => $this->getResource()::getEloquentQuery()->where('status', '!=', 'selesai')->count())
                ->badgeColor('warning'),

            // TAB 2: Yang Sudah Selesai (Tabel Sendiri)
            'selesai' => Tab::make('Arsip Selesai')
                ->icon('heroicon-m-check-badge')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'selesai'))
                ->badge(fn() => $this->getResource()::getEloquentQuery()->where('status', 'selesai')->count())
                ->badgeColor('success'),

            // TAB 3: Tampilkan Semua (Opsional, kalau mau lihat gabungan)
            'all' => Tab::make('Semua Data')
                ->icon('heroicon-m-list-bullet'),
        ];
    }
}
