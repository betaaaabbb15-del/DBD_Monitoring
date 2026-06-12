<?php

namespace App\Filament\Resources\KasusDbds;

use App\Filament\Resources\KasusDbds\Pages\CreateKasusDbd;
use App\Filament\Resources\KasusDbds\Pages\EditKasusDbd;
use App\Filament\Resources\KasusDbds\Pages\ListKasusDbds;
use App\Filament\Resources\KasusDbds\Schemas\KasusDbdForm;
use App\Filament\Resources\KasusDbds\Tables\KasusDbdsTable;
use App\Models\KasusDbd;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KasusDbdResource extends Resource
{
    protected static ?string $model = KasusDbd::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $navigationLabel = 'Kasus DBD';
    protected static ?string $pluralModelLabel = 'Kasus DBD';
    protected static ?string $modelLabel = 'Kasus DBD';

    protected static ?string $recordTitleAttribute = 'tanggal';

    public static function form(Schema $schema): Schema
    {
        return KasusDbdForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KasusDbdsTable::configure($table);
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
            'index' => ListKasusDbds::route('/'),
            'create' => CreateKasusDbd::route('/create'),
            'edit' => EditKasusDbd::route('/{record}/edit'),
        ];
    }
}
