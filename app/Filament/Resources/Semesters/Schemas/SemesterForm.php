<?php

namespace App\Filament\Resources\Semesters\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class SemesterForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
            ->components([
                Select::make('tahun_ajaran_id')
                    ->label('Tahun ajaran')
                    ->relationship('tahunAjaran', 'nama')
                    ->required(),
                Select::make('jenis')
                    ->label('Jenis')
                    ->options(['ganjil' => 'Ganjil', 'genap' => 'Genap'])
                    ->required()
                    ->unique(
                        table: 'semester',
                        column: 'jenis',
                        ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get) => $rule
                            ->where('tahun_ajaran_id', $get('tahun_ajaran_id')),
                    )
                    ->validationMessages([
                        'unique' => 'Semester ini sudah ada untuk tahun ajaran tersebut.',
                    ]),
                DatePicker::make('tanggal_rapor')
                    ->label('Tanggal rapor'),
                DatePicker::make('batas_input_nilai')
                    ->label('Batas input nilai')
                    ->helperText('Hanya pengingat. Guru tetap bisa mengisi setelah tanggal ini selama semester terbuka.'),
            ]);
    }
}
