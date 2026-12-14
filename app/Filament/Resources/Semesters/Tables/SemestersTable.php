<?php

namespace App\Filament\Resources\Semesters\Tables;

use App\Models\Semester;
use App\Services\Akademik\PengelolaSemester;
use DomainException;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SemestersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahunAjaran.nama')
                    ->label('Tahun ajaran')
                    ->sortable(),
                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'terbuka' ? 'success' : 'gray')
                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                TextColumn::make('tanggal_rapor')
                    ->label('Tanggal rapor')
                    ->date('d M Y'),
                TextColumn::make('batas_input_nilai')
                    ->label('Batas input nilai')
                    ->date('d M Y'),
                TextColumn::make('ditutup_pada')
                    ->label('Ditutup pada')
                    ->dateTime('d M Y H:i'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),

                Action::make('tutup')
                    ->label('Tutup Semester')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tutup semester ini?')
                    ->modalDescription('Setelah ditutup, nilai terkunci sampai admin membukanya kembali.')
                    ->visible(fn (Semester $record) => $record->terbuka() && Auth::user()?->is_admin)
                    ->action(fn (Semester $record) => self::jalankan(
                        fn () => app(PengelolaSemester::class)->tutup($record, Auth::user()),
                        'Semester berhasil ditutup.'
                    )),

                Action::make('buka')
                    ->label('Buka Kembali')
                    ->icon('heroicon-o-lock-open')
                    ->color('warning')
                    ->modalHeading('Buka kembali semester ini?')
                    ->schema([
                        Textarea::make('alasan')
                            ->label('Alasan membuka kembali')
                            ->required(),
                    ])
                    ->visible(fn (Semester $record) => ! $record->terbuka() && Auth::user()?->is_admin)
                    ->action(fn (Semester $record, array $data) => self::jalankan(
                        fn () => app(PengelolaSemester::class)->buka($record, Auth::user(), $data['alasan']),
                        'Semester dibuka kembali.'
                    )),
            ]);
    }

    private static function jalankan(callable $aksi, string $pesanSukses): void
    {
        try {
            $aksi();
            Notification::make()->title($pesanSukses)->success()->send();
        } catch (DomainException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        }
    }
}