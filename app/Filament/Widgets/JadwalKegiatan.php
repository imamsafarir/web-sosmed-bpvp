<?php

namespace App\Filament\Widgets;

use App\Models\Kegiatan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Carbon\Carbon;

class JadwalKegiatan extends BaseWidget
{
    protected static ?string $heading = 'Agenda Kegiatan';
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 2;

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Kegiatan::query()->orderBy('tanggal', 'desc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d') // Tampilkan tanggalnya saja (karena bulannya sudah di header)
                    ->suffix(fn($record) => ' ' . $record->tanggal->translatedFormat('F')) // Tambah nama bulan kecil
                    ->description(fn(Kegiatan $record): string => $record->tanggal->diffForHumans())
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Kegiatan')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('lokasi')
                    ->icon('heroicon-m-map-pin')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'selesai' => 'success',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Belum Selesai',
                        'selesai' => 'Selesai',
                    }),
            ])
            ->groups([
                Tables\Grouping\Group::make('tanggal')
                    ->label('Periode')

                    // 1. LOGIKA: Gabungkan semua tanggal di bulan yang sama jadi satu kunci (Contoh: "2026-02")
                    ->getKeyFromRecordUsing(fn(Kegiatan $record): string => $record->tanggal->format('Y-m'))

                    // 2. TAMPILAN: Ubah kunci tadi jadi teks cantik (Contoh: "Februari 2026")
                    ->getTitleFromRecordUsing(fn(Kegiatan $record): string => $record->tanggal->translatedFormat('F Y'))

                    ->collapsible(),
            ])
            ->defaultGroup('tanggal') // Aktifkan grouping otomatis
            ->paginated(false);
    }
}
