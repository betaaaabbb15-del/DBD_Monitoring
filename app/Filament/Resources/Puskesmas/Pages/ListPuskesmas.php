<?php

namespace App\Filament\Resources\Puskesmas\Pages;

use App\Filament\Resources\Puskesmas\PuskesmasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPuskesmas extends ListRecords
{
    protected static string $resource = PuskesmasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
