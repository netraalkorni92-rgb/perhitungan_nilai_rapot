<?php

namespace App\Filament\Resources\Siswas\Tables;


use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiswasTable
{
    public static function configure(Table $table): Table
    {
         return $table
            ->columns([
                TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
                TextColumn::make('nis')->label('NIS')->searchable(),
                TextColumn::make('nisn')->label('NISN')->searchable(),
                TextColumn::make('jenis_kelamin')->label('L/P'),
                IconColumn::make('aktif')->label('Aktif')->boolean(),
            ])
            ->defaultSort('nama')
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ]);
    }
}
