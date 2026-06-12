<?php

namespace App\Filament\Resources\KasusDbds\Schemas;

use App\Models\Puskesmas;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KasusDbdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kasus DBD')
                    ->schema([
                        Select::make('kecamatan_id')
                            ->label('Kecamatan')
                            ->relationship('kecamatan', 'nama_kecamatan')
                            ->preload()
                            ->live()
                            ->required(),

                        Select::make('puskesmas_id')
                            ->label('Puskesmas')
                            ->options(function (callable $get) {
                                $kecamatanId = $get('kecamatan_id');
                                if (! $kecamatanId) return [];
                                return Puskesmas::where('kecamatan_id', $kecamatanId)
                                    ->pluck('nama_puskesmas', 'id');
                            })
                            ->required(),

                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->required(),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('laki_laki')
                                    ->label('Kasus Laki-laki')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),

                                TextInput::make('perempuan')
                                    ->label('Kasus Perempuan')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),
                            ])
                            ->columnSpanFull(),

                        Textarea::make('keterangan')
                            ->label('Keterangan'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->aside(),
            ]);
    }
}
