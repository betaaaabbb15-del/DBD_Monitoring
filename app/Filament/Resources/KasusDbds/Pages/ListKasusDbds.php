<?php

namespace App\Filament\Resources\KasusDbds\Pages;

use App\Filament\Resources\KasusDbds\KasusDbdResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKasusDbds extends ListRecords
{
    protected static string $resource = KasusDbdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
