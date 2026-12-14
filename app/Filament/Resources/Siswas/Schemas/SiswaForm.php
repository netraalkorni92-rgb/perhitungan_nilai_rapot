<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
         return $schema
            ->components([
                Section::make('Identitas siswa')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama lengkap')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('nis')->label('NIS')->maxLength(30),
                        TextInput::make('nisn')->label('NISN')->maxLength(30),
                        Select::make('jenis_kelamin')
                            ->label('Jenis kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                        Select::make('agama')
                            ->options([
                                'Islam' => 'Islam',
                                'Kristen' => 'Kristen',
                                'Katolik' => 'Katolik',
                                'Hindu' => 'Hindu',
                                'Buddha' => 'Buddha',
                                'Konghucu' => 'Konghucu',
                            ]),
                        TextInput::make('tempat_lahir')->label('Tempat lahir'),
                        DatePicker::make('tanggal_lahir')->label('Tanggal lahir'),
                        TextInput::make('anak_ke')->label('Anak ke')->numeric()->minValue(1),
                        TextInput::make('no_hp')->label('No. HP')->tel(),
                        TextInput::make('sekolah_asal')->label('Sekolah asal')->columnSpanFull(),
                        Textarea::make('alamat')->columnSpanFull(),
                    ]),

                Section::make('Orang tua dan wali')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('nama_ayah')->label('Nama ayah'),
                        TextInput::make('pekerjaan_ayah')->label('Pekerjaan ayah'),
                        TextInput::make('nama_ibu')->label('Nama ibu'),
                        TextInput::make('pekerjaan_ibu')->label('Pekerjaan ibu'),
                        TextInput::make('nama_wali')->label('Nama wali'),
                        TextInput::make('pekerjaan_wali')->label('Pekerjaan wali'),
                    ]),

                Toggle::make('aktif')
                    ->label('Siswa aktif')
                    ->default(true),
            ]);
    }
}
