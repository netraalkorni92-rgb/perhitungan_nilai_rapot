<?php

namespace App\Filament\Resources\Kelas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
         return $schema
            ->components([
                Select::make('tahun_ajaran_id')
                    ->label('Tahun ajaran')
                    ->relationship('tahunAjaran', 'nama')
                    ->required(),
                Select::make('tingkat')
                    ->label('Tingkat')
                    ->options(['VII' => 'VII', 'VIII' => 'VIII', 'IX' => 'IX'])
                    ->required(),
                TextInput::make('rombel')
                    ->label('Rombel (A, B, C)')
                    ->required()
                    ->maxLength(5)
                    ->dehydrateStateUsing(fn (?string $state) => strtoupper(trim((string) $state)))
                    ->unique(
                        table: 'kelas',
                        column: 'rombel',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get) => $rule
                            ->where('tahun_ajaran_id', $get('tahun_ajaran_id'))
                            ->where('tingkat', $get('tingkat')),
                    )
                    ->validationMessages([
                        'unique' => 'Kelas dengan tingkat dan rombel ini sudah ada di tahun ajaran tersebut.',
                    ]),
                Select::make('wali_kelas_id')
                    ->label('Wali kelas')
                    ->relationship('waliKelas', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Belum ditentukan'),
            ]);
    }
}
