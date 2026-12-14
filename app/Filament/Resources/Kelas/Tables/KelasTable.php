<?php

namespace App\Filament\Resources\Kelas\Tables;


use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KelasTable
{
    public static function configure(Table $table): Table
    {
         return $table
            ->columns([
                TextColumn::make('tahunAjaran.nama')->label('Tahun ajaran')->sortable(),
                TextColumn::make('tingkat')->label('Tingkat')->sortable(),
                TextColumn::make('rombel')->label('Rombel')->sortable(),
                TextColumn::make('waliKelas.name')->label('Wali kelas')->placeholder('-'),
                TextColumn::make('anggota_count')->label('Jumlah siswa')->counts('anggota'),
            ])
            ->defaultSort('tingkat')
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ]);
    }
}
