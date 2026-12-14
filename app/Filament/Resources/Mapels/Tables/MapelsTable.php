<?php

namespace App\Filament\Resources\Mapels\Tables;


use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MapelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('urutan_cetak')->label('Urutan')->sortable(),
                TextColumn::make('kode')->label('Kode')->searchable(),
                TextColumn::make('nama')->label('Mata pelajaran')->searchable(),
            ])
            ->defaultSort('urutan_cetak')
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ]);
    }
}
