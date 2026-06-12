<?php

namespace App\Filament\Resources\Puskesmas\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PuskesmasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('kecamatan.nama_kecamatan')
                    ->sortable(),
                TextColumn::make('nama_puskesmas')
                    ->searchable(),
                TextColumn::make('jumlah_penduduk_wilayah')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
    }
}
