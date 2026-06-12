<?php

namespace App\Filament\Resources\Kecamatans\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KecamatansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kecamatan')
                    ->searchable(),
                TextColumn::make('kode_kecamatan')
                    ->searchable(),
                TextColumn::make('jumlah_penduduk')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
            // ->recordActions([
            //     EditAction::make(),
            // ]);
    }
}
