<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KegiatanResource\Pages;
use App\Models\Kegiatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;

class KegiatanResource extends Resource
{
    protected static ?string $model = Kegiatan::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Jadwal Kegiatan';
    protected static ?string $navigationGroup = 'Produksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // === BAGIAN ATAS: INFORMASI ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Informasi Kegiatan')
                            ->schema([
                                Forms\Components\TextInput::make('nama_kegiatan')
                                    ->label('Judul Kegiatan')
                                    ->required()
                                    ->prefixIcon('heroicon-m-clipboard-document-list')
                                    ->maxLength(255)
                                    ->columnSpanFull(),

                                Forms\Components\Grid::make(2)
                                    ->schema([
                                        Forms\Components\DatePicker::make('tanggal')
                                            ->label('Tanggal')
                                            ->native(false)
                                            ->displayFormat('d F Y')
                                            ->prefixIcon('heroicon-m-calendar')
                                            ->required(),

                                        Forms\Components\TextInput::make('lokasi')
                                            ->label('Lokasi')
                                            ->prefixIcon('heroicon-m-map-pin')
                                            ->placeholder('Misal: Aula Utama'),
                                    ]),

                                Forms\Components\RichEditor::make('deskripsi')
                                    ->label('Catatan / Deskripsi')
                                    ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList'])
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ])->columnSpanFull(),

                // === BAGIAN BAWAH: UPLOAD (STANDAR & AMAN) ===
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Galeri Dokumentasi')
                            ->description('Upload foto/video mentahan di sini (Max 1GB).')
                            ->collapsible()
                            ->schema([
                                Forms\Components\FileUpload::make('dokumentasi')
                                    ->hiddenLabel()
                                    ->multiple()
                                    ->directory('mentahan-kegiatan')

                                    // === SETTINGAN SERVER ===
                                    ->disk('public')
                                    ->visibility('public')

                                    // === TAMPILAN STANDAR (RESPONSIF) ===
                                    ->panelLayout('grid') // Mode kotak
                                    // ->imagePreviewHeight('150') // Tinggi 150px (Pas buat tombol)

                                    // === FITUR LENGKAP ===
                                    ->image()
                                    ->imageEditor()  // Pensil
                                    ->openable()     // Mata
                                    ->downloadable() // Download
                                    ->previewable(true)

                                    ->maxSize(1024000) // 1GB
                                    ->reorderable()
                                    ->appendFiles()
                                    ->acceptedFileTypes(['image/*', 'video/*'])
                                    ->maxFiles(100)
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpanFull(), // Paksa lebar penuh

                Forms\Components\Hidden::make('user_id')->default(fn() => Auth::id()),
            ]);
    }

    // === 2. TABLE ===
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('dokumentasi')
                    ->label('')
                    ->circular()
                    ->stacked()
                    ->limit(3)
                    ->limitedRemainingText()
                    ->size(35),

                Tables\Columns\TextColumn::make('nama_kegiatan')
                    ->label('Kegiatan')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn(Kegiatan $record): string => $record->lokasi ?? '-')
                    ->wrap(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->icon(fn(string $state): string => match ($state) {
                        'pending' => 'heroicon-m-clock',
                        'selesai' => 'heroicon-m-check-badge',
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'selesai' => 'success',
                    })
                    ->formatStateUsing(fn(string $state): string => ucfirst($state)),
            ])
            ->defaultSort('tanggal', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->color('info')
                    ->icon('heroicon-m-eye')
                    ->tooltip('Lihat Detail & Galeri'),

                Tables\Actions\EditAction::make()
                    ->color('primary')
                    ->icon('heroicon-m-pencil-square')
                    ->tooltip('Edit Data'),

                Tables\Actions\DeleteAction::make()
                    ->icon('heroicon-m-trash')
                    ->tooltip('Hapus'),
            ]);
    }

    // === 3. INFOLIST ===
    // === 3. INFOLIST (POPUP DETAIL) - SUDAH DIPERBAIKI ===
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make()
                    ->schema([
                        Infolists\Components\Split::make([
                            Infolists\Components\Grid::make(1)
                                ->schema([
                                    Infolists\Components\TextEntry::make('nama_kegiatan')
                                        ->label('Judul')
                                        ->weight('bold')
                                        ->size(Infolists\Components\TextEntry\TextEntrySize::Large),

                                    Infolists\Components\TextEntry::make('tanggal')
                                        ->date('d F Y')
                                        ->icon('heroicon-m-calendar'),

                                    Infolists\Components\TextEntry::make('lokasi')
                                        ->icon('heroicon-m-map-pin')
                                        ->placeholder('-'),

                                    Infolists\Components\TextEntry::make('status')
                                        ->badge()
                                        ->color(fn(string $state): string => match ($state) {
                                            'pending' => 'warning',
                                            'selesai' => 'success',
                                        }),
                                ]),

                            Infolists\Components\TextEntry::make('deskripsi')
                                ->label('Catatan Kegiatan')
                                ->html()
                                ->prose(),
                        ])->from('md'),
                    ]),

                Infolists\Components\Section::make('Galeri Dokumentasi')
                    ->schema([
                        Infolists\Components\ImageEntry::make('dokumentasi')
                            ->hiddenLabel()
                            // ->grid(4)  <-- INI TADI PENYEBABNYA, SUDAH SAYA HAPUS
                            ->height(150)
                            ->extraImgAttributes([
                                'class' => 'object-cover rounded-lg shadow-md hover:scale-105 transition duration-300',
                                'loading' => 'lazy',
                            ])
                            ->checkFileExistence(false),
                    ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKegiatans::route('/'),
            'create' => Pages\CreateKegiatan::route('/create'),
            'edit' => Pages\EditKegiatan::route('/{record}/edit'),
        ];
    }
}
