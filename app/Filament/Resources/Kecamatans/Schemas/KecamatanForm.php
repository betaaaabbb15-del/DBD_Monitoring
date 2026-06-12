<?php

namespace App\Filament\Resources\Kecamatans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KecamatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kecamatan')
                    ->schema([
                        TextInput::make('nama_kecamatan')
                            ->required(),
                        TextInput::make('kode_kecamatan')
                            ->required(),
                        TextInput::make('jumlah_penduduk')
                            ->required()
                            ->numeric(),
                        Textarea::make('geojson')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->aside(),
            ]);
    }
}
