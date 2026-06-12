<?php

namespace App\Filament\Resources\Puskesmas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PuskesmasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Puskesmas')
                    ->schema([
                        Select::make('kecamatan_id')
                            ->label('Kecamatan')
                            ->relationship('kecamatan', 'nama_kecamatan')
                            ->required(),
                        TextInput::make('nama_puskesmas')
                            ->required(),
                        TextInput::make('jumlah_penduduk_wilayah')
                            ->required()
                            ->numeric(),
                        Textarea::make('alamat')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->aside(),
            ]);
    }
}
