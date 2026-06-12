<?php

namespace App\Filament\Resources\Puskesmas;

use App\Filament\Resources\Puskesmas\Pages\CreatePuskesmas;
use App\Filament\Resources\Puskesmas\Pages\ListPuskesmas;
use App\Filament\Resources\Puskesmas\Schemas\PuskesmasForm;
use App\Filament\Resources\Puskesmas\Tables\PuskesmasTable;
use App\Models\Puskesmas;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PuskesmasResource extends Resource
{
    protected static ?string $model = Puskesmas::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Puskesmas';
    protected static ?string $pluralModelLabel = 'Puskesmas';
    protected static ?string $modelLabel = 'Puskesmas';

    protected static ?string $recordTitleAttribute = 'nama_puskesmas';

    public static function form(Schema $schema): Schema
    {
        return PuskesmasForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PuskesmasTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPuskesmas::route('/'),
            'create' => CreatePuskesmas::route('/create'),
        ];
    }
}
