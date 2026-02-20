<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KontenResource\Pages;
use App\Models\Konten;
use App\Models\Kegiatan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Get;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str; // Tambahan untuk nama file
use Filament\Notifications\Notification; // Tambahan untuk notifikasi
use ZipArchive; // Tambahan untuk fitur ZIP

class KontenResource extends Resource
{
    protected static ?string $model = Konten::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Manajemen Konten';
    protected static ?string $navigationGroup = 'Produksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // === KOTAK 1: AREA PLANNER ===
                Forms\Components\Section::make('Perencanaan (Planner)')
                    ->description('Rencana konten dan bahan mentahan.')
                    ->schema([
                        Forms\Components\Select::make('kegiatan_id')
                            ->label('Sumber Kegiatan')
                            ->options(function (?Konten $record) {
                                $kegiatanSudahAda = Konten::query()
                                    ->whereNotNull('kegiatan_id')
                                    ->when($record, fn($q) => $q->where('id', '!=', $record->id))
                                    ->pluck('kegiatan_id')
                                    ->toArray();

                                return Kegiatan::query()
                                    ->pluck('nama_kegiatan', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required()
                            ->disabled(fn() => !Auth::user()->hasRole(['PLANNER', 'SUPERADMIN', 'superadmin', 'planner'])),

                        // 1. Preview Gambar
                        Forms\Components\Placeholder::make('preview_mentahan')
                            ->label('Bahan Mentah Tersedia')
                            ->content(function (Get $get) {
                                $kegiatanId = $get('kegiatan_id');
                                if (!$kegiatanId) return 'Pilih kegiatan dulu...';
                                $kegiatan = Kegiatan::find($kegiatanId);
                                if (!$kegiatan || empty($kegiatan->dokumentasi)) return 'Tidak ada file mentahan.';

                                $html = '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px;">';
                                foreach ($kegiatan->dokumentasi as $file) {
                                    $url = asset('storage/' . $file);
                                    $html .= "<a href='{$url}' target='_blank' style='border: 1px solid #ddd; padding: 2px; display: block;'><img src='{$url}' style='width: 100%; height: 80px; object-fit: cover;'></a>";
                                }
                                $html .= '</div>';
                                return new HtmlString($html);
                            })
                            ->columnSpanFull(),

                        // 2. TOMBOL DOWNLOAD ZIP (DENGAN NAMA FILE CUSTOM)
                        Forms\Components\Actions::make([
                            Forms\Components\Actions\Action::make('download_zip')
                                ->label('Download Semua Mentahan (.ZIP)')
                                ->icon('heroicon-m-arrow-down-tray')
                                ->color('success')
                                ->action(function (Get $get) {
                                    // A. Validasi
                                    $kegiatanId = $get('kegiatan_id');
                                    if (!$kegiatanId) {
                                        Notification::make()->title('Pilih Kegiatan dulu!')->warning()->send();
                                        return;
                                    }

                                    $kegiatan = Kegiatan::find($kegiatanId);
                                    if (!$kegiatan || empty($kegiatan->dokumentasi)) {
                                        Notification::make()->title('Tidak ada file untuk didownload!')->warning()->send();
                                        return;
                                    }

                                    // B. BIKIN NAMA FILE: [YYYYMMDD]-Mentahan-[Judul].zip
                                    // Contoh: 20251231-Mentahan-Pelatihan-VSGA.zip
                                    $tanggal = \Carbon\Carbon::parse($kegiatan->tanggal)->format('Ymd');
                                    $judulSafe = Str::slug($kegiatan->nama_kegiatan);

                                    $fileName = "{$tanggal}-Mentahan-{$judulSafe}.zip";

                                    // C. Siapkan ZIP
                                    $zip = new ZipArchive;
                                    $zipPath = storage_path('app/public/' . $fileName);

                                    // D. Masukkan File
                                    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                                        $count = 0;
                                        foreach ($kegiatan->dokumentasi as $file) {
                                            $filePath = storage_path('app/public/' . $file);
                                            if (file_exists($filePath)) {
                                                $zip->addFile($filePath, basename($file));
                                                $count++;
                                            }
                                        }
                                        $zip->close();

                                        if ($count === 0) {
                                            Notification::make()->title('File fisik tidak ditemukan di server!')->danger()->send();
                                            return;
                                        }

                                        // E. Download & Hapus File Sementara
                                        return response()->download($zipPath)->deleteFileAfterSend();
                                    } else {
                                        Notification::make()->title('Gagal membuat file ZIP')->danger()->send();
                                    }
                                })
                        ])->columnSpanFull(),

                        // ============================================

                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Konten')
                            ->required()
                            ->disabled(fn() => !Auth::user()->hasRole(['PLANNER', 'SUPERADMIN', 'superadmin', 'planner'])),

                        Forms\Components\Select::make('platform')
                            ->options(['Instagram' => 'Instagram', 'Facebook' => 'Facebook', 'TikTok' => 'TikTok', 'Youtube' => 'Youtube', 'Website' => 'Website'])
                            ->required()
                            ->disabled(fn() => !Auth::user()->hasRole(['PLANNER', 'SUPERADMIN', 'superadmin', 'planner'])),

                        Forms\Components\DateTimePicker::make('rencana_tayang')
                            ->required()
                            ->disabled(fn() => !Auth::user()->hasRole(['PLANNER', 'SUPERADMIN', 'superadmin', 'planner'])),

                        Forms\Components\RichEditor::make('instruksi')
                            ->label('Instruksi Editor')
                            ->columnSpanFull()
                            ->disabled(fn() => !Auth::user()->hasRole(['PLANNER', 'SUPERADMIN', 'superadmin', 'planner'])),

                    ])->columns(2),

                // === KOTAK 2: AREA EDITOR & ADMIN ===
                Forms\Components\Section::make('Area Eksekusi (Editor & Admin)')
                    ->description('Upload hasil edit dan validasi.')
                    ->schema([
                        Forms\Components\FileUpload::make('hasil_editor')
                            ->label('Upload Hasil Final (Video/Gambar)')
                            ->directory('hasil-konten')
                            ->multiple()
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull()
                            ->disabled(fn() => !Auth::user()->hasRole(['EDITOR', 'SUPERADMIN', 'superadmin', 'editor', 'ADMIN PLATFORM', 'admin_platform'])),

                        Forms\Components\Select::make('status')
                            ->label('Status Pengerjaan')
                            ->options(function () {
                                $opsi = [
                                    'draft' => 'Draft (Planner)',
                                    'proses_edit' => 'Sedang Diedit (Editor)',
                                    'review' => 'Menunggu Review (Admin Platform)',
                                    'selesai' => 'Selesai / Tayang',
                                ];

                                $user = Auth::user();
                                if ($user->hasRole(['ADMIN PLATFORM', 'admin_platform', 'Admin Platform'])) {
                                    unset($opsi['draft']);
                                    unset($opsi['proses_edit']);
                                } elseif ($user->hasRole(['EDITOR', 'editor', 'Editor'])) {
                                    unset($opsi['draft']);
                                }
                                return $opsi;
                            })
                            ->default('draft')
                            ->selectablePlaceholder(false)
                            ->native(false)
                            ->required(),
                    ])
                    ->disabled(fn() => !Auth::user()->hasRole(['EDITOR', 'SUPERADMIN', 'superadmin', 'editor', 'ADMIN PLATFORM', 'admin_platform']))
                    ->columns(1),

                Forms\Components\Hidden::make('user_id')
                    ->default(fn() => Auth::id()),
            ])
            ->disabled(function (?Konten $record) {
                if (! $record) return false;
                if (Auth::user()->hasRole(['SUPERADMIN', 'superadmin', 'super_admin'])) {
                    return false;
                }
                return $record->status === 'selesai';
            });
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->searchable()
                    ->sortable()
                    ->description(fn(Konten $record): string => $record->platform),

                Tables\Columns\TextColumn::make('kegiatan.nama_kegiatan')
                    ->label('Sumber')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'proses_edit' => 'warning',
                        'review' => 'danger',
                        'selesai' => 'success',
                    }),

                Tables\Columns\TextColumn::make('rencana_tayang')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options(function () {
                        $opsi = [
                            'draft' => 'Draft',
                            'proses_edit' => 'Sedang Edit',
                            'review' => 'Butuh Review',
                            'selesai' => 'Selesai',
                        ];
                        $user = Auth::user();
                        if ($user->hasRole(['ADMIN PLATFORM', 'admin_platform', 'Admin Platform'])) {
                            unset($opsi['draft']);
                            unset($opsi['proses_edit']);
                        } elseif ($user->hasRole(['EDITOR', 'editor', 'Editor'])) {
                            unset($opsi['draft']);
                        }
                        return $opsi;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->hidden(
                        fn(Konten $record) =>
                        $record->status === 'selesai' &&
                            !Auth::user()->hasRole(['SUPERADMIN', 'superadmin', 'super_admin'])
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListKontens::route('/'),
            'create' => Pages\CreateKonten::route('/create'),
            'edit' => Pages\EditKonten::route('/{record}/edit'),
        ];
    }
}
